<?php

namespace App\Http\Controllers\Api;

// Laravel Core
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

// Model & Mail
use App\Models\Donation;
use App\Models\Subscription;
use App\Mail\DonationSuccess;

// Midtrans
use Midtrans\Config;
use Midtrans\Notification;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        // ... (Logika Awal & Konfigurasi Midtrans tetap sama) ...
        Log::info('--- [MIDTRANS WEBHOOK] Received New Notification ---');
        Log::info('Raw Request Body:', $request->all());

        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);

        try {
            $notification = new Notification();

            $status = $notification->transaction_status;
            $invoice = $notification->order_id;

            Log::info('Parsed Notification Data:', ['invoice' => $invoice, 'status' => $status]);

            $donation = Donation::where('invoice_number', $invoice)->first();

            if (!$donation) {
                Log::warning('Donation not found in database for invoice:', ['invoice' => $invoice]);
                return response()->json(['message' => 'Notification processed: Donation not found.']);
            }

            if ($donation->status === 'pending') {
                if ($status == 'settlement' || $status == 'capture') {
                    // --- Aksi untuk donasi SUKSES ---
                    $donation->update(['status' => 'success']);
                    $donation->program->increment('collected_amount', $donation->amount);

                    if ($donation->donationItem) {
                        $donation->donationItem->update(['status' => 'paid']);
                    }

                    // ======================================================================
                    // BAGIAN YANG HILANG: CEK & BUAT LANGGANAN DONASI RUTIN
                    // ======================================================================
                    if ($donation->donation_type === 'recurring' && $donation->user_id) {
                        // Cek lagi untuk memastikan belum ada subscription aktif untuk user & program ini
                        $existingSubscription = Subscription::where('user_id', $donation->user_id)
                            ->where('program_id', $donation->program_id)
                            ->where('status', 'active')
                            ->first();

                        if (!$existingSubscription) {
                            Subscription::create([
                                'user_id' => $donation->user_id,
                                'program_id' => $donation->program_id,
                                'amount' => $donation->amount,
                                'status' => 'active',
                                'next_charge_date' => now()->addMonth(), // Pengingat berikutnya 1 bulan dari sekarang
                            ]);
                            Log::info('SUCCESS: New recurring subscription pledge created.', ['invoice' => $invoice]);
                        }
                    }
                    // ======================================================================

                    // Kirim email konfirmasi
                    Mail::to($donation->donator_email)->send(new DonationSuccess($donation));
                    Log::info('SUCCESS: Donation status updated and email sent.', ['invoice' => $invoice]);
                } else if ($status == 'expire' || $status == 'cancel' || $status == 'deny') {
                    // --- Aksi untuk donasi GAGAL ---
                    $donation->update(['status' => 'failed']);
                    Log::info('Donation status updated to failed.', ['invoice' => $invoice]);
                }
            }

            Log::info('--- [MIDTRANS WEBHOOK] Process Finished Successfully ---');
            return response()->json(['message' => 'Notification handled successfully.']);
        } catch (\Exception $e) {
            // ... (Blok catch tetap sama) ...
            Log::error('--- [MIDTRANS WEBHOOK] EXCEPTION CAUGHT ---', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return response()->json(['error' => 'An error occurred.'], 500);
        }
    }
}
