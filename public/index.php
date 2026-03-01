<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Sales\Application\UseCase\GetPaymentDates;
use Sales\Domain\Service\PaymentDateCalculator;
use Shared\Infrastructure\CsvExporter;

$calculator = new PaymentDateCalculator();
$useCase    = new GetPaymentDates($calculator);
$exporter   = new CsvExporter();

if (isset($_GET['download'])) {
    $paymentDates = $useCase->execute((int) date('n'), (int) date('Y'));
    $csv          = $exporter->export($paymentDates);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="payment-dates-' . date('Y') . '.csv"');
    echo $csv;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calendar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
<a href="/docs/thought-process.pdf" target="_blank" class="btn-thought">
    <span class="btn-thought__icon">💡</span>
    Thought Process PDF
</a>
<div class="card">
    <p class="eyebrow">Miko Test · Huss</p>
    <h1>Payment Schedule <?= date('Y') ?></h1>
    <div class="meta">
        <div class="meta-item">
            <span>Current month</span>
            <strong><?= date('F') ?></strong>
        </div>
        <div class="meta-item">
            <span>Months remaining</span>
            <strong><?= 13 - (int) date('n') ?></strong>
        </div>
    </div>

    <a href="?download=1" class="btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Download CSV
    </a>

</div>
</body>
</html>
