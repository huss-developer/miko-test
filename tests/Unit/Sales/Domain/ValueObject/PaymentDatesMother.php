<?php

declare(strict_types=1);

namespace Tests\Unit\Sales\Domain\ValueObject;

use DateTimeImmutable;
use Sales\Domain\ValueObject\PaymentDates;

class PaymentDatesMother
{
    public static function create(): PaymentDates
    {
        return new PaymentDates(
            month: 'July',
            salaryDate: new DateTimeImmutable('2026-07-30'),
            bonusDate: new DateTimeImmutable('2026-07-15'),
        );
    }

    /** @return PaymentDates[] */
    public static function createMany(int $count): array
    {
        if ($count < 1 || $count > 12) {
            throw new \InvalidArgumentException('Cannot create more than 12 payment dates');
        }

        return array_fill(0, $count, self::create());
    }
}
