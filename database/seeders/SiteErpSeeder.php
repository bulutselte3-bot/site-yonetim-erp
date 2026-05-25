<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Models\ExpenseBill;
use App\Models\ExpenseCategory;
use App\Models\HeatingPeriod;
use App\Models\HeatingUnitReading;
use App\Models\NotificationOutbox;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\SiteExpense;
use App\Models\User;
use App\Models\SiteSetting;
use App\Models\Unit;
use App\Repositories\AccountRepository;
use App\Services\ChargeRunService;
use App\Services\HeatingChargeService;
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
            'bank_iban' => 'TR00 0000 0000 0000 0000 0000 00',
            'default_dues_amount' => 850,
            'currency' => 'TRY',
        ]);

        $accounts = app(AccountRepository::class);
        $accounts->systemAccount('1020', 'Banka Kasası', \App\Enums\AccountType::Bank);
        $accounts->systemAccount('4100', 'Aidat Gelirleri', \App\Enums\AccountType::Revenue);
        $accounts->systemAccount('4200', 'Isınma Gelirleri', \App\Enums\AccountType::Revenue);
        $accounts->systemAccount('4300', 'Ek Gider Tahakkuku', \App\Enums\AccountType::Revenue);
        $accounts->systemAccount('5100', 'Site Giderleri', \App\Enums\AccountType::Expense);

        ExpenseCategory::query()->create(['code' => 'GEN', 'name' => 'Genel Giderler']);
        ExpenseCategory::query()->create(['code' => 'BAK', 'name' => 'Bakım Onarım']);
        ExpenseCategory::query()->create(['code' => 'ISI', 'name' => 'Isınma']);

        \App\Models\Block::query()->create(['code' => 'A', 'name' => 'A Blok', 'sort_order' => 1]);
        \App\Models\Block::query()->create(['code' => 'B', 'name' => 'B Blok', 'sort_order' => 2]);

        $this->call(UnitSeeder::class);
        $this->call(ResidentSeeder::class);

        $units = Unit::query()->where('status', 'active')->orderedForHeating()->get();

        $chargeService = app(ChargeRunService::class);
        $duesRun = $chargeService->createDuesRun((int) date('Y'), (int) date('m'), 850, 1);
        $chargeService->post($duesRun, 1);

        $heatingPeriod = HeatingPeriod::query()->create([
            'year' => (int) date('Y'),
            'month_from' => 10,
            'month_to' => max(1, (int) date('m') - 1),
            'label' => 'Isınma ' . date('Y') . '/' . max(1, (int) date('m') - 1),
            'total_cost' => 48500,
            'distribution_method' => 'consumption',
            'status' => 'draft',
        ]);

        $heatingService = app(HeatingChargeService::class);
        $heatingService->ensureReadingsForPeriod($heatingPeriod);

        foreach ($units as $idx => $unit) {
            $previous = 1000 + ($idx * 50);
            $current = $previous + (80 + ($idx % 7) * 15);
            $reading = HeatingUnitReading::query()
                ->where('heating_period_id', $heatingPeriod->id)
                ->where('unit_id', $unit->id)
                ->first();
            $reading->update([
                'previous_index' => $previous,
                'current_index' => $current,
            ]);
            $heatingService->syncConsumption($reading);
        }

        $heatingService->calculateShares($heatingPeriod);
        $heatingRun = $heatingService->createChargeRunFromPeriod($heatingPeriod, 1);
        $chargeService->post($heatingRun, 1);

        $extraBill = ExpenseBill::query()->create([
            'title' => 'Asansör Bakım Faturası',
            'bill_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'expense_category_id' => 2,
            'total_amount' => 4800,
            'distribution_method' => 'equal',
            'status' => 'draft',
        ]);
        app(\App\Services\ExpenseBillChargeService::class)->postBill($extraBill, 1);

        SiteExpense::query()->create([
            'expense_category_id' => 1,
            'expense_date' => now()->subDays(5)->toDateString(),
            'vendor' => 'Temizlik A.Ş.',
            'description' => 'Aylık temizlik',
            'amount' => 3200,
            'invoice_no' => 'TEM-001',
            'payment_method' => 'bank_transfer',
        ]);

        NotificationOutbox::query()->create([
            'channel' => 'email',
            'recipient' => 'info@orneksite.test',
            'subject' => 'Aidat hatırlatma',
            'payload' => ['type' => 'dues_reminder', 'period' => date('Y-m')],
            'status' => 'pending',
            'scheduled_at' => now()->addHour(),
        ]);

        $paymentService = app(PaymentService::class);
        foreach ($units->take(6) as $idx => $unit) {
            $owner = $unit->primaryOwner();
            $payment = Payment::query()->create([
                'number' => 'TAH-' . str_pad((string) ($idx + 1), 5, '0', STR_PAD_LEFT),
                'payment_date' => now()->subDays($idx + 1)->toDateString(),
                'unit_id' => $unit->id,
                'payer_name' => $owner?->fullName() ?? 'Sakin',
                'amount' => 850,
                'method' => PaymentMethod::BankTransfer,
            ]);
            $paymentService->recordAndPost($payment, 1);
        }

        $portalResident = Resident::query()
            ->where('email', 'recep.kilic@orneksite.test')
            ->first();

        if ($portalResident) {
            User::query()
                ->where('email', 'sakin@siteyonetim.test')
                ->update(['resident_id' => $portalResident->id]);
        }
    }
}
