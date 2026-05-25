<?php

namespace App\Support;

use Carbon\Carbon;

class MonthlyReportPeriod
{
    public function __construct(
        public readonly int $year,
        public readonly int $month,
    ) {}

    public static function current(): self
    {
        $now = now();

        return new self((int) $now->year, (int) $now->month);
    }

    public static function from(int $year, int $month): self
    {
        return new self($year, $month);
    }

    public function start(): Carbon
    {
        return Carbon::create($this->year, $this->month, 1)->startOfDay();
    }

    public function end(): Carbon
    {
        return $this->start()->copy()->endOfMonth()->endOfDay();
    }

    /** @return array{0: string, 1: string} */
    public function dateRange(): array
    {
        return [
            $this->start()->toDateString(),
            $this->end()->toDateString(),
        ];
    }

    public function label(): string
    {
        return self::monthName($this->month) . ' ' . $this->year;
    }

    public static function monthName(int $month): string
    {
        return self::monthOptions()[$month] ?? (string) $month;
    }

    /** @return array<int, string> */
    public static function monthOptions(): array
    {
        return [
            1 => 'Ocak',
            2 => 'Şubat',
            3 => 'Mart',
            4 => 'Nisan',
            5 => 'Mayıs',
            6 => 'Haziran',
            7 => 'Temmuz',
            8 => 'Ağustos',
            9 => 'Eylül',
            10 => 'Ekim',
            11 => 'Kasım',
            12 => 'Aralık',
        ];
    }

    /** @return array<int, int> */
    public static function yearOptions(int $span = 5): array
    {
        $current = (int) now()->year;
        $years = [];

        for ($y = $current; $y >= $current - $span; $y--) {
            $years[$y] = $y;
        }

        return $years;
    }
}
