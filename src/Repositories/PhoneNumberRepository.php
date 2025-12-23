<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use App\Models\PhoneNumber;

/**
 * Phone Number Repository
 * 
 * Data access layer for phone numbers.
 * Handles all database operations related to phone numbers.
 */
class PhoneNumberRepository
{
    /**
     * @param PDO $connection Database connection
     */
    public function __construct(
        private readonly PDO $connection
    ) {
    }

    /**
     * Find all phone numbers with pagination
     *
     * @param int $limit Number of records to fetch
     * @param int $offset Starting offset
     * @return PhoneNumber[]
     */
    public function findAll(int $limit, int $offset): array
    {
        $sql = "SELECT id, phone FROM customer ORDER BY id ASC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $this->hydrateResults($stmt->fetchAll());
    }

    /**
     * Find phone numbers by country code with pagination
     *
     * @param string $countryCode Country code pattern (e.g., "237" for Cameroon)
     * @param int $limit Number of records to fetch
     * @param int $offset Starting offset
     * @return PhoneNumber[]
     */
    public function findByCountryCode(string $countryCode, int $limit, int $offset): array
    {
        // Remove + if present for database search
        $codePattern = ltrim($countryCode, '+');
        $pattern = "({$codePattern})%";

        $sql = "SELECT id, phone FROM customer WHERE phone LIKE :pattern ORDER BY id ASC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':pattern', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $this->hydrateResults($stmt->fetchAll());
    }

    /**
     * Count total phone numbers
     *
     * @return int
     */
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) as total FROM customer";
        $stmt = $this->connection->query($sql);
        
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Count phone numbers by country code
     *
     * @param string $countryCode Country code pattern
     * @return int
     */
    public function countByCountryCode(string $countryCode): int
    {
        $codePattern = ltrim($countryCode, '+');
        $pattern = "({$codePattern})%";

        $sql = "SELECT COUNT(*) as total FROM customer WHERE phone LIKE :pattern";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':pattern', $pattern, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $stmt->fetch()['total'];
    }

    /**
     * Hydrate database results into PhoneNumber objects
     *
     * @param array $results
     * @return PhoneNumber[]
     */
    private function hydrateResults(array $results): array
    {
        return array_map(
            fn(array $row) => PhoneNumber::fromArray($row),
            $results
        );
    }
}