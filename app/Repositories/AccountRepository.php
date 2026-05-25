<?php

namespace App\Repositories;

use App\Enums\AccountType;
use App\Models\Account;
use App\Models\Unit;

class AccountRepository
{
    public function findOrCreateUnitAccount(Unit $unit): Account
    {
        if ($unit->account_id) {
            return $unit->account;
        }

        $code = sprintf('UNIT-%04d', $unit->id);

        $account = Account::query()->create([
            'code' => $code,
            'name' => $unit->label(),
            'type' => AccountType::Unit,
            'unit_id' => $unit->id,
            'is_system' => false,
            'is_active' => true,
        ]);

        $unit->update(['account_id' => $account->id]);

        return $account;
    }

    public function systemAccount(string $code, string $name, AccountType $type): Account
    {
        return Account::query()->firstOrCreate(
            ['code' => $code],
            ['name' => $name, 'type' => $type, 'is_system' => true, 'is_active' => true],
        );
    }
}
