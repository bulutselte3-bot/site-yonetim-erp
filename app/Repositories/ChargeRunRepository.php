<?php

namespace App\Repositories;

use App\Enums\ChargeRunType;
use App\Models\ChargeRun;
use Illuminate\Database\Eloquent\Builder;

class ChargeRunRepository
{
    public function queryByType(ChargeRunType $type): Builder
    {
        return ChargeRun::query()->where('type', $type)->latest('run_date');
    }
}
