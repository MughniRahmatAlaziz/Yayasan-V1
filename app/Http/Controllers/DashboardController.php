<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $donations = auth()->user()
            ->donations()
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('donations'));
    }

    public function downloadCertificate(Donation $donation)
    {
        // 1. Keamanan: Pastikan yang download adalah pemilik donasi
        if (auth()->id() != $donation->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Pastikan donasi sudah sukses
        if ($donation->status != 'success') {
            return back()->with('error', 'Sertifikat hanya tersedia untuk donasi yang sudah berhasil.');
        }

        // 3. Siapkan data untuk dikirim ke view sertifikat
        $data = [
            'donation' => $donation
        ];

        // 4. Buat PDF dari view
        $pdf = Pdf::loadView('pdf.certificate', $data)->setPaper('a4', 'landscape');

        // 5. Atur nama file dan paksa browser untuk men-download (INI BAGIAN YANG DIPERBAIKI)
        $cleanInvoice = str_replace('/', '-', $donation->invoice_number);
        $fileName = 'sertifikat-donasi-' . $cleanInvoice . '.pdf';
        return $pdf->download($fileName);
    }
}
