<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Program;
use App\Models\Donation;
use App\Models\BankAccount;
use App\Models\DonationItem;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function create(Request $request, Program $program)
    {
        $item = null;
        if ($request->has('item')) {
            // Pastikan item yang diminta milik program yang benar dan masih tersedia
            $item = DonationItem::where('id', $request->item)
                ->where('program_id', $program->id)
                ->where('status', 'available')
                ->firstOrFail(); // Akan 404 jika tidak ditemukan
        }
        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('donations.create', compact('program', 'item', 'bankAccounts'));
    }

    public function store(Request $request, Program $program)
    {
        // 1. Inisialisasi & Validasi Dasar (Tidak Berubah)
        $item = $request->has('donation_item_id') ? DonationItem::findOrFail($request->donation_item_id) : null;

        $rules = [
            'donator_name' => 'required|string|max:255',
            'donator_email' => 'required|email|max:255',
            'note' => 'nullable|string',
            'payment_method' => 'required|in:midtrans,manual_transfer', // Validasi metode bayar
        ];

        // 2. Validasi Jumlah Donasi Dinamis (Tidak Berubah)
        $rules['amount'] = 'required|numeric';
        if ($item) {
            $rules['amount'] .= '|in:' . $item->amount;
        } else if ($program->fixed_amount) {
            $rules['amount'] .= '|in:' . $program->fixed_amount;
        } else {
            $rules['amount'] .= '|min:10000';
        }

        $request->validate($rules);

        // 3. Pengecekan Keamanan Item (Tidak Berubah)
        if ($item && $item->status != 'available') {
            return back()->with('error', 'Mohon maaf, objek donasi ini sudah tidak tersedia.');
        }

        // --- LOGIKA BARU DIMULAI DARI SINI ---

        $donationAmount = $request->amount;
        $invoiceNumber = 'INV/YYS/' . date('Ymd') . '/' . strtoupper(uniqid());

        // Siapkan data dasar donasi
        $donationData = [
            'user_id' => auth()->id(),
            'program_id' => $program->id,
            'donation_item_id' => $item->id ?? null,
            'invoice_number' => $invoiceNumber,
            'donator_name' => $request->donator_name,
            'donator_email' => $request->donator_email,
            'note' => $request->note,
            'status' => 'pending',
            'is_anonymous' => $request->has('is_anonymous'),
        ];

        // 4. PERCABANGAN JALAN: Cek Metode Pembayaran
        if ($request->payment_method === 'manual_transfer') {

            // Buat kode unik jika bukan donasi nominal tetap/per objek
            if (!$item && !$program->fixed_amount) {
                $uniqueCode = rand(100, 999);
                $donationAmount += $uniqueCode;
            }

            // Update jumlah donasi dengan kode unik
            $donationData['amount'] = $donationAmount;

            // Simpan donasi ke database
            $donation = Donation::create($donationData);

            // Kunci item jika ada
            if ($item) {
                $item->update(['status' => 'pending', 'donation_id' => $donation->id]);
            }

            // Arahkan ke halaman instruksi
            return redirect()->route('donations.instruction', $donation);
        } else { // Jika metode pembayaran adalah Midtrans

            // Gunakan jumlah donasi asli
            $donationData['amount'] = $donationAmount;

            // Simpan donasi ke database
            $donation = Donation::create($donationData);

            // Kunci item jika ada
            if ($item) {
                $item->update(['status' => 'pending', 'donation_id' => $donation->id]);
            }

            // --- Proses Midtrans (Kode lama kita) ---
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $donation->invoice_number,
                    'gross_amount' => $donation->amount,
                ],
                'customer_details' => [
                    'first_name' => $donation->donator_name,
                    'email' => $donation->donator_email,
                ],
            ];

            // Cek jika ini donasi rutin untuk simpan kartu
            if ($request->donation_type === 'recurring' && auth()->check()) {
                $params['credit_card'] = [
                    'save_token_id' => true
                ];
            }

            $paymentUrl = Snap::getSnapUrl($params);
            $donation->payment_url = $paymentUrl;
            $donation->save();

            // Arahkan ke halaman pembayaran Midtrans
            return redirect($paymentUrl);
        }
    }

    public function instruction(Donation $donation)
    {
        // Keamanan: pastikan donasi ini belum lunas & dibuat dalam 1 jam terakhir
        if ($donation->status != 'pending' || $donation->created_at < now()->subHour()) {
            abort(404);
        }
        $bankAccounts = BankAccount::where('is_active', true)->get();
        return view('donations.instruction', compact('donation', 'bankAccounts'));
    }
}
