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

            // Create report - save reporter_id for authenticated users
            $report = Report::create([
                'case_id' => $request->case_id,
                'reporter_id' => auth()->id(), // Save the authenticated user's ID
                'report_type' => $request->report_type,
                'report_content' => $request->report_content,
                'attachment' => $attachmentPath,
                'submitted_at' => now(),
                'status' => 'pending',
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Laporan berhasil disubmit dan menunggu persetujuan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan laporan: ' . $e->getMessage()]);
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
