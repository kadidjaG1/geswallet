<?php
namespace App\Config;

class Validator
{
    private static array $errors = [];

    public static function isEmpty(string $data, string $key, string $msg = "Ce champ est obligatoire"): void
    {
        if (empty(trim($data))) {
            self::$errors[$key] = $msg;
        }
    }

    public static function isPositive(float $value, string $key, string $msg = "La valeur doit être positive"): void
    {
        if ($value < 0) {
            self::$errors[$key] = $msg;
        }
    }

    public static function isStrictlyPositive(float $value, string $key, string $msg = "La valeur doit être strictement positive"): void
    {
        if ($value <= 0) {
            self::$errors[$key] = $msg;
        }
    }

    public static function getErrors(): array
    {
        return self::$errors;
    }

    public static function validate(): bool
    {
        return count(self::$errors) === 0;
    }

    public static function reset(): void
    {
        self::$errors = [];
    }
}