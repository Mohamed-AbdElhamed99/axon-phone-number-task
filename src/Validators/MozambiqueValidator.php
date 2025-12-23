<?php

declare(strict_types=1);

namespace App\Validators;

use App\Contracts\AbstractValidator;

/**
 * Mozambique Phone Number Validator
 * 
 * Validates phone numbers for Mozambique (+258)
 * Pattern: (258) followed by optional space, then digit 2 or 8, then 7-8 more digits
 */
class MozambiqueValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Mozambique';
    protected const COUNTRY_CODE = '+258';
    protected const REGEX_PATTERN = '/\(258\)\ ?[28]\d{7,8}$/';
}