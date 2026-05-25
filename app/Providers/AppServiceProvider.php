<?php

namespace App\Providers;

use App\Models\Block;
use App\Models\ChargeRun;
use App\Models\ExpenseBill;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\SiteExpense;
use App\Models\Unit;
use App\Policies\BlockPolicy;
use App\Policies\ChargeRunPolicy;
use App\Policies\ExpenseBillPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ResidentPolicy;
use App\Policies\SiteExpensePolicy;
use App\Policies\UnitPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(ChargeRun::class, ChargeRunPolicy::class);
        Gate::policy(Unit::class, UnitPolicy::class);
        Gate::policy(Resident::class, ResidentPolicy::class);
        Gate::policy(ExpenseBill::class, ExpenseBillPolicy::class);
        Gate::policy(SiteExpense::class, SiteExpensePolicy::class);
        Gate::policy(Block::class, BlockPolicy::class);
    }
}
