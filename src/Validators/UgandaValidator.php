<?php

declare(strict_types=1);

namespace App\Validators;

use App\Contracts\AbstractValidator;

/**
 * Uganda Phone Number Validator
 * 
 * Validates phone numbers for Uganda (+256)
 * Pattern: (256) followed by optional space, then exactly 9 digits
 */
class UgandaValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Uganda';
    protected const COUNTRY_CODE = '+256';
    protected const REGEX_PATTERN = '/\(256\)\ ?\d{9}$/';
}