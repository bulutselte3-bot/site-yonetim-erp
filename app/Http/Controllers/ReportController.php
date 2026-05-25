<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Unit;
use App\Services\AccountStatementService;
use App\Services\DashboardMetricsService;
use App\Services\ResidentPortalService;
use App\Services\SiteContextService;
use App\Support\MonthlyReportPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function statement(Request $request)
    {
        $request->validate([
            'unit' => ['required', 'integer'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $unit = Unit::query()->with('account', 'block')->findOrFail($request->integer('unit'));
        app(ResidentPortalService::class)->assertCanAccessUnit($request->user(), $unit->id);

        [$from, $to, $periodLabel] = $this->resolveDateRange($request);

        $rows = app(AccountStatementService::class)->statement(
            $unit->account,
            $from,
            $to,
        );

        $pdf = Pdf::loadView('reports.statement', [
            'siteName' => app(SiteContextService::class)->siteName(),
            'periodLabel' => $periodLabel,
            'unit' => $unit,
            'rows' => $rows,
        ]);

        return $pdf->download('ekstre-' . $unit->id . '-' . ($request->integer('year') ?: 'ozet') . '.pdf');
    }

    public function receipt(Payment $payment)
    {
        if ($payment->unit_id) {
            app(ResidentPortalService::class)->assertCanAccessUnit(request()->user(), $payment->unit_id);
        }

        $payment->load('unit.block');

        $pdf = Pdf::loadView('reports.receipt', ['payment' => $payment]);

        return $pdf->download('makbuz-' . $payment->number . '.pdf');
    }

    public function incomeExpense(Request $request)
    {
        $this->denySiteWideReportForPortalUser($request);

        [$year, $month] = $this->resolveYearMonth($request);
        $period = MonthlyReportPeriod::from($year, $month);
        $metrics = app(DashboardMetricsService::class);

        $pdf = Pdf::loadView('reports.income-expense', [
            'siteName' => app(SiteContextService::class)->siteName(),
            'periodLabel' => $period->label(),
            'income' => $metrics->income($year, $month),
            'expenses' => $metrics->expenses($year, $month),
            'net' => $metrics->netForMonth($year, $month),
            'overdue' => $metrics->overdueDues($year, $month),
        ]);

        return $pdf->download('gelir-gider-' . $year . '-' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function collections(Request $request)
    {
        [$year, $month] = $this->resolveYearMonth($request);
        $period = MonthlyReportPeriod::from($year, $month);
        [$from, $to] = $period->dateRange();

        $paymentsQuery = Payment::query()
            ->with('unit.block')
            ->whereBetween('payment_date', [$from, $to]);

        $portal = app(ResidentPortalService::class);
        if ($portal->isPortalUser($request->user())) {
            $unitIds = $portal->allowedUnitIds($request->user());
            if ($unitIds === []) {
                abort(403);
            }
            $paymentsQuery->whereIn('unit_id', $unitIds);
        }

        $payments = $paymentsQuery
            ->orderBy('payment_date')
            ->orderBy('number')
            ->get();

        $total = (float) $payments->sum('amount');

        $pdf = Pdf::loadView('reports.collections', [
            'siteName' => app(SiteContextService::class)->siteName(),
            'periodLabel' => $period->label(),
            'payments' => $payments,
            'total' => $total,
        ]);

        return $pdf->download('tahsilat-' . $year . '-' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function duesDebt(Request $request)
    {
        [$year, $month] = $this->resolveYearMonth($request);
        $period = MonthlyReportPeriod::from($year, $month);
        $metrics = app(DashboardMetricsService::class);
        $portal = app(ResidentPortalService::class);

        if ($portal->isPortalUser($request->user())) {
            $unitIds = $portal->allowedUnitIds($request->user());
            if ($unitIds === []) {
                abort(403);
            }
            $charged = $metrics->duesChargedForMonthForUnits($year, $month, $unitIds);
            $collected = $metrics->collectionsForUnits($year, $month, $unitIds);
            $overdue = $metrics->overdueDuesForUnits($unitIds);
        } else {
            $charged = $metrics->duesChargedForMonth($year, $month);
            $collected = $metrics->collections($year, $month);
            $overdue = $metrics->overdueDues($year, $month);
        }

        $pdf = Pdf::loadView('reports.dues-debt', [
            'siteName' => app(SiteContextService::class)->siteName(),
            'periodLabel' => $period->label(),
            'charged' => $charged,
            'collected' => $collected,
            'outstanding' => max(0, $charged - $collected),
            'overdue' => $overdue,
        ]);

        return $pdf->download('borc-aidat-' . $year . '-' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    /** @return array{0: ?string, 1: ?string, 2: ?string} */
    protected function resolveDateRange(Request $request): array
    {
        if ($request->filled('year') && $request->filled('month')) {
            $period = MonthlyReportPeriod::from(
                $request->integer('year'),
                $request->integer('month'),
            );

            return [...$period->dateRange(), $period->label()];
        }

        return [
            $request->get('from'),
            $request->get('to'),
            null,
        ];
    }

    protected function denySiteWideReportForPortalUser(Request $request): void
    {
        if (app(ResidentPortalService::class)->isPortalUser($request->user())) {
            abort(403, 'Site geneli gelir-gider raporuna erişim yetkiniz yok.');
        }
    }

    /** @return array{0: int, 1: int} */
    protected function resolveYearMonth(Request $request): array
    {
        $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
        ]);

        return [
            $request->integer('year') ?: (int) now()->year,
            $request->integer('month') ?: (int) now()->month,
        ];
    }
}
