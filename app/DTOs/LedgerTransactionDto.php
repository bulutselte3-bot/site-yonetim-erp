<?php

namespace App\DTOs;

readonly class LedgerTransactionDto
{
    /**
     * @param  array<LedgerEntryDto>  $entries
     */
    public function __construct(
        public string $number,
        public string $transactionDate,
        public string $type,
        public string $description,
        public array $entries,
        public ?string $referenceType = null,
        public ?int $referenceId = null,
        public ?int $createdBy = null,
    ) {}
}
