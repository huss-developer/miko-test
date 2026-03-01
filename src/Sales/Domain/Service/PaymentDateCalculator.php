<?php

declare(strict_types=1);

namespace Sales\Domain\Service;

use DateTimeImmutable;
use Sales\Domain\ValueObject\PaymentDates;

class PaymentDateCalculator
{
    public function calculate(int $month, int $year): PaymentDates
    {
        if ($month < 1 || $month > 12) {
            throw new \DomainException('Month must be between 1 and 12');
        }

        $salaryDate = $this->calculateSalaryDate($month, $year);
        $bonusDate  = $this->calculateBonusDate($month, $year);
        $monthName  = DateTimeImmutable::createFromFormat('m', (string) $month)->format('F');

        return new PaymentDates($monthName, $salaryDate, $bonusDate);
    }

    private function calculateSalaryDate(int $month, int $year): DateTimeImmutable
    {
        $lastDay = new DateTimeImmutable("last day of $year-$month");

        // N = ISO weekday: 1 (Mon) through 7 (Sun)
        $dayOfWeek = (int) $lastDay->format('N');

        if ($dayOfWeek === 6) { // Saturday
            return $lastDay->modify('-1 day');
        }

        if ($dayOfWeek === 7) { // Sunday
            return $lastDay->modify('-2 days');
        }

        return $lastDay;
    }

    private function calculateBonusDate(int $month, int $year): DateTimeImmutable
    {
        $fifteenth = new DateTimeImmutable("$year-$month-15");

        $dayOfWeek = (int) $fifteenth->format('N');

        if ($dayOfWeek <= 5) {
            return $fifteenth;
        }

        // Weekend — find next Wednesday
        $daysUntilWednesday = (3 - $dayOfWeek + 7) % 7;

        // already Wednesday somehow — push to next week
        if ($daysUntilWednesday === 0) {
            $daysUntilWednesday = 7;
        }

        return $fifteenth->modify("+$daysUntilWednesday days");
    }
}
