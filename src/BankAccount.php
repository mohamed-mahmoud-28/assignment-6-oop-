<?php

namespace Src;

use InvalidArgumentException;

class BankAccount
{
    private int $accountNumber;
    private float $balance;

    public function __construct(int $accountNumber, float $balance)
    {
        $this->setAccountNumber($accountNumber);
        $this->setBalance($balance);
    }

    // Setters
    public function setAccountNumber(int $accountNumber): void
    {
        if ($accountNumber <= 0) {
            throw new InvalidArgumentException("Invalid Account Number");
        }

        $this->accountNumber = $accountNumber;
    }

    public function setBalance(float $balance): void
    {
        if ($balance < 0) {
            throw new InvalidArgumentException("Balance cannot be negative");
        }

        $this->balance = $balance;
    }

    // Getters
    public function getAccountNumber(): int
    {
        return $this->accountNumber;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    // Deposit
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Deposit amount must be positive");
        }

        $this->balance += $amount;
    }

    // Withdraw
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Withdraw amount must be positive");
        }

        if ($amount > $this->balance) {
            throw new InvalidArgumentException("Insufficient balance");
        }

        $this->balance -= $amount;
    }
}
