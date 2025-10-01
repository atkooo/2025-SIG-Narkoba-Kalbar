<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    public function create()
    {
        // For public reports, we might want to show different cases or allow anonymous reporting
        $cases = CaseModel::whereIn('status', ['investigasi', 'pengembangan', 'kasasi', 'ditutup'])
            ->orderBy('case_number')->get();
        
        return view('public.reports.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,case_id',
            'report_type' => 'required|in:field_coordination,informant_report,community_report,anonymous_report,technical_report,case_summary,evidence_report',
            'report_content' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // 10MB
            'reporter_name' => 'required|string|max:255',
            'reporter_phone' => 'required|string|max:20',
            'reporter_email' => 'required|email|max:255',
            'reporter_address' => 'required|string',
            'reporter_relation' => 'required|in:witness,victim,family,neighbor,community,other',
        ]);

        try {
            DB::beginTransaction();

            // Generate report number
            $reportNumber = $this->generateReportNumber();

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
                'report_number' => $reportNumber,
            ]);

            // Store reporter information in session or create a separate table if needed
            // For now, we'll store it in the report content as additional info
            $additionalInfo = [
                'reporter_name' => $request->reporter_name,
                'reporter_phone' => $request->reporter_phone,
                'reporter_email' => $request->reporter_email,
                'reporter_address' => $request->reporter_address,
                'reporter_relation' => $request->reporter_relation,
            ];

            $report->update([
                'report_content' => $report->report_content . "\n\n--- INFORMASI PELAPOR ---\n" . 
                    "Nama: " . $request->reporter_name . "\n" .
                    "Telepon: " . $request->reporter_phone . "\n" .
                    "Email: " . $request->reporter_email . "\n" .
                    "Alamat: " . $request->reporter_address . "\n" .
                    "Hubungan: " . $request->reporter_relation
            ]);

            DB::commit();

            return redirect()->route('public.reports.my-reports')
                ->with('success', 'Laporan berhasil disubmit dengan nomor laporan: ' . $reportNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan laporan: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate unique report number
     */
    private function generateReportNumber()
    {
        $year = date('Y');
        $month = date('m');
        
        // Get the last report number for this year/month
        $lastReport = Report::where('report_number', 'like', "RPT-{$year}{$month}%")
            ->orderBy('report_number', 'desc')
            ->first();
        
        if ($lastReport) {
            // Extract the sequence number and increment
            $lastNumber = (int) substr($lastReport->report_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "RPT-{$year}{$month}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function myReports()
    {
        // Get all reports created by the authenticated user
        $reports = Report::with(['case', 'approver'])
            ->where('reporter_id', auth()->id())
            ->orderBy('submitted_at', 'desc')
            ->get();

        // Get statistics for the user's reports
        $stats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'approved' => $reports->where('status', 'approved')->count(),
            'rejected' => $reports->where('status', 'rejected')->count(),
        ];

        return view('public.reports.my-reports', compact('reports', 'stats'));
    }

    public function show($id)
    {
        // Get report that belongs to the authenticated user
        $report = Report::with(['case', 'approver'])
            ->where('report_id', $id)
            ->where('reporter_id', auth()->id())
            ->firstOrFail();

        return view('public.reports.show', compact('report'));
    }
}
