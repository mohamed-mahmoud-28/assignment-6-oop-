<?php

namespace Src;

use InvalidArgumentException;

class Triangle extends Shape
{
    private float $base;
    private float $height;

    public function __construct(float $base, float $height)
    {
        $this->setBase($base);
        $this->setHeight($height);
    }

    // Setters
    public function setBase(float $base): void
    {
        if ($base <= 0) {
            throw new InvalidArgumentException("Base must be greater than zero");
        }

        $this->base = $base;
    }

    public function setHeight(float $height): void
    {
        if ($height <= 0) {
            throw new InvalidArgumentException("Height must be greater than zero");
        }

        $this->height = $height;
    }

    // Getters
    public function getBase(): float
    {
        return $this->base;
    }

    public function getHeight(): float
    {
        return $this->height;
    }

    // Calculate Area
    public function calculateArea(): float
    {
        return ($this->base * $this->height) / 2;
    }
}
