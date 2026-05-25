<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Gelir Gider</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; color: #334155; }
        h1 { font-size: 22px; }
        .metric { margin: 12px 0; padding: 12px; background: #f8fafc; border-left: 4px solid #64748b; }
    </style>
</head>
<body>
    <h1>Gelir - Gider Özeti</h1>
    <div class="metric"><strong>Gelir (Tahsilat):</strong> {{ number_format($income, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Gider:</strong> {{ number_format($expenses, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Net:</strong> {{ number_format($income - $expenses, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Geciken Aidat (tahmini):</strong> {{ number_format($overdue, 2, ',', '.') }} ₺</div>
</body>
</html>
