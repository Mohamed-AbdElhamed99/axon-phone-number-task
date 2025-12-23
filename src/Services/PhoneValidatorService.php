<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\PhoneNumberDTO;
use App\Models\PhoneNumber;
use App\Contracts\ValidatorInterface;
use App\Validators\CameroonValidator;
use App\Validators\EthiopiaValidator;
use App\Validators\MoroccoValidator;
use App\Validators\MozambiqueValidator;
use App\Validators\UgandaValidator;

/**
 * Phone Validator Service
 * 
 * Central service for phone number validation.
 * Manages all country validators and provides validation logic.
 */
class PhoneValidatorService
{
    /**
     * @var ValidatorInterface[] Registered validators indexed by country code
     */
    private array $validators = [];

    /**
     * @var array Country code to country name mapping
     */
    private array $countryCodeMap = [];

    public function __construct()
    {
        $this->registerDefaultValidators();
    }

    /**
     * Register default validators for all supported countries
     */
    private function registerDefaultValidators(): void
    {
        $this->registerValidator(new CameroonValidator());
        $this->registerValidator(new EthiopiaValidator());
        $this->registerValidator(new MoroccoValidator());
        $this->registerValidator(new MozambiqueValidator());
        $this->registerValidator(new UgandaValidator());
    }

    /**
     * Register a new validator
     *
     * @param ValidatorInterface $validator
     * @return self
     */
    public function registerValidator(ValidatorInterface $validator): self
    {
        $code = $validator->getCountryCode();
        $this->validators[$code] = $validator;
        $this->countryCodeMap[$code] = $validator->getCountryName();

        return $this;
    }

    /**
     * Get all supported countries
     *
     * @return array [country_code => country_name]
     */
    public function getSupportedCountries(): array
    {
        return $this->countryCodeMap;
    }

    /**
     * Find the appropriate validator for a phone number
     *
     * @param string $phoneNumber
     * @return ValidatorInterface|null
     */
    public function findValidator(string $phoneNumber): ?ValidatorInterface
    {
        foreach ($this->validators as $validator) {
            if ($validator->canHandle($phoneNumber)) {
                return $validator;
            }
        }

        return null;
    }

    /**
     * Validate a phone number and determine its validity state
     *
     * @param string $phoneNumber
     * @return bool
     */
    public function isValid(string $phoneNumber): bool
    {
        $validator = $this->findValidator($phoneNumber);

        if ($validator === null) {
            return false;
        }

        return $validator->validate($phoneNumber);
    }

    /**
     * Detect the country of a phone number based on its prefix
     *
     * @param string $phoneNumber
     * @return string|null Country name or null if not found
     */
    public function detectCountry(string $phoneNumber): ?string
    {
        $validator = $this->findValidator($phoneNumber);

        return $validator?->getCountryName();
    }

    /**
     * Detect the country code from a phone number
     *
     * @param string $phoneNumber
     * @return string|null Country code or null if not found
     */
    public function detectCountryCode(string $phoneNumber): ?string
    {
        $validator = $this->findValidator($phoneNumber);

        return $validator?->getCountryCode();
    }

    /**
     * Extract the local number (without country code) from a phone number
     *
     * @param string $phoneNumber
     * @return string
     */
    public function extractLocalNumber(string $phoneNumber): string
    {
        // Remove country code pattern (XXX) and any leading space
        return preg_replace('/^\(\d+\)\s*/', '', $phoneNumber) ?? $phoneNumber;
    }

    /**
     * Process a PhoneNumber entity into a categorized DTO
     *
     * @param PhoneNumber $phoneNumber
     * @return PhoneNumberDTO
     */
    public function categorize(PhoneNumber $phoneNumber): PhoneNumberDTO
    {
        $number = $phoneNumber->getNumber();
        $country = $this->detectCountry($number) ?? 'Unknown';
        $countryCode = $this->detectCountryCode($number) ?? '';
        $isValid = $this->isValid($number);
        $localNumber = $this->extractLocalNumber($number);

        return new PhoneNumberDTO(
            country: $country,
            state: $isValid ? PhoneNumberDTO::STATE_VALID : PhoneNumberDTO::STATE_INVALID,
            countryCode: $countryCode,
            number: $localNumber,
            fullNumber: $number
        );
    }

    /**
     * Process multiple phone numbers
     *
     * @param PhoneNumber[] $phoneNumbers
     * @return PhoneNumberDTO[]
     */
    public function categorizeAll(array $phoneNumbers): array
    {
        return array_map(
            fn(PhoneNumber $phone) => $this->categorize($phone),
            $phoneNumbers
        );
    }

    /**
     * Get country name by country code
     *
     * @param string $countryCode
     * @return string|null
     */
    public function getCountryNameByCode(string $countryCode): ?string
    {
        return $this->countryCodeMap[$countryCode] ?? null;
    }
}