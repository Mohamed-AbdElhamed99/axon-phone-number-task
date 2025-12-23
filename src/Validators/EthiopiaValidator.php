<?php

declare(strict_types=1);

namespace App\Validators;

use App\Contracts\AbstractValidator;

/**
 * Ethiopia Phone Number Validator
 * 
 * Validates phone numbers for Ethiopia (+251)
 * Pattern: (251) followed by optional space, then digit 1-5 or 9, then 8 more digits
 */
class EthiopiaValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Ethiopia';
    protected const COUNTRY_CODE = '+251';
    protected const REGEX_PATTERN = '/\(251\)\ ?[1-59]\d{8}$/';
}