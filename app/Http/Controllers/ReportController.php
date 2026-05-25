<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Unit;
use App\Services\AccountStatementService;
use App\Services\DashboardMetricsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function statement(Request $request)
    {
        $unit = Unit::query()->with('account', 'block')->findOrFail($request->integer('unit'));
        $rows = app(AccountStatementService::class)->statement(
            $unit->account,
            $request->get('from'),
            $request->get('to'),
        );

        $pdf = Pdf::loadView('reports.statement', [
            'unit' => $unit,
            'rows' => $rows,
        ]);

        return $pdf->download('ekstre-' . $unit->id . '.pdf');
    }

    public function receipt(Payment $payment)
    {
        $payment->load('unit.block');

        $pdf = Pdf::loadView('reports.receipt', ['payment' => $payment]);

        return $pdf->download('makbuz-' . $payment->number . '.pdf');
    }

    public function incomeExpense()
    {
        $metrics = app(DashboardMetricsService::class);

        $pdf = Pdf::loadView('reports.income-expense', [
            'income' => $metrics->income(),
            'expenses' => $metrics->expenses(),
            'overdue' => $metrics->overdueDues(),
        ]);

        return $pdf->download('gelir-gider.pdf');
    }
}
