<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CaseModel;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

            // Create report - for public reports, we might not have a reporter_id
            $report = Report::create([
                'case_id' => $request->case_id,
                'reporter_id' => null, // Anonymous report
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
}
