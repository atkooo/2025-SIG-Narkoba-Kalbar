<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportFollowup;
use App\Models\CaseModel;
use App\Models\CaseLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['case', 'reporter', 'approver', 'location'])
            ->orderBy('report_id', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('report_content', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $reports = $query->get();
        
        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'approved' => Report::where('status', 'approved')->count(),
            'rejected' => Report::where('status', 'rejected')->count(),
            'need_info' => Report::where('status', 'need_info')->count(),
        ];

        return view('dashboard.reports.index', compact('reports', 'stats'));
    }

    public function create()
    {
        $cases = CaseModel::whereIn('status', ['investigasi', 'pengembangan', 'kasasi', 'ditutup'])
            ->orderBy('case_number')->get();
        
        return view('dashboard.reports.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'report_type' => 'required|in:investigasi,pengawasan,penutup,statistik',
            'report_content' => 'required|string|min:50',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', 
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            
            $report = Report::create([
                'case_id' => $request->case_id,
                'reporter_id' => auth()->id(),
                'report_type' => $request->report_type,
                'title' => $request->title ?? 'Laporan ' . ucfirst($request->report_type),
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'status' => 'pending',
                'report_number' => $this->generateReportNumber(),
                'incident_datetime' => $request->incident_datetime,
                'location_id' => $request->location_id,
                'is_confidential' => $request->boolean('is_confidential'),
                'is_anonymous' => $request->boolean('is_anonymous'),
            ]);

            DB::commit();

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil disubmit dan menunggu persetujuan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan laporan: ' . $e->getMessage()]);
        }
    }

    public function show(Report $report)
    {
        $report->load(['case.reporter', 'case.handler', 'reporter', 'approver', 'followups.submitter', 'location']);
        
        // Always provide cases for approved reports that don't have a case yet
        $cases = null;
        if ($report->isApproved() && !$report->hasCase()) {
            $cases = CaseModel::with('location')
                ->whereIn('status', ['dilaporkan', 'investigasi'])
                ->orderBy('case_number')
                ->get(['case_id', 'case_number', 'status', 'location_id']);
        }
        
        return view('dashboard.reports.show', compact('report', 'cases'));
    }

    public function edit(Report $report)
    {
        
        if ($report->status !== 'pending') {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Laporan yang sudah disetujui tidak dapat diedit']);
        }

        
        if ($report->reporter_id !== auth()->id()) {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Anda hanya dapat mengedit laporan yang Anda buat sendiri']);
        }

        $cases = CaseModel::with('location')->orderBy('case_number')->get(['case_id', 'case_number', 'location_id']);
        
        return view('dashboard.reports.edit', compact('report', 'cases'));
    }

    public function update(Request $request, Report $report)
    {
        
        if ($report->status !== 'pending') {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Laporan yang sudah disetujui tidak dapat diedit']);
        }

        
        if ($report->reporter_id !== auth()->id()) {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Anda hanya dapat mengedit laporan yang Anda buat sendiri']);
        }

        $request->validate([
            'report_type' => 'required|in:investigasi,pengawasan,penutup,statistik',
            'report_content' => 'required|string|min:50',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = $report->attachment;

            
            if ($request->hasFile('attachment')) {
                
                if ($attachmentPath) {
                    Storage::disk('public')->delete($attachmentPath);
                }
                
                
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            
            $report->update([
                'report_type' => $request->report_type,
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
            ]);

            DB::commit();

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui laporan: ' . $e->getMessage()]);
        }
    }

    public function destroy(Report $report)
    {
        try {
            
            if ($report->attachment) {
                Storage::disk('public')->delete($report->attachment);
            }

            $report->delete();

            return redirect()->route('dashboard.reports.index')
                ->with('success', 'Laporan berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus laporan: ' . $e->getMessage()]);
        }
    }

    public function approve(Request $request, Report $report)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        try {
            $report->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan berhasil disetujui'
                ]);
            }

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil disetujui');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyetujui laporan: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyetujui laporan: ' . $e->getMessage()]);
        }
    }

    public function reject(Request $request, Report $report)
    {
        \Log::info('Reject request received', [
            'report_id' => $report->report_id,
            'request_data' => $request->all(),
            'user_id' => auth()->id(),
            'user_role' => auth()->user()->role ?? 'not_logged_in',
            'is_ajax' => $request->ajax(),
            'headers' => $request->headers->all()
        ]);

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        try {
            \Log::info('Starting validation', [
                'rejection_reason' => $request->rejection_reason,
                'rejection_reason_length' => strlen($request->rejection_reason ?? ''),
                'rejection_reason_type' => gettype($request->rejection_reason)
            ]);

            \Log::info('Validation passed', [
                'report_id' => $report->report_id,
                'rejection_reason' => $request->rejection_reason
            ]);

            $report->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'admin_notes' => $request->rejection_reason,
            ]);

            \Log::info('Report successfully rejected', [
                'report_id' => $report->report_id,
                'new_status' => $report->status
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan berhasil ditolak'
                ]);
            }

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil ditolak');

        } catch (\Exception $e) {
            \Log::error('Error rejecting report', [
                'report_id' => $report->report_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menolak laporan: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Terjadi kesalahan saat menolak laporan: ' . $e->getMessage()]);
        }
    }

    public function generatePdf(Report $report)
    {
        $report->load(['case.suspects.suspect', 'case.evidence.drugType', 'case.reports', 'reporter']);
        
        $data = [
            'report' => $report,
            'case' => $report->case,
        ];

        $pdf = Pdf::loadView('dashboard.reports.pdf-template', $data);
        
        $filename = 'Laporan_' . $report->case->case_number . '_' . ucfirst($report->report_type) . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function generateMonthlyReport(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . date('Y'),
        ]);

        $startDate = now()->year($request->year)->month($request->month)->startOfMonth();
        $endDate = now()->year($request->year)->month($request->month)->endOfMonth();

        $stats = [
            'total_cases' => CaseModel::whereBetween('created_at', [$startDate, $endDate])->count(),
            'closed_cases' => CaseModel::whereBetween('incident_date', [$startDate, $endDate])->where('status', 'ditutup')->count(),
            'total_evidence' => \App\Models\Evidence::whereBetween('created_at', [$startDate, $endDate])->count(),
            'total_suspects' => \App\Models\Suspect::whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        $data = [
            'stats' => $stats,
            'month' => $startDate->format('F Y'),
            'dateRange' => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
        ];

        $pdf = Pdf::loadView('dashboard.reports.monthly-template', $data);
        
        $filename = 'Laporan_Bulanan_' . $startDate->format('Y_m') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function export(Request $request)
    {
        $query = Report::with(['case', 'reporter', 'approver', 'location'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('report_content', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reports = $query->get();
        $format = $request->get('format', 'pdf');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('dashboard.reports.export-pdf', compact('reports'));
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download('reports-export-' . now()->format('Y-m-d') . '.pdf');
        }

        return response()->json(['message' => 'Only PDF export is supported']);
    }

    /**
     * Associate report with existing case
     */
    public function associateWithCase(Request $request, Report $report)
    {
        
        if (!$report->isApproved()) {
            return back()->withErrors(['error' => 'Laporan harus disetujui terlebih dahulu sebelum dapat dikaitkan dengan kasus.']);
        }

        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
        ]);

        try {
            $report->update([
                'case_id' => $request->case_id,
                'admin_notes' => 'Laporan dikaitkan dengan kasus yang sudah ada',
            ]);

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil dikaitkan dengan kasus');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengaitkan laporan: ' . $e->getMessage()]);
        }
    }

    /**
     * Create new case from report
     */
    public function createCaseFromReport(Request $request, Report $report)
    {
        
        if (!$report->isApproved()) {
            return back()->withErrors(['error' => 'Laporan harus disetujui terlebih dahulu sebelum dapat dibuat menjadi kasus baru.']);
        }

        $request->validate([
            'incident_date' => 'required|date',
            'location_id' => 'required|exists:locations,location_id',
            'description' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            
            $case = CaseModel::create([
                'incident_date' => $request->incident_date,
                'description' => $request->description,
                'reported_by' => $report->reporter_id,
                'source' => 'laporan',
                'status' => 'investigasi',
                'handled_by' => auth()->id(),
                'unit' => 'Bid Berantas',
            ]);

            // Create case_location relationship
            CaseLocation::create([
                'case_id' => $case->case_id,
                'location_id' => $request->location_id,
                'location_role' => 'tempat_kejadian',
                'description' => 'Lokasi utama kasus dari laporan',
            ]);

            
            $report->update([
                'case_id' => $case->case_id,
                'admin_notes' => 'Kasus baru dibuat dari laporan ini',
            ]);

            DB::commit();

            return redirect()->route('dashboard.cases.show', $case->case_id)
                ->with('success', 'Kasus baru berhasil dibuat dari laporan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat membuat kasus: ' . $e->getMessage()]);
        }
    }

    /**
     * Request additional information from reporter
     */
    public function requestInfo(Request $request, Report $report)
    {
        \Log::info('Request Info received', [
            'report_id' => $report->report_id,
            'request_data' => $request->all(),
            'user_id' => auth()->id(),
            'user_role' => auth()->user()->role ?? 'not_logged_in',
            'is_ajax' => $request->ajax(),
            'headers' => $request->headers->all()
        ]);

        $request->validate([
            'requested_info' => 'required|string|min:10|max:1000',
        ]);

        try {
            \Log::info('Starting request info update', [
                'report_id' => $report->report_id,
                'requested_info' => $request->requested_info,
                'requested_info_length' => strlen($request->requested_info ?? ''),
                'requested_info_type' => gettype($request->requested_info)
            ]);

            $report->update([
                'status' => 'need_info',
                'requested_info' => $request->requested_info,
                'info_requested_at' => now(),
                'approved_by' => auth()->id(),
            ]);

            \Log::info('Request info update successful', [
                'report_id' => $report->report_id,
                'new_status' => $report->status
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Permintaan informasi tambahan berhasil dikirim ke pelapor'
                ]);
            }

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Permintaan informasi tambahan berhasil dikirim ke pelapor');

        } catch (\Exception $e) {
            \Log::error('Error in request info', [
                'report_id' => $report->report_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengirim permintaan: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengirim permintaan: ' . $e->getMessage()]);
        }
    }

    private function generateReportNumber()
    {
        $year = date('Y');
        $month = date('m');
        $count = Report::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;
        
        return "RPT-{$year}{$month}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
