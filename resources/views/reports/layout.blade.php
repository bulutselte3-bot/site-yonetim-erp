<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Rapor')</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #334155; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .meta { color: #64748b; margin-bottom: 20px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        .right { text-align: right; }
        .metric { margin: 10px 0; padding: 10px; background: #f8fafc; border-left: 4px solid #64748b; }
        .total { font-weight: bold; background: #e2e8f0; }
    </style>
</head>
<body>
    <h1>{{ $siteName }}</h1>
    <div class="meta">
        <div><strong>@yield('report-title')</strong></div>
        <div>Dönem: {{ $periodLabel }}</div>
        <div>Oluşturma: {{ now()->format('d.m.Y H:i') }}</div>
    </div>
    @yield('content')
</body>
</html>
