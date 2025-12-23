<?php

declare(strict_types=1);

namespace App\Validators;

use App\Contracts\AbstractValidator;

/**
 * Cameroon Phone Number Validator
 * 
 * Validates phone numbers for Cameroon (+237)
 * Pattern: (237) followed by optional space, then digit 2,3,6 or 8, then 7-8 more digits
 */
class CameroonValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Cameroon';
    protected const COUNTRY_CODE = '+237';
    protected const REGEX_PATTERN = '/\(237\)\ ?[2368]\d{7,8}$/';
}