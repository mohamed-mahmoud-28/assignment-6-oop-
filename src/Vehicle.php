<?php

namespace Src;

use InvalidArgumentException;

class Vehicle
{
    public function __construct(
        private string $brand,
        private string $model,
        private int $year
    ) {
        $this->setYear($year);
    }

    public function setYear(int $year): void
    {
        if ($year < 1886) {
            throw new InvalidArgumentException("Invalid year");
        }

        $this->year = $year;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getDetails(): string
    {
        return "Vehicle Details: Brand: $this->brand | Model: $this->model | Year: $this->year";
    }
}