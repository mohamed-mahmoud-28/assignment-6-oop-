<?php

namespace Src;

use InvalidArgumentException;

class Rectangle extends Shape
{
    private float $width;
    private float $height;

    public function __construct(float $width, float $height)
    {
        $this->setWidth($width);
        $this->setHeight($height);
    }

    // Setters
    public function setWidth(float $width): void
    {
        if ($width <= 0) {
            throw new InvalidArgumentException("Width must be greater than zero");
        }

        $this->width = $width;
    }

    public function setHeight(float $height): void
    {
        if ($height <= 0) {
            throw new InvalidArgumentException("Height must be greater than zero");
        }

        $this->height = $height;
    }

    // Getters
    public function getWidth(): float
    {
        return $this->width;
    }

    public function getHeight(): float
    {
        return $this->height;
    }

    // Calculate Area
    public function calculateArea(): float
    {
        return $this->width * $this->height;
    }
}
