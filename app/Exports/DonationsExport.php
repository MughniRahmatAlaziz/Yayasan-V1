<?php

namespace App\Exports;

use App\Models\Donation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Ambil semua donasi yang sukses, beserta relasi ke program dan user
        return Donation::with(['program', 'user'])->where('status', 'success')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Ini adalah judul untuk setiap kolom di file Excel
        return [
            'Invoice',
            'Program Donasi',
            'Donatur',
            'Email',
            'Jumlah',
            'Status',
            'Anonim',
            'Tanggal Donasi',
        ];
    }

    /**
     * @param Donation $donation
     * @return array
     */
    public function map($donation): array
    {
        // Ini adalah data untuk setiap baris, sesuaikan dengan headings()
        return [
            $donation->invoice_number,
            $donation->program->title,
            $donation->donator_name,
            $donation->donator_email,
            $donation->amount,
            $donation->status,
            $donation->is_anonymous ? 'Ya' : 'Tidak',
            $donation->created_at->format('d-m-Y H:i'),
        ];
    }
}
