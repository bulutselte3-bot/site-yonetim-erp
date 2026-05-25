<?php

namespace App\Services;

use App\Enums\ChargeRunStatus;
use App\Enums\ChargeRunType;
use App\Enums\DistributionMethod;
use App\Models\ChargeRun;
use App\Models\ExpenseBill;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExpenseBillChargeService
{
    public function __construct(
        protected DistributionCalculator $calculator,
        protected AccountRepository $accounts,
        protected ChargeRunService $chargeRuns,
    ) {}

    /** @return Collection<int, Unit> */
    public function unitsForBill(ExpenseBill $bill): Collection
    {
        $query = Unit::query()
            ->with('block')
            ->where('status', 'active');

        if ($bill->distribution_method === DistributionMethod::Block) {
            if (! $bill->block_id) {
                throw ValidationException::withMessages([
                    'block_id' => 'Blok dağıtımı için blok seçilmelidir.',
                ]);
            }

            $query->where('block_id', $bill->block_id);
        }

        $units = $query->orderBy('block_id')->orderBy('door_no')->get();

        if ($units->isEmpty()) {
            throw ValidationException::withMessages([
                'distribution_method' => 'Dağıtım için uygun aktif birim bulunamadı.',
            ]);
        }

        return $units;
    }

    public function generateChargeRun(ExpenseBill $bill): ChargeRun
    {
        if ($bill->charge_run_id) {
            $existing = $bill->chargeRun;
            if ($existing && $existing->status !== ChargeRunStatus::Posted) {
                $existing->lines()->delete();
                $existing->delete();
                $bill->update(['charge_run_id' => null]);
            } elseif ($existing?->status === ChargeRunStatus::Posted) {
                throw ValidationException::withMessages([
                    'status' => 'Bu fatura zaten muhasebeye işlenmiş; taslak yeniden oluşturulamaz.',
                ]);
            }
        }

        $units = $this->unitsForBill($bill);
        $amounts = $this->calculator->distribute(
            (float) $bill->total_amount,
            $units,
            $bill->distribution_method,
        );

        return DB::transaction(function () use ($bill, $units, $amounts) {
            $run = ChargeRun::query()->create([
                'type' => ChargeRunType::Extra,
                'period_year' => (int) $bill->bill_date->format('Y'),
                'period_month' => (int) $bill->bill_date->format('m'),
                'title' => $bill->title,
                'run_date' => $bill->bill_date->format('Y-m-d'),
                'due_date' => ($bill->due_date ?? $bill->bill_date->copy()->addDays(15))->format('Y-m-d'),
                'status' => ChargeRunStatus::Draft,
                'notes' => $bill->notes,
            ]);

            $total = 0.0;

            foreach ($units as $unit) {
                $amount = $amounts[$unit->id] ?? 0;
                if ($amount <= 0) {
                    continue;
                }

                $account = $this->accounts->findOrCreateUnitAccount($unit);
                $line = $run->lines()->create([
                    'unit_id' => $unit->id,
                    'account_id' => $account->id,
                    'description' => $bill->title . ' - ' . $unit->label(),
                    'amount' => $amount,
                ]);
                $total += (float) $line->amount;
            }

            $run->update(['total_amount' => $total]);
            $bill->update(['charge_run_id' => $run->id, 'status' => 'draft']);

            return $run->fresh('lines');
        });
    }

    public function postBill(ExpenseBill $bill, int $userId): ExpenseBill
    {
        if (! $bill->charge_run_id) {
            $this->generateChargeRun($bill);
            $bill->refresh();
        }

        $run = $bill->chargeRun()->with('lines')->firstOrFail();

        if ($run->status !== ChargeRunStatus::Posted) {
            $this->chargeRuns->post($run, $userId);
        }

        $bill->update(['status' => 'posted']);

        return $bill->fresh(['chargeRun.lines']);
    }
}
