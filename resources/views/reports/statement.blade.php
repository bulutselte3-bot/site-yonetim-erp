<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Cari Ekstre</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #334155; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Daire Cari Ekstre</h1>
    <p><strong>{{ $unit->label() }}</strong></p>
    <table>
        <thead>
            <tr>
                <th>Tarih</th>
                <th>Fiş</th>
                <th>Açıklama</th>
                <th class="right">Borç</th>
                <th class="right">Alacak</th>
                <th class="right">Bakiye</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['number'] }}</td>
                    <td>{{ $row['description'] }}</td>
                    <td class="right">{{ number_format($row['debit'], 2, ',', '.') }}</td>
                    <td class="right">{{ number_format($row['credit'], 2, ',', '.') }}</td>
                    <td class="right">{{ number_format($row['balance'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
