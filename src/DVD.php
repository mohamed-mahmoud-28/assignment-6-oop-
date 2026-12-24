<?php

namespace Src;

use InvalidArgumentException;

class DVD extends LibraryItem
{
    public function __construct(
        int $id,
        string $title,
        int $year,
        private int $durationMinutes,
        private string $regionCode
    ) {
        parent::__construct($id, $title, $year);

        $this->setDurationMinutes($durationMinutes);
        $this->setRegionCode($regionCode);
    }

    // Setters
    public function setDurationMinutes(int $durationMinutes): void
    {
        if ($durationMinutes <= 0) {
            throw new InvalidArgumentException("Invalid Duration");
        }

        $this->durationMinutes = $durationMinutes;
    }

    public function setRegionCode(string $regionCode): void
    {
        if (empty(trim($regionCode))) {
            throw new InvalidArgumentException("Invalid Region Code");
        }

        $this->regionCode = $regionCode;
    }

    // Getters
    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function getRegionCode(): string
    {
        return $this->regionCode;
    }

    // Override
    public function getInfo(): string
    {
        return parent::getInfo() . "<br>" .
            "Duration: " . $this->durationMinutes . " Minutes<br>" .
            "Region Code: " . $this->regionCode;
    }
}
