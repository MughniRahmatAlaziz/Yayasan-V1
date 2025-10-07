<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat Donasi</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        .certificate-container { border: 10px solid #f0ad4e; padding: 50px; width: 700px; margin: auto; }
        .header { text-align: center; }
        .header h1 { font-size: 36px; margin: 0; color: #333; }
        .header h2 { font-size: 24px; margin-top: 10px; color: #555; }
        .content { text-align: center; margin-top: 40px; }
        .content p { font-size: 18px; line-height: 1.6; }
        .donor-name { font-size: 28px; font-weight: bold; color: #d9534f; margin: 20px 0; }
        .footer { text-align: center; margin-top: 60px; }
        .signature { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="header">
            <h2>Sertifikat Donasi</h2>
            <h1>{{ config('app.name') }}</h1>
        </div>

        <div class="content">
            <p>Dengan tulus memberikan penghargaan ini kepada:</p>
            <div class="donor-name">
                {{ $donation->donator_name }}
            </div>
            <p>
                Atas partisipasi dan donasinya sebesar <strong>Rp {{ number_format($donation->amount) }}</strong>
                untuk program <strong>"{{ $donation->program->title }}"</strong>.
            </p>
            <p>
                Semoga apa yang telah diberikan menjadi ladang amal jariyah dan dibalas oleh Allah SWT dengan pahala yang berlipat ganda. Aamiin.
            </p>
        </div>

        <div class="footer">
            <p>Diberikan pada tanggal {{ $donation->updated_at->format('d F Y') }}</p>
            <div class="signature">
                <p>_________________________</p>
                <p><strong>Ketua Yayasan</strong></p>
            </div>
        </div>
    </div>
</body>
</html>