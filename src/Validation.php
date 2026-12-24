<?php

namespace Src;

class Validation
{
    // Validate Email
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Validate Password
    public static function validatePassword(string $password): bool
    {
        return preg_match('/^(?=.*\d).{8,}$/', $password) === 1;
    }

    // Validate Required Field
    public static function validateRequired(string $value): bool
    {
        return !empty(trim($value));
    }

    // Validate Numeric Value
    public static function validateNumber(int|float|string $value): bool
    {
        return is_numeric($value);
    }
}
