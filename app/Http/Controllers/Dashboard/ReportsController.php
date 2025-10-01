<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\CaseModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Load all reports with their relationships for DataTables
        $reports = Report::with(['case', 'reporter', 'approver'])->orderBy('report_id', 'desc')->get();
        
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
            'report_content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // 10MB
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            // Create report
            $report = Report::create([
                'case_id' => $request->case_id,
                'reporter_id' => auth()->id(),
                'report_type' => $request->report_type,
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'status' => 'pending',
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
        $report->load(['case.reporter', 'case.handler', 'reporter', 'approver']);
        
        // Get all cases for association dropdown if report doesn't have case
        $cases = null;
        if (!$report->hasCase()) {
            $cases = CaseModel::whereIn('status', ['investigasi', 'pengembangan', 'kasasi'])
                ->orderBy('case_number')
                ->get(['case_id', 'case_number', 'district', 'regency']);
        }
        
        return view('dashboard.reports.show', compact('report', 'cases'));
    }

    public function edit(Report $report)
    {
        // Only allow edit if status is pending
        if ($report->status !== 'pending') {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Laporan yang sudah disetujui tidak dapat diedit']);
        }

        $cases = CaseModel::orderBy('case_number')->get(['case_id', 'case_number']);
        
        return view('dashboard.reports.edit', compact('report', 'cases'));
    }

    public function update(Request $request, Report $report)
    {
        // Only allow update if status is pending
        if ($report->status !== 'pending') {
            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->withErrors(['error' => 'Laporan yang sudah disetujui tidak dapat diedit']);
        }

        $request->validate([
            'report_type' => 'required|in:investigasi,pengawasan,penutup,statistik',
            'report_content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = $report->attachment;

            // Handle new attachment upload
            if ($request->hasFile('attachment')) {
                // Delete old attachment
                if ($attachmentPath) {
                    Storage::disk('public')->delete($attachmentPath);
                }
                
                // Store new attachment
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            // Update report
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
            // Delete attachment if exists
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

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil disetujui');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyetujui laporan: ' . $e->getMessage()]);
        }
    }

    public function reject(Request $request, Report $report)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        try {
            $report->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Laporan berhasil ditolak');

        } catch (\Exception $e) {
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

    /**
     * Associate report with existing case
     */
    public function associateWithCase(Request $request, Report $report)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
        ]);

        try {
            $report->update([
                'case_id' => $request->case_id,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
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
        $request->validate([
            'incident_date' => 'required|date',
            'district' => 'required|string|max:100',
            'regency' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'description' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Generate case number
            $year = date('Y');
            $month = date('m');
            $sequence = CaseModel::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count() + 1;
            
            $caseNumber = 'KLS-' . $year . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // Create case
            $case = CaseModel::create([
                'case_number' => $caseNumber,
                'incident_date' => $request->incident_date,
                'district' => $request->district,
                'regency' => $request->regency,
                'province' => $request->province,
                'description' => $request->description,
                'reported_by' => $report->reporter_id,
                'status' => 'investigasi',
                'handled_by' => auth()->id(),
            ]);

            // Update report to link with new case
            $report->update([
                'case_id' => $case->case_id,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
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
        $request->validate([
            'requested_info' => 'required|string|min:10|max:1000',
        ]);

        try {
            $report->update([
                'status' => 'need_info',
                'requested_info' => $request->requested_info,
                'info_requested_at' => now(),
                'approved_by' => auth()->id(),
            ]);

            return redirect()->route('dashboard.reports.show', $report->report_id)
                ->with('success', 'Permintaan informasi tambahan berhasil dikirim ke pelapor');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengirim permintaan: ' . $e->getMessage()]);
        }
    }

    /**
     * Submit additional information by reporter
     */
    public function submitAdditionalInfo(Request $request, Report $report)
    {
        $request->validate([
            'additional_info' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('report_attachments', 'public');
            }

            // Update report with additional information
            $additionalContent = "\n\n--- INFORMASI TAMBAHAN ---\n" . 
                "Tanggal: " . now()->format('d/m/Y H:i') . "\n" .
                "Informasi: " . $request->additional_info;

            if ($attachmentPath) {
                $additionalContent .= "\nLampiran: " . $request->file('attachment')->getClientOriginalName();
            }

            $report->update([
                'report_content' => $report->report_content . $additionalContent,
                'attachment' => $attachmentPath ?: $report->attachment,
                'status' => 'pending', // Back to pending for admin review
                'requested_info' => null, // Clear the request
                'info_requested_at' => null,
            ]);

            DB::commit();

            return redirect()->route('public.reports.show', $report->report_id)
                ->with('success', 'Informasi tambahan berhasil disubmit dan menunggu review admin');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan informasi: ' . $e->getMessage()]);
        }
    }
}