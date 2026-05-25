<?php

namespace App\DTOs;

use App\Enums\LedgerSide;

readonly class LedgerEntryDto
{
    public function __construct(
        public int $accountId,
        public LedgerSide $side,
        public float $amount,
        public ?string $description = null,
    ) {}
}
