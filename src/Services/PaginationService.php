<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\PaginationDTO;

/**
 * Pagination Service
 * 
 * Handles pagination calculations and generates pagination metadata.
 */
class PaginationService
{
    private const DEFAULT_ITEMS_PER_PAGE = 10;
    private const MIN_PAGE = 1;

    /**
     * @param int $itemsPerPage Number of items to display per page
     */
    public function __construct(
        private readonly int $itemsPerPage = self::DEFAULT_ITEMS_PER_PAGE
    ) {
    }

    /**
     * Calculate pagination metadata
     *
     * @param int $totalItems Total number of items
     * @param int $currentPage Current page number (1-indexed)
     * @return PaginationDTO
     */
    public function calculate(int $totalItems, int $currentPage = 1): PaginationDTO
    {
        // Ensure valid values
        $totalItems = max(0, $totalItems);
        $totalPages = $this->calculateTotalPages($totalItems);
        $currentPage = $this->normalizePage($currentPage, $totalPages);

        $offset = $this->calculateOffset($currentPage);
        $hasPrevious = $currentPage > self::MIN_PAGE;
        $hasNext = $currentPage < $totalPages;

        return new PaginationDTO(
            currentPage: $currentPage,
            totalPages: $totalPages,
            totalItems: $totalItems,
            itemsPerPage: $this->itemsPerPage,
            offset: $offset,
            hasPrevious: $hasPrevious,
            hasNext: $hasNext
        );
    }

    /**
     * Calculate total number of pages
     *
     * @param int $totalItems
     * @return int
     */
    private function calculateTotalPages(int $totalItems): int
    {
        if ($totalItems <= 0) {
            return 1;
        }

        return (int) ceil($totalItems / $this->itemsPerPage);
    }

    /**
     * Normalize page number to valid range
     *
     * @param int $page
     * @param int $totalPages
     * @return int
     */
    private function normalizePage(int $page, int $totalPages): int
    {
        if ($page < self::MIN_PAGE) {
            return self::MIN_PAGE;
        }

        if ($page > $totalPages) {
            return $totalPages;
        }

        return $page;
    }

    /**
     * Calculate database offset for current page
     *
     * @param int $currentPage
     * @return int
     */
    private function calculateOffset(int $currentPage): int
    {
        return ($currentPage - 1) * $this->itemsPerPage;
    }
}