<?php

declare(strict_types=1);

namespace App\Validators;

use App\Contracts\AbstractValidator;

/**
 * Morocco Phone Number Validator
 * 
 * Validates phone numbers for Morocco (+212)
 * Pattern: (212) followed by optional space, then digit 5-9, then 8 more digits
 */
class MoroccoValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Morocco';
    protected const COUNTRY_CODE = '+212';
    protected const REGEX_PATTERN = '/\(212\)\ ?[5-9]\d{8}$/';
}