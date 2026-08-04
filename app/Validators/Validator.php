<?php
declare(strict_types=1);

namespace App\Validators;

final class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '') {
            $this->errors[$field] = $label . ' is required.';
        }
        return $this;
    }

    public function email(string $field, string $label, bool $optional = true): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '' && $optional) {
            return $this;
        }
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $label . ' must be a valid email address.';
        }
        return $this;
    }

    public function mobile(string $field, string $label, bool $optional = true): self
    {
        $value = preg_replace('/\s+/', '', (string) ($this->data[$field] ?? ''));
        if (($value === '' || $value === null) && $optional) {
            return $this;
        }
        if (!preg_match('/^[6-9]\d{9}$/', (string) $value)) {
            $this->errors[$field] = $label . ' must be a valid 10-digit Indian mobile number.';
        }
        return $this;
    }

    public function pincode(string $field, string $label, bool $optional = true): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '' && $optional) {
            return $this;
        }
        if (!preg_match('/^[1-9][0-9]{5}$/', $value)) {
            $this->errors[$field] = $label . ' must be a valid 6-digit PIN code.';
        }
        return $this;
    }

    public function pan(string $field, string $label, bool $optional = true): self
    {
        $value = strtoupper(trim((string) ($this->data[$field] ?? '')));
        if ($value === '' && $optional) {
            return $this;
        }
        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $value)) {
            $this->errors[$field] = $label . ' must be a valid PAN (e.g. ABCDE1234F).';
        }
        return $this;
    }

    public function gstin(string $field, string $label, bool $optional = true): self
    {
        $value = strtoupper(trim((string) ($this->data[$field] ?? '')));
        if ($value === '' && $optional) {
            return $this;
        }
        if (!preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $value)) {
            $this->errors[$field] = $label . ' must be a valid 15-character GSTIN.';
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if (mb_strlen($value) > $max) {
            $this->errors[$field] = $label . ' must not exceed ' . $max . ' characters.';
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label, bool $optional = true): self
    {
        $value = $this->data[$field] ?? null;
        if (($value === null || $value === '') && $optional) {
            return $this;
        }
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = $label . ' has an invalid value.';
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }
}
