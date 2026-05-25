@extends('reports.layout')

@section('title', 'Gelir-Gider')
@section('report-title', 'Gelir - Gider Özeti')

@section('content')
    <div class="metric"><strong>Gelir (Tahsilat):</strong> {{ number_format($income, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Gider:</strong> {{ number_format($expenses, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Net:</strong> {{ number_format($net, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Geciken Aidat (dönem):</strong> {{ number_format($overdue, 2, ',', '.') }} ₺</div>
@endsection
