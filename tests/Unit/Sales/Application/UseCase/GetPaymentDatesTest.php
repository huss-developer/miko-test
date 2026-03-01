<?php

declare(strict_types=1);

namespace Tests\Unit\Sales\Application\UseCase;

use PHPUnit\Framework\TestCase;
use Sales\Application\UseCase\GetPaymentDates;
use Sales\Domain\Service\PaymentDateCalculator;

class GetPaymentDatesTest extends TestCase
{
    private PaymentDateCalculator $calculator;
    private GetPaymentDates $useCase;
    private int $year = 2026;

    protected function setUp(): void
    {
        $this->calculator = $this->createMock(PaymentDateCalculator::class);
        $this->useCase = new GetPaymentDates($this->calculator);
    }

    public function testExecuteCallsCalculatorForEachRemainingMonth(): void
    {
        $this->calculator
            ->expects($this->exactly(10))
            ->method('calculate');

        $this->useCase->execute(currentMonth: 3, year: $this->year);
    }

    public function testExecuteReturnsPaymentDatesArray(): void
    {
        $this->calculator
            ->expects($this->exactly(10))
            ->method('calculate');

        $paymentDates = $this->useCase->execute(currentMonth: 3, year: $this->year);

        $this->assertIsArray($paymentDates);
        $this->assertCount(10, $paymentDates);
    }
}
