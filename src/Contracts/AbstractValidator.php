<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Abstract Base Validator
 * 
 * Provides common functionality for all country validators.
 * Child classes only need to define their specific constants.
 */
abstract class AbstractValidator implements ValidatorInterface
{
    /**
     * Country name - to be defined in child classes
     */
    protected const COUNTRY_NAME = '';

    /**
     * Country code - to be defined in child classes
     */
    protected const COUNTRY_CODE = '';

    /**
     * Regex pattern - to be defined in child classes
     */
    protected const REGEX_PATTERN = '';

    /**
     * @inheritDoc
     */
    public function validate(string $phoneNumber): bool
    {
        if (empty(static::REGEX_PATTERN)) {
            return false;
        }

        return preg_match(static::REGEX_PATTERN, $phoneNumber) === 1;
    }

    /**
     * @inheritDoc
     */
    public function getCountryCode(): string
    {
        return static::COUNTRY_CODE;
    }

    /**
     * @inheritDoc
     */
    public function getCountryName(): string
    {
        return static::COUNTRY_NAME;
    }

    /**
     * @inheritDoc
     */
    public function getRegexPattern(): string
    {
        return static::REGEX_PATTERN;
    }

    /**
     * @inheritDoc
     */
    public function canHandle(string $phoneNumber): bool
    {
        // Extract country code number from the constant (e.g., +237 -> 237)
        $codeNumber = ltrim(static::COUNTRY_CODE, '+');
        
        // Check if phone number starts with (XXX) pattern matching this country
        return str_starts_with($phoneNumber, "({$codeNumber})");
    }
}