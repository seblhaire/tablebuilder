<?php
namespace Seblhaire\TableBuilder\Rules;

use Illuminate\Contracts\Validation\Rule;


/**
 * Rule that checks if a key in parameter belongs to allowed keys
 */
final class AllowedKeys implements Rule
{
    public function __construct(private array $allowedKeys) {}
    
    /**
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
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