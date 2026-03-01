<?php

declare(strict_types=1);

namespace Tests\Unit\Sales\Domain\Service;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Sales\Domain\Service\PaymentDateCalculator;

class PaymentDateCalculatorTest extends TestCase
{
    private PaymentDateCalculator $paymentDateCalculator;
    private int $year = 2026;

    protected function setUp(): void
    {
        $this->paymentDateCalculator = new PaymentDateCalculator();
    }

    public function testCalculatesPaymentDatesForWeekday(): void
    {
        $month = 4;
        $validSalaryDate = new DateTimeImmutable("last day of $this->year-$month");
        $validBonusDate = new DateTimeImmutable("$this->year-$month-15");
        $paymentDates = $this->paymentDateCalculator->calculate($month, $this->year);

        $this->assertEquals('April', $paymentDates->month());
        $this->assertEquals($validSalaryDate, $paymentDates->salaryDate());
        $this->assertEquals($validBonusDate, $paymentDates->bonusDate());
    }

    public function testSalaryDateMoveLastToWeekday(): void
    {
        $month = 5; // Last day falls into Sunday
        $validSalaryDate = new DateTimeImmutable("2026-05-29");
        $paymentDates = $this->paymentDateCalculator->calculate($month, $this->year);

        $this->assertEquals($validSalaryDate, $paymentDates->salaryDate());
    }

    public function testBonusDateMoveLastToNextWednesday(): void
    {
        $month = 2; // 15th falls on a Sunday
        $validSalaryDate = new DateTimeImmutable("2026-02-18");
        $paymentDates = $this->paymentDateCalculator->calculate($month, $this->year);

        $this->assertEquals($validSalaryDate, $paymentDates->bonusDate());
    }

    public function testCalculateIncorrectMonthNumber(): void
    {
        $month = 13;
        $this->expectException(\DomainException::class);
        $this->paymentDateCalculator->calculate($month, $this->year);
    }
}
