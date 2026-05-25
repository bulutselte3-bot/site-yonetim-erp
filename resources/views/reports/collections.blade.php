@extends('reports.layout')

@section('title', 'Tahsilat Özeti')
@section('report-title', 'Tahsilat Özeti')

@section('content')
    <div class="metric"><strong>Toplam Tahsilat:</strong> {{ number_format($total, 2, ',', '.') }} ₺</div>
    <table>
        <thead>
            <tr>
                <th>Fiş No</th>
                <th>Tarih</th>
                <th>Daire</th>
                <th>Ödeyen</th>
                <th class="right">Tutar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->number }}</td>
                    <td>{{ $payment->payment_date->format('d.m.Y') }}</td>
                    <td>{{ $payment->unit?->label() }}</td>
                    <td>{{ $payment->payer_name }}</td>
                    <td class="right">{{ number_format($payment->amount, 2, ',', '.') }} ₺</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Bu ay için tahsilat kaydı yok.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="4">Toplam</td>
                <td class="right">{{ number_format($total, 2, ',', '.') }} ₺</td>
            </tr>
        </tbody>
    </table>
@endsection
