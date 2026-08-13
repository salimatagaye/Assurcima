<?php

declare(strict_types=1);

final class Validator
{
    public static function required(array $payload, array $fields): void
    {
        foreach ($fields as $field) {
            $value = $payload[$field] ?? null;
            if ($value === null || (is_string($value) && trim($value) === '')) {
                throw new ValidationException('Le champ ' . $field . ' est obligatoire.');
            }
        }
    }

    public static function email(string $value, string $fieldName = 'email'): string
    {
        $clean = trim($value);
        if (!filter_var($clean, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Le champ ' . $fieldName . ' est invalide.');
        }

        return $clean;
    }

    public static function text(string $value, string $fieldName, int $min = 1, int $max = 255): string
    {
        $clean = trim($value);
        $len = mb_strlen($clean);

        if ($len < $min || $len > $max) {
            throw new ValidationException('Le champ ' . $fieldName . ' doit avoir entre ' . $min . ' et ' . $max . ' caracteres.');
        }

        return $clean;
    }

    public static function decimal(float $value, string $fieldName, float $min, float $max): float
    {
        if ($value < $min || $value > $max) {
            throw new ValidationException('Le champ ' . $fieldName . ' est hors limites.');
        }

        return $value;
    }

    public static function integer(int $value, string $fieldName, int $min, int $max): int
    {
        if ($value < $min || $value > $max) {
            throw new ValidationException('Le champ ' . $fieldName . ' est hors limites.');
        }

        return $value;
    }

    public static function enum(string $value, string $fieldName, array $allowed): string
    {
        if (!in_array($value, $allowed, true)) {
            throw new ValidationException('Le champ ' . $fieldName . ' est invalide.');
        }

        return $value;
    }

    public static function date(string $value, string $fieldName): string
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new ValidationException('Le champ ' . $fieldName . ' doit etre une date valide.');
        }

        return $value;
    }

    public static function strongPassword(string $value): string
    {
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,72}$/';
        if (!preg_match($pattern, $value)) {
            throw new ValidationException('Le mot de passe doit contenir min 8 caracteres, majuscule, minuscule, chiffre et caractere special.');
        }

        return $value;
    }

    public static function username(string $value, string $fieldName = 'username'): string
    {
        $clean = trim($value);
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/', $clean)) {
            throw new ValidationException('Le champ ' . $fieldName . ' doit contenir 3 a 40 caracteres sans espaces (lettres, chiffres, point, tiret, underscore).');
        }

        return $clean;
    }
}
