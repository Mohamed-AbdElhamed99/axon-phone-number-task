<?php

declare(strict_types=1);

namespace App\Models;

class PhoneNumber
{
    public function __construct(private readonly string $number)
    {
    
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    //extract country code from (XXX) XXXXX 
    public function extractCountryCode(): ?string
    {
        if (preg_match('/^\((\d+)\)/', $this->number, $matches)) {
            return '+' . $matches[1];
        }
        return null;
    }

    //extract number without country code
    public function extractLocalNumber(): string
    {
        // Remove country code pattern (XXX) and any leading space
        return trim(preg_replace('/^\(\d+\)\s*/', '', $this->number)) ?? trim($this->number);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            number: $data['phone']
        );
    }
}