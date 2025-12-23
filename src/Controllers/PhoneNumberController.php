<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\DTO\PhoneNumberDTO;
use App\DTO\PaginationDTO;
use App\Repositories\PhoneNumberRepository;
use App\Services\PaginationService;
use App\Services\PhoneValidatorService;

/**
 * Phone Number Controller
 * 
 * Handles HTTP requests and coordinates between services,
 * repositories, and views for phone number operations.
 */
class PhoneNumberController
{
    private PhoneNumberRepository $repository;
    private PhoneValidatorService $validatorService;
    private PaginationService $paginationService;

    /**
     * Items per page for pagination
     */
    private const ITEMS_PER_PAGE = 10;

    public function __construct()
    {
        $connection = Database::getConnection();
        $this->repository = new PhoneNumberRepository($connection);
        $this->validatorService = new PhoneValidatorService();
        $this->paginationService = new PaginationService(self::ITEMS_PER_PAGE);
    }

    /**
     * List phone numbers with filtering and pagination
     * This is the main action for the application
     *
     * @return array View data containing phone numbers and pagination
     */
    public function index(): array
    {
        // Get filter parameters from query string
        $countryFilter = $this->getCountryFilter();
        $stateFilter = $this->getStateFilter();
        $currentPage = $this->getCurrentPage();

        // Get phone numbers based on country filter
        $phoneNumbers = $this->fetchPhoneNumbers($countryFilter, $currentPage);
        
        // Categorize all phone numbers (validate and add metadata)
        $categorizedNumbers = $this->validatorService->categorizeAll($phoneNumbers);
        
        // Apply state filter (valid/invalid) after categorization
        if ($stateFilter !== null) {
            $categorizedNumbers = $this->filterByState($categorizedNumbers, $stateFilter);
        }

        // Calculate pagination
        $totalItems = $this->getTotalCount($countryFilter, $stateFilter);
        $pagination = $this->paginationService->calculate($totalItems, $currentPage);

        // Get available countries for filter dropdown
        $countries = $this->getAvailableCountries();

        return [
            'phoneNumbers' => $categorizedNumbers,
            'pagination' => $pagination,
            'countries' => $countries,
            'filters' => [
                'country' => $countryFilter,
                'state' => $stateFilter,
            ],
        ];
    }

    /**
     * Fetch phone numbers from repository based on filters
     *
     * @param string|null $countryFilter
     * @param int $page
     * @return array
     */
    private function fetchPhoneNumbers(?string $countryFilter, int $page): array
    {
        $pagination = $this->paginationService->calculate(
            $this->getBaseCount($countryFilter),
            $page
        );

        if ($countryFilter !== null) {
            $countryCode = $this->getCountryCodeByName($countryFilter);
            if ($countryCode !== null) {
                return $this->repository->findByCountryCode(
                    $countryCode,
                    $pagination->itemsPerPage,
                    $pagination->offset
                );
            }
        }

        return $this->repository->findAll(
            $pagination->itemsPerPage,
            $pagination->offset
        );
    }

    /**
     * Filter categorized numbers by validation state
     *
     * @param PhoneNumberDTO[] $numbers
     * @param string $state 'valid' or 'invalid'
     * @return PhoneNumberDTO[]
     */
    private function filterByState(array $numbers, string $state): array
    {
        $validState = $state === 'valid' ? PhoneNumberDTO::STATE_VALID : PhoneNumberDTO::STATE_INVALID;

        return array_filter(
            $numbers,
            fn(PhoneNumberDTO $dto) => $dto->state === $validState
        );
    }

    /**
     * Get total count considering filters
     * Note: State filtering happens in PHP after fetching, so count is approximate
     *
     * @param string|null $countryFilter
     * @param string|null $stateFilter
     * @return int
     */
    private function getTotalCount(?string $countryFilter, ?string $stateFilter): int
    {
        // For accurate state-filtered counts, we'd need to validate all records
        // This is a simplified approach - in production, you might cache validation results
        return $this->getBaseCount($countryFilter);
    }

    /**
     * Get base count from database (country filter only)
     *
     * @param string|null $countryFilter
     * @return int
     */
    private function getBaseCount(?string $countryFilter): int
    {
        if ($countryFilter !== null) {
            $countryCode = $this->getCountryCodeByName($countryFilter);
            if ($countryCode !== null) {
                return $this->repository->countByCountryCode($countryCode);
            }
        }

        return $this->repository->countAll();
    }

    /**
     * Get available countries for dropdown filter
     *
     * @return array [country_name => country_code]
     */
    private function getAvailableCountries(): array
    {
        $supportedCountries = $this->validatorService->getSupportedCountries();
        
        // Flip to get [name => code] format for the dropdown
        return array_flip($supportedCountries);
    }

    /**
     * Get country code by country name
     *
     * @param string $countryName
     * @return string|null
     */
    private function getCountryCodeByName(string $countryName): ?string
    {
        $countries = $this->getAvailableCountries();
        return $countries[$countryName] ?? null;
    }

    /**
     * Extract country filter from request
     *
     * @return string|null
     */
    private function getCountryFilter(): ?string
    {
        $country = $_GET['country'] ?? null;
        
        if ($country === null || $country === '' || $country === 'all') {
            return null;
        }

        // Sanitize input
        return htmlspecialchars(strip_tags($country), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Extract state filter from request
     *
     * @return string|null
     */
    private function getStateFilter(): ?string
    {
        $state = $_GET['state'] ?? null;

        if ($state === null || $state === '' || $state === 'all') {
            return null;
        }

        // Only allow valid state values
        $validStates = ['valid', 'invalid'];
        $state = strtolower($state);

        return in_array($state, $validStates, true) ? $state : null;
    }

    /**
     * Extract current page from request
     *
     * @return int
     */
    private function getCurrentPage(): int
    {
        $page = $_GET['page'] ?? 1;
        $page = filter_var($page, FILTER_VALIDATE_INT);

        return $page !== false && $page > 0 ? $page : 1;
    }

    /**
     * Build URL with current filters and new page
     *
     * @param int $page
     * @return string
     */
    public function buildPageUrl(int $page): string
    {
        $params = $_GET;
        $params['page'] = $page;

        return '?' . http_build_query($params);
    }

    /**
     * Build URL with updated filter
     *
     * @param string $filterName
     * @param string $filterValue
     * @return string
     */
    public function buildFilterUrl(string $filterName, string $filterValue): string
    {
        $params = $_GET;
        $params[$filterName] = $filterValue;
        $params['page'] = 1; // Reset to first page on filter change

        return '?' . http_build_query($params);
    }
}