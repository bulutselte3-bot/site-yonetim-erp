<?php

namespace Database\Seeders;

use App\Enums\ChargeRunType;
use App\Enums\PaymentMethod;
use App\Models\Block;
use App\Models\ChargeRun;
use App\Models\ExpenseBill;
use App\Models\ExpenseCategory;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\SiteExpense;
use App\Models\SiteSetting;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use App\Services\ChargeRunService;
use App\Services\PaymentService;
use Illuminate\Database\Seeder;

class SiteErpSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->create([
            'site_name' => 'Örnek Site Yönetimi',
            'address' => 'İstanbul, Türkiye',
            'phone' => '+90 212 000 00 00',
            'email' => 'info@orneksite.test',
            'default_dues_amount' => 850,
            'currency' => 'TRY',
        ]);

        $accounts = app(AccountRepository::class);
        $accounts->systemAccount('1020', 'Banka Kasası', \App\Enums\AccountType::Bank);
        $accounts->systemAccount('4100', 'Aidat Gelirleri', \App\Enums\AccountType::Revenue);
        $accounts->systemAccount('5100', 'Site Giderleri', \App\Enums\AccountType::Expense);

        ExpenseCategory::query()->create(['code' => 'GEN', 'name' => 'Genel Giderler']);
        ExpenseCategory::query()->create(['code' => 'BAK', 'name' => 'Bakım Onarım']);
        ExpenseCategory::query()->create(['code' => 'ISI', 'name' => 'Isınma']);

        $blockA = Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        $blockB = Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);

        $units = [];
        foreach ([$blockA, $blockB] as $block) {
            for ($i = 1; $i <= 12; $i++) {
                $unit = Unit::query()->create([
                    'block_id' => $block->id,
                    'door_no' => (string) $i,
                    'floor' => (int) ceil($i / 4),
                    'gross_m2' => 95 + $i,
                    'net_m2' => 78 + $i,
                    'share_ratio' => 1.0,
                    'status' => 'active',
                ]);
                $accounts->findOrCreateUnitAccount($unit);
                $units[] = $unit;
            }
        }

        foreach (array_slice($units, 0, 8) as $index => $unit) {
            $resident = Resident::query()->create([
                'first_name' => 'Sakin',
                'last_name' => (string) ($index + 1),
                'email' => "sakin{$index}@orneksite.test",
                'phone' => '555000' . str_pad((string) $index, 4, '0', STR_PAD_LEFT),
            ]);
            $unit->residents()->attach($resident->id, [
                'role' => 'owner',
                'is_primary' => true,
                'started_at' => now()->subYear()->toDateString(),
            ]);
        }

        $chargeService = app(ChargeRunService::class);
        $duesRun = $chargeService->createDuesRun((int) date('Y'), (int) date('m'), 850, 1);
        $chargeService->post($duesRun, 1);

        $heatingRun = ChargeRun::query()->create([
            'type' => ChargeRunType::Heating,
            'period_year' => (int) date('Y'),
            'period_month' => max(1, (int) date('m') - 1),
            'title' => 'Isınma ' . date('Y'),
            'run_date' => now()->toDateString(),
            'due_date' => now()->addDays(20)->toDateString(),
            'status' => \App\Enums\ChargeRunStatus::Posted,
            'total_amount' => 24000,
            'posted_at' => now(),
        ]);
        foreach ($units as $unit) {
            $heatingRun->lines()->create([
                'unit_id' => $unit->id,
                'account_id' => $unit->account_id,
                'description' => 'Isınma payı',
                'amount' => 1000,
            ]);
        }

        ExpenseBill::query()->create([
            'title' => 'Asansör Bakım Faturası',
            'bill_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'expense_category_id' => 2,
            'total_amount' => 4800,
            'distribution_method' => 'equal',
            'status' => 'posted',
        ]);

        SiteExpense::query()->create([
            'expense_category_id' => 1,
            'expense_date' => now()->subDays(5)->toDateString(),
            'vendor' => 'Temizlik A.Ş.',
            'description' => 'Aylık temizlik',
            'amount' => 3200,
            'invoice_no' => 'TEM-001',
            'payment_method' => 'bank_transfer',
        ]);

        $paymentService = app(PaymentService::class);
        foreach (array_slice($units, 0, 6) as $idx => $unit) {
            $payment = Payment::query()->create([
                'number' => 'TAH-' . str_pad((string) ($idx + 1), 5, '0', STR_PAD_LEFT),
                'payment_date' => now()->subDays($idx + 1)->toDateString(),
                'unit_id' => $unit->id,
                'payer_name' => 'Sakin ' . ($idx + 1),
                'amount' => 850,
                'method' => PaymentMethod::BankTransfer,
            ]);
            $paymentService->recordAndPost($payment, 1);
        }
    }
}
