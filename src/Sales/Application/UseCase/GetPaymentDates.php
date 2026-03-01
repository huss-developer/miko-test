<?php

declare(strict_types=1);

namespace Sales\Application\UseCase;

use Sales\Domain\Service\PaymentDateCalculator;
use Sales\Domain\ValueObject\PaymentDates;

final class GetPaymentDates
{
    public function __construct(
        private readonly PaymentDateCalculator $calculator,
    ) {}

    /** @return PaymentDates[] */
    public function execute(int $currentMonth, int $year): array
    {
        $results = [];

        // start from current month through end of year
        for ($month = $currentMonth; $month <= 12; $month++) {
            $results[] = $this->calculator->calculate($month, $year);
        }

        return $results;
    }
}
