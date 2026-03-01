<?php

declare(strict_types=1);

namespace Shared\Infrastructure;

use Sales\Domain\ValueObject\PaymentDates;

final class CsvExporter
{
    /** @param PaymentDates[] $paymentDates */
    public function export(array $paymentDates): string
    {
        $lines = ["Month,Salary Payment Date,Bonus Payment Date"];

        foreach ($paymentDates as $entry) {
            $lines[] = sprintf(
                '%s,%s,%s',
                $entry->month(),
                $entry->salaryDate()->format('d-m-Y'),
                $entry->bonusDate()->format('d-m-Y'),
            );
        }

        return implode("\n", $lines);
    }
}
