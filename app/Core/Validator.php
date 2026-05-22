<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function required(array $data, array $fields): self
    {
        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $this->errors[$field][] = 'Trường này là bắt buộc.';
            }
        }
        return $this;
    }

    public function email(array $data, string $field): self
    {
        if (!empty($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Email không hợp lệ.';
        }
        return $this;
    }

    public function minLength(array $data, string $field, int $length): self
    {
        if (!empty($data[$field]) && mb_strlen((string) $data[$field]) < $length) {
            $this->errors[$field][] = "Tối thiểu $length ký tự.";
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
}
