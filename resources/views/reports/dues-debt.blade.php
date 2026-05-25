@extends('reports.layout')

@section('title', 'Borç Aidat')
@section('report-title', 'Borç / Aidat Özeti')

@section('content')
    <div class="metric"><strong>Borçlandırılan Aidat:</strong> {{ number_format($charged, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Tahsil Edilen:</strong> {{ number_format($collected, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Açık Bakiye (dönem):</strong> {{ number_format($outstanding, 2, ',', '.') }} ₺</div>
    <div class="metric"><strong>Geciken (tahmini):</strong> {{ number_format($overdue, 2, ',', '.') }} ₺</div>
@endsection
