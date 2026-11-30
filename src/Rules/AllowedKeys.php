<?php
namespace Seblhaire\TableBuilder\Rules;

use Illuminate\Contracts\Validation\Rule;

class AllowedKeys implements Rule
{
    public function __construct(private array $allowedKeys) {}

    public function passes(string $attribute, mixed $value): bool
    {
        if (!is_array($value)) {
            return false;
        }
        return empty(array_diff(array_keys($value), $this->allowedKeys));
    }

    public function message(): string
    {
        return __('validation.allowed_keys', ['keys' => implode(', ', $this->allowedKeys)]);
    }
}