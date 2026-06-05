<?php
declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (trim((string) $value) === '') {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function email(string $field, mixed $value, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (trim((string) $value) !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function minLength(string $field, mixed $value, int $minimum, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (mb_strlen(trim((string) $value)) < $minimum) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function regex(string $field, mixed $value, string $pattern, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        $stringValue = trim((string) $value);

        if ($stringValue !== '' && preg_match($pattern, $stringValue) !== 1) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function date(string $field, mixed $value, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (!$this->isValidDate((string) $value)) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function notPastDate(string $field, mixed $value, string $message): self
    {
        if ($this->hasError($field) || !$this->isValidDate((string) $value)) {
            return $this;
        }

        if ((string) $value < date('Y-m-d')) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function afterOrEqual(string $field, mixed $value, mixed $otherValue, string $message): self
    {
        if ($this->hasError($field) || !$this->isValidDate((string) $value) || !$this->isValidDate((string) $otherValue)) {
            return $this;
        }

        if ((string) $value < (string) $otherValue) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function numericMin(string $field, mixed $value, int|float $minimum, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (!is_numeric($value) || (float) $value < $minimum) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function in(string $field, mixed $value, array $allowed, string $message): self
    {
        if ($this->hasError($field)) {
            return $this;
        }

        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    private function hasError(string $field): bool
    {
        return array_key_exists($field, $this->errors);
    }

    private function isValidDate(string $value): bool
    {
        if ($value === '') {
            return false;
        }

        $date = \DateTime::createFromFormat('Y-m-d', $value);

        return $date instanceof \DateTime && $date->format('Y-m-d') === $value;
    }
}
