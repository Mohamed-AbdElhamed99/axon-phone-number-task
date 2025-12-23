<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Validator Interface
 * 
 * Contract for all country-specific phone number validators.
 * Implements Strategy pattern allowing different validation algorithms.
 */
interface ValidatorInterface
{
    /**
     * Validate a phone number against the country's pattern
     *
     * @param string $phoneNumber The phone number to validate
     * @return bool True if valid, false otherwise
     */
    public function validate(string $phoneNumber): bool;

    /**
     * Get the country code (e.g., +237)
     *
     * @return string
     */
    public function getCountryCode(): string;

    /**
     * Get the country name
     *
     * @return string
     */
    public function getCountryName(): string;

    /**
     * Get the regex pattern used for validation
     *
     * @return string
     */
    public function getRegexPattern(): string;

    /**
     * Check if this validator can handle the given phone number
     * based on the country code prefix
     *
     * @param string $phoneNumber
     * @return bool
     */
    public function canHandle(string $phoneNumber): bool;
}