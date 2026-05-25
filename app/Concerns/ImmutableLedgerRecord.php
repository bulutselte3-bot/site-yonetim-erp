<?php

namespace App\Concerns;

use RuntimeException;

trait ImmutableLedgerRecord
{
    /** @return list<string> */
    protected static function immutableLedgerAllowedAttributes(): array
    {
        return [];
    }

    public static function bootImmutableLedgerRecord(): void
    {
        static::updating(function ($model): void {
            $dirty = array_diff(array_keys($model->getDirty()), ['updated_at']);
            $allowed = static::immutableLedgerAllowedAttributes();

            if ($allowed !== [] && empty(array_diff($dirty, $allowed))) {
                return;
            }

            throw new RuntimeException('Defter kayıtları değiştirilemez. Ters kayıt (reversal) kullanın.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('Defter kayıtları silinemez. Ters kayıt (reversal) kullanın.');
        });
    }
}
