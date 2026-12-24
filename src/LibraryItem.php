<?php

namespace Src;

use InvalidArgumentException;

class LibraryItem
{
    public function __construct(
        private int $id,
        private string $title,
        private int $year
    ) {
        $this->setId($id);
        $this->setTitle($title);
        $this->setYear($year);
    }

    // Setters
    public function setId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid ID Number");
        }

        $this->id = $id;
    }

    public function setTitle(string $title): void
    {
        if (empty(trim($title))) {
            throw new InvalidArgumentException("Title cannot be empty");
        }

        $this->title = $title;
    }

    public function setYear(int $year): void
    {
        if ($year < 0) {
            throw new InvalidArgumentException("Invalid Year");
        }

        $this->year = $year;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    // Get Info
    public function getInfo(): string
    {
        return "Library Item Information<br>" .
            "ID: " . $this->id . "<br>" .
            "Title: " . $this->title . "<br>" .
            "Year: " . $this->year;
    }
}
