@extends('reports.layout')

@section('title', 'Cari Ekstre')
@section('report-title', 'Daire Cari Ekstre')

@section('content')
    <p><strong>{{ $unit->label() }}</strong></p>
    @if(!empty($periodLabel))
        <p class="meta">Dönem: {{ $periodLabel }}</p>
    @endif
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
@endsection
