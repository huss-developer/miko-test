# Mikko Test — Dawn Technology

A small PHP application that calculates salary and bonus payment dates for a fictional company's sales department.

## Requirements

- Docker

## Running the application

```bash
docker-compose up --build
```

Open [http://localhost:8080](http://localhost:8080) and click **Download CSV** to get the payment dates for the remainder of the current year.

## Running the tests

```bash
./vendor/bin/phpunit
```

## Architecture

```
src/
    Sales/
        Domain/
            Service/PaymentDateCalculator.php   # Business logic
            ValueObject/PaymentDates.php         # Immutable result per month
        Application/
            UseCase/GetPaymentDates.php          # Orchestration
    Shared/
        Infrastructure/
            CsvExporter.php                      # CSV generation
public/
    index.php                                    # Entry point
    css/main.css
    docs/thought-process.pdf
tests/
    Unit/
        Sales/Domain/Service/PaymentDateCalculatorTest.php
        Sales/Application/UseCase/GetPaymentDatesTest.php
        Shared/Infrastructure/CsvExporterTest.php
```

## Business rules

- **Salary**: paid on the last day of the month. If Saturday or Sunday → previous Friday.
- **Bonus**: paid on the 15th of the month. If weekend → first Wednesday after the 15th.

## Stack

- PHP 8.3
- PHPUnit 12.5
- Docker (PHP built-in server)
- No framework
