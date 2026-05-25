<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Tahsilat Makbuzu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #334155; }
        .box { border: 2px solid #64748b; padding: 24px; max-width: 480px; margin: 40px auto; }
        h1 { text-align: center; font-size: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>TAHSİLAT MAKBUZU</h1>
        <p><strong>No:</strong> {{ $payment->number }}</p>
        <p><strong>Tarih:</strong> {{ $payment->payment_date->format('d.m.Y') }}</p>
        <p><strong>Daire:</strong> {{ $payment->unit->label() }}</p>
        <p><strong>Ödeyen:</strong> {{ $payment->payer_name }}</p>
        <p><strong>Tutar:</strong> {{ number_format($payment->amount, 2, ',', '.') }} ₺</p>
        <p><strong>Yöntem:</strong> {{ $payment->method->label() }}</p>
    </div>
</body>
</html>
