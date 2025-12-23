<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * Phone Number Data Transfer Object
 * 
 * Immutable object representing a categorized phone number
 * with all information needed for display.
 */
class PhoneNumberDTO
{
    public const STATE_VALID = 'OK';
    public const STATE_INVALID = 'NOK';

    /**
     * @param int $id Original database ID
     * @param string $country Country name
     * @param string $state Validation state (OK/NOK)
     * @param string $countryCode Country code (e.g., +237)
     * @param string $number Local phone number (without country code)
     * @param string $fullNumber Full phone number as stored
     */
    public function __construct(
        public readonly string $country,
        public readonly string $state,
        public readonly string $countryCode,
        public readonly string $number,
        public readonly string $fullNumber
    ) {
    }

    /**
     * Check if the phone number is valid
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->state === self::STATE_VALID;
    }

    /**
     * Convert to array for JSON serialization or template rendering
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'country' => $this->country,
            'state' => $this->state,
            'country_code' => $this->countryCode,
            'number' => $this->number,
            'full_number' => $this->fullNumber,
        ];
    }
}