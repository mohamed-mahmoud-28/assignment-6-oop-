<?php

namespace Src;

use InvalidArgumentException;

class Book extends LibraryItem
{
    public function __construct(
        int $id,
        string $title,
        int $year,
        private string $author,
        private int $pages
    ) {
        parent::__construct($id, $title, $year);

        $this->setAuthor($author);
        $this->setPages($pages);
    }

    // Setters
    public function setAuthor(string $author): void
    {
        if (empty(trim($author))) {
            throw new InvalidArgumentException("Author cannot be empty");
        }

        $this->author = $author;
    }

    public function setPages(int $pages): void
    {
        if ($pages <= 0) {
            throw new InvalidArgumentException("Pages must be greater than zero");
        }

        $this->pages = $pages;
    }

    // Getters
    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getPages(): int
    {
        return $this->pages;
    }

    // Override
    public function getInfo(): string
    {
        return parent::getInfo() . "<br>" .
            "Author: " . $this->author . "<br>" .
            "Pages: " . $this->pages;
    }
}
