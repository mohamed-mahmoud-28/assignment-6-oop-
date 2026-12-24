<?php

namespace Src;

use InvalidArgumentException;

class File
{
    private string $name;
    private float $size;

    public function __construct(string $name, float $size)
    {
        $this->setName($name);
        $this->setSize($size);
    }

    // Setters
    public function setName(string $name): void
    {
        if (empty(trim($name))) {
            throw new InvalidArgumentException("Name cannot be empty");
        }

        $this->name = $name;
    }

    public function setSize(float $size): void
    {
        if ($size < 0) {
            throw new InvalidArgumentException("Size cannot be negative");
        }

        $this->size = $size;
    }

    // Getters
    public function getName(): string
    {
        return $this->name;
    }

    public function getSize(): float
    {
        return $this->size;
    }

    // Static Method
    public static function getTotalSize(array $files): float
    {
        $totalSize = 0;

        foreach ($files as $file) {

            if (!$file instanceof self) {
                throw new InvalidArgumentException("All elements must be File objects");
            }

            $totalSize += $file->getSize();
        }

        return $totalSize;
    }
}
