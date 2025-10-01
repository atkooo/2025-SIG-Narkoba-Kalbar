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
        // Public reports don't need to select existing cases
        // Admin will handle case association and verification
        return view('public.reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:5|max:100',
            'report_content' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB
            'incident_datetime' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'detailed_address' => 'required|string|max:1000',
            'is_confidential' => 'boolean',
            'is_anonymous' => 'boolean',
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

            // Create report without case_id - admin will handle case association
            $report = Report::create([
                'case_id' => null, // No case association required
                'reporter_id' => auth()->id(),
                'report_type' => 'community_report', // Default untuk laporan masyarakat
                'title' => $request->title,
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'status' => 'pending',
                'report_number' => $reportNumber,
                'incident_datetime' => $request->incident_datetime,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'detailed_address' => $request->detailed_address,
                'is_confidential' => $request->boolean('is_confidential'),
                'is_anonymous' => $request->boolean('is_anonymous'),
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
            
            // Log the error for debugging
            \Log::error('Error creating report: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Only delete attachment if it was created
            if (isset($attachmentPath) && $attachmentPath) {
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
        
        try {
            // Get the last report number for this year/month
            $lastReport = Report::where('report_number', 'like', "RPT-{$year}{$month}%")
                ->orderBy('report_number', 'desc')
                ->first();
            
            if ($lastReport && $lastReport->report_number) {
                // Extract the sequence number and increment
                $lastNumber = (int) substr($lastReport->report_number, -4);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            
            return "RPT-{$year}{$month}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            // Fallback if there's any database error
            \Log::error('Error generating report number: ' . $e->getMessage());
            return "RPT-{$year}{$month}0001";
        }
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
            'need_info' => $reports->where('status', 'need_info')->count(),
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

    /**
     * Submit additional information for report that needs more info
     */
    public function submitAdditionalInfo(Request $request, $id)
    {
        $report = Report::where('report_id', $id)
            ->where('reporter_id', auth()->id())
            ->where('status', 'need_info')
            ->firstOrFail();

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
