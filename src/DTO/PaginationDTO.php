<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * Pagination Data Transfer Object
 * 
 * Contains all pagination metadata needed for rendering
 * pagination controls in the view.
 */
class PaginationDTO
{
    /**
     * @param int $currentPage Current page number (1-indexed)
     * @param int $totalPages Total number of pages
     * @param int $totalItems Total number of items
     * @param int $itemsPerPage Items displayed per page
     * @param int $offset Database offset for current page
     * @param bool $hasPrevious Whether there's a previous page
     * @param bool $hasNext Whether there's a next page
     */
    public function __construct(
        public readonly int $currentPage,
        public readonly int $totalPages,
        public readonly int $totalItems,
        public readonly int $itemsPerPage,
        public readonly int $offset,
        public readonly bool $hasPrevious,
        public readonly bool $hasNext
    ) {
    }

    /**
     * Get the previous page number
     *
     * @return int|null
     */
    public function getPreviousPage(): ?int
    {
        return $this->hasPrevious ? $this->currentPage - 1 : null;
    }

    /**
     * Get the next page number
     *
     * @return int|null
     */
    public function getNextPage(): ?int
    {
        return $this->hasNext ? $this->currentPage + 1 : null;
    }

    /**
     * Get range of page numbers to display
     *
     * @param int $range Number of pages to show around current page
     * @return array
     */
    public function getPageRange(int $range = 2): array
    {
        $start = max(1, $this->currentPage - $range);
        $end = min($this->totalPages, $this->currentPage + $range);

        return range($start, $end);
    }

    /**
     * Convert to array for template rendering
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'current_page' => $this->currentPage,
            'total_pages' => $this->totalPages,
            'total_items' => $this->totalItems,
            'items_per_page' => $this->itemsPerPage,
            'offset' => $this->offset,
            'has_previous' => $this->hasPrevious,
            'has_next' => $this->hasNext,
            'previous_page' => $this->getPreviousPage(),
            'next_page' => $this->getNextPage(),
        ];
    }
}