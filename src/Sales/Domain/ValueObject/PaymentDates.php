<?php

declare(strict_types=1);

namespace Sales\Domain\ValueObject;

use DateTimeImmutable;

class PaymentDates
{
    public function __construct(
        private readonly string $month,
        private readonly DateTimeImmutable $salaryDate,
        private readonly DateTimeImmutable $bonusDate,
    ) {}

    public function month(): string
    {
        return $this->month;
    }

    public function salaryDate(): DateTimeImmutable
    {
        return $this->salaryDate;
    }

    public function bonusDate(): DateTimeImmutable
    {
        return $this->bonusDate;
    }
}
