<?php

declare(strict_types=1);

namespace Tests\Unit\Shared\Infrastructure;

use PHPUnit\Framework\TestCase;
use Sales\Domain\ValueObject\PaymentDates;
use Shared\Infrastructure\CsvExporter;
use Tests\Unit\Sales\Domain\ValueObject\PaymentDatesMother;

class CsvExporterTest extends TestCase
{
    private array $paymentDate;
    private CsvExporter $csvExporter;

    protected function setUp(): void
    {
        $this->paymentDate = PaymentDatesMother::createMany(7);
        $this->csvExporter = new CsvExporter();
    }

    public function testCsvExporterExportsAllPaymentDates(): void
    {
        $csv = $this->csvExporter->export($this->paymentDate);
        $paymentDates = explode("\n", $csv);

        $this->assertCount(8, $paymentDates);
    }
}
