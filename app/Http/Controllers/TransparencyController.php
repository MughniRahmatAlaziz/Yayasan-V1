<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class TransparencyController extends Controller
{
    public function index()
    {
        $donations = Donation::with('program')
            ->where('status', 'success')
            ->where('is_anonymous', false)
            ->latest()
            ->paginate(20);

        return view('transparency.index', compact('donations'));
    }

    public function showAnnualReportPage()
    {
        // Ambil daftar tahun unik dari donasi yang sudah sukses
        $years = Donation::where('status', 'success')
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('transparency.report-page', compact('years'));
    }

    public function downloadAnnualReport(Request $request)
    {
        // Validasi input tahun
        $request->validate([
            'year' => 'required|numeric|digits:4',
        ]);

        $year = $request->input('year');

        // 1. Ambil data donasi yang sukses di tahun yang dipilih
        $donations = Donation::where('status', 'success')
            ->whereYear('created_at', $year)
            ->get();

        // Cek jika tidak ada donasi di tahun tersebut
        if ($donations->isEmpty()) {
            return back()->with('error', 'Tidak ada data donasi untuk tahun ' . $year);
        }

        // Query ini yang kita perbaiki
        $recapPerProgram = Donation::where('donations.status', 'success') // <-- PERBAIKAN DI SINI
            ->whereYear('donations.created_at', $year) // Beri prefix juga di sini untuk konsistensi
            ->join('programs', 'donations.program_id', '=', 'programs.id')
            ->select('programs.title', DB::raw('SUM(donations.amount) as total_amount'))
            ->groupBy('programs.title')
            ->get();

        $totalDonation = $donations->sum('amount');
        $totalTransactions = $donations->count();
        $totalDonors = $donations->unique('donator_email')->count();
        $recapPerProgram = Donation::where('donations.status', 'success')
            ->whereYear('donations.created_at', $year)
            ->join('programs', 'donations.program_id', '=', 'programs.id')
            ->select('programs.title', DB::raw('SUM(donations.amount) as total_amount'))
            ->groupBy('programs.title')
            ->get();

        $data = [
            'year' => $year,
            'totalDonation' => $totalDonation,
            'totalTransactions' => $totalTransactions,
            'totalDonors' => $totalDonors,
            'recapPerProgram' => $recapPerProgram,
        ];

        $pdf = Pdf::loadView('pdf.annual-report', $data);
        return $pdf->download('laporan-tahunan-' . $year . '.pdf');
    }
}
