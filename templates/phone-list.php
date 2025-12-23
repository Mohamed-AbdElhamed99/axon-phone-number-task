<?php
/**
 * Phone Numbers List View
 * 
 * Main view for displaying, filtering, and paginating phone numbers.
 * This template orchestrates the rendering of filters, data table, and pagination.
 * 
 * Available Variables:
 * @var \App\DTO\PhoneNumberDTO[] $phoneNumbers Array of categorized phone number DTOs
 * @var \App\DTO\PaginationDTO $pagination Pagination metadata object
 * @var array $countries Available countries for filter [name => code]
 * @var array $filters Current active filters ['country' => string|null, 'state' => string|null]
 * @var \App\Controllers\PhoneNumberController $controller Controller instance for URL building
 */

use App\DTO\PhoneNumberDTO;

// Calculate statistics for the current view
$totalDisplayed = count($phoneNumbers);
$validCount = count(array_filter($phoneNumbers, fn($p) => $p->isValid()));
$invalidCount = $totalDisplayed - $validCount;

// Determine if any filters are active
$hasActiveFilters = !empty($filters['country']) || !empty($filters['state']);

// Build clear filters URL
$clearFiltersUrl = strtok($_SERVER['REQUEST_URI'], '?');
?>

<div class="phone-list-page">
    
    <!-- Page Header with Statistics -->
    <section class="page-header">
        <div class="page-header-content">
            <div class="page-title-section">
                <h2 class="page-title">Phone Directory</h2>
                <p class="page-subtitle">
                    Browse and filter phone numbers by country and validation status
                </p>
            </div>
            
            <!-- Quick Stats -->
            <div class="quick-stats">
                <div class="stat-item">
                    <span class="stat-value"><?= number_format($pagination->totalItems) ?></span>
                    <span class="stat-label">Total Records</span>
                </div>
                <div class="stat-item stat-valid">
                    <span class="stat-value"><?= $validCount ?></span>
                    <span class="stat-label">Valid (this page)</span>
                </div>
                <div class="stat-item stat-invalid">
                    <span class="stat-value"><?= $invalidCount ?></span>
                    <span class="stat-label">Invalid (this page)</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Filters Section -->
    <section class="filters-section" aria-labelledby="filters-heading">
        <h3 id="filters-heading" class="sr-only">Filter Options</h3>
        
        <?php include __DIR__ . '/partials/filters.php'; ?>
        
        <!-- Active Filters Display -->
        <?php if ($hasActiveFilters): ?>
            <div class="active-filters">
                <span class="active-filters-label">Active filters:</span>
                <div class="filter-tags">
                    <?php if (!empty($filters['country'])): ?>
                        <span class="filter-tag">
                            <span class="filter-tag-label">Country:</span>
                            <span class="filter-tag-value"><?= htmlspecialchars($filters['country']) ?></span>
                            <a href="<?= htmlspecialchars($controller->buildFilterUrl('country', 'all')) ?>" 
                               class="filter-tag-remove" 
                               aria-label="Remove country filter"
                               title="Remove this filter">×</a>
                        </span>
                    <?php endif; ?>
                    
                    <?php if (!empty($filters['state'])): ?>
                        <span class="filter-tag">
                            <span class="filter-tag-label">State:</span>
                            <span class="filter-tag-value"><?= htmlspecialchars(ucfirst($filters['state'])) ?></span>
                            <a href="<?= htmlspecialchars($controller->buildFilterUrl('state', 'all')) ?>" 
                               class="filter-tag-remove" 
                               aria-label="Remove state filter"
                               title="Remove this filter">×</a>
                        </span>
                    <?php endif; ?>
                    
                    <a href="<?= htmlspecialchars($clearFiltersUrl) ?>" class="clear-all-filters">
                        Clear all filters
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </section>
    
    <!-- Results Section -->
    <section class="results-section" aria-labelledby="results-heading">
        <h3 id="results-heading" class="sr-only">Phone Numbers Results</h3>
        
        <!-- Results Header -->
        <div class="results-header">
            <div class="results-count">
                <?php if ($totalDisplayed > 0): ?>
                    Showing 
                    <strong><?= $pagination->offset + 1 ?></strong>
                    to 
                    <strong><?= min($pagination->offset + $pagination->itemsPerPage, $pagination->totalItems) ?></strong>
                    of 
                    <strong><?= number_format($pagination->totalItems) ?></strong>
                    phone numbers
                <?php else: ?>
                    No results found
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="table-wrapper" id="phone-table-container">
            <?php include __DIR__ . '/partials/table.php'; ?>
        </div>
        
        <!-- Empty State (shown when no results) -->
        <?php if (empty($phoneNumbers)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📱</div>
                <h4 class="empty-state-title">No phone numbers found</h4>
                <p class="empty-state-message">
                    <?php if ($hasActiveFilters): ?>
                        No phone numbers match your current filters. 
                        <a href="<?= htmlspecialchars($clearFiltersUrl) ?>">Clear all filters</a> 
                        to see all records.
                    <?php else: ?>
                        There are no phone numbers in the database yet.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </section>
    
    <!-- Pagination Section -->
    <section class="pagination-section" aria-labelledby="pagination-heading">
        <h3 id="pagination-heading" class="sr-only">Pagination</h3>
        
        <?php include __DIR__ . '/partials/pagination.php'; ?>
        
    </section>
    
</div>


<script>
/**
 * Phone List Page JavaScript
 * Handles interactions specific to this view
 */
(function() {
    'use strict';
    
    // Table row keyboard navigation
    const table = document.querySelector('.phone-table');
    if (table) {
        const rows = table.querySelectorAll('tbody tr');
        let currentRowIndex = -1;
        
        table.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                
                if (e.key === 'ArrowDown') {
                    currentRowIndex = Math.min(currentRowIndex + 1, rows.length - 1);
                } else {
                    currentRowIndex = Math.max(currentRowIndex - 1, 0);
                }
                
                rows.forEach((row, index) => {
                    row.classList.toggle('keyboard-focused', index === currentRowIndex);
                });
                
                if (rows[currentRowIndex]) {
                    rows[currentRowIndex].scrollIntoView({ block: 'nearest' });
                }
            }
        });
    }
    
    // Filter form loading state
    const filterForm = document.querySelector('.filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function() {
            const tableContainer = document.getElementById('phone-table-container');
            if (tableContainer) {
                tableContainer.classList.add('loading');
            }
        });
    }
    
    // View toggle (placeholder for future feature)
    const viewOptions = document.querySelectorAll('.view-option');
    viewOptions.forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (this.disabled) return;
            
            viewOptions.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Future: Toggle between table and card views
            console.log('View changed to:', this.dataset.view);
        });
    });
})();

/**
 * Update items per page (placeholder for future feature)
 */
function updateItemsPerPage(value) {
    console.log('Items per page:', value);
    // Future: Reload page with new limit parameter
}
</script>

<style>
/* Phone List Page Specific Styles */

.phone-list-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Page Header */
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: var(--radius);
    padding: 25px;
    color: white;
    margin-bottom: 10px;
}

.page-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0 0 5px 0;
}

.page-subtitle {
    margin: 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

/* Quick Stats */
.quick-stats {
    display: flex;
    gap: 20px;
}

.stat-item {
    background: rgba(255, 255, 255, 0.15);
    border-radius: var(--radius);
    padding: 12px 20px;
    text-align: center;
    min-width: 100px;
}

.stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
}

.stat-label {
    font-size: 0.75rem;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-valid {
    background: rgba(39, 174, 96, 0.3);
}

.stat-invalid {
    background: rgba(231, 76, 60, 0.3);
}

/* Active Filters */
.active-filters {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid var(--border-color);
    flex-wrap: wrap;
}

.active-filters-label {
    font-size: 14px;
    color: var(--text-light);
}

.filter-tags {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #e8f4fd;
    border: 1px solid #bee5eb;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 13px;
}

.filter-tag-label {
    color: var(--text-light);
}

.filter-tag-value {
    font-weight: 500;
    color: var(--text-color);
}

.filter-tag-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    font-size: 14px;
    line-height: 1;
    margin-left: 2px;
}

.filter-tag-remove:hover {
    background: var(--primary-dark);
}

.clear-all-filters {
    font-size: 13px;
    color: var(--danger-color);
    text-decoration: none;
    margin-left: 10px;
}

.clear-all-filters:hover {
    text-decoration: underline;
}

/* Results Header */
.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 10px;
}

.results-count {
    font-size: 14px;
    color: var(--text-light);
}

.results-count strong {
    color: var(--text-color);
}

/* View Options */
.view-options {
    display: flex;
    gap: 5px;
}

.view-option {
    width: 36px;
    height: 36px;
    border: 1px solid var(--border-color);
    background: var(--white);
    border-radius: var(--radius);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.view-option:hover:not(:disabled) {
    border-color: var(--primary-color);
}

.view-option.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.view-option:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.view-icon {
    font-size: 16px;
}

/* Table Wrapper */
.table-wrapper {
    transition: opacity 0.3s;
}

.table-wrapper.loading {
    opacity: 0.5;
    pointer-events: none;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.empty-state-title {
    font-size: 1.25rem;
    color: var(--text-color);
    margin: 0 0 10px 0;
}

.empty-state-message {
    color: var(--text-light);
    margin: 0;
}

.empty-state-message a {
    color: var(--primary-color);
}

/* Pagination Options */
.pagination-options {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
    justify-content: center;
}

.pagination-options-label {
    font-size: 14px;
    color: var(--text-light);
}

.pagination-select {
    padding: 6px 12px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    font-size: 14px;
}

.pagination-select:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Export Section */
.export-section {
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
}

.export-options {
    display: flex;
    align-items: center;
    gap: 10px;
}

.export-label {
    font-size: 14px;
    color: var(--text-light);
}

.export-btn {
    padding: 8px 16px;
    border: 1px solid var(--border-color);
    background: var(--white);
    border-radius: var(--radius);
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
}

.export-btn:hover:not(:disabled) {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.export-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Keyboard Focus */
.phone-table tbody tr.keyboard-focused {
    outline: 2px solid var(--primary-color);
    outline-offset: -2px;
}

/* Responsive */
@media screen and (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .quick-stats {
        width: 100%;
        justify-content: center;
    }
    
    .stat-item {
        flex: 1;
        min-width: 80px;
        padding: 10px;
    }
    
    .stat-value {
        font-size: 1.2rem;
    }
    
    .active-filters {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .results-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .export-options {
        flex-wrap: wrap;
    }
}
</style>