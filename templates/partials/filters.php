<?php
/**
 * Filters Partial
 * 
 * Renders the country and state filter dropdowns with enhanced functionality.
 * Supports server-side filtering with automatic form submission.
 * 
 * Available Variables:
 * @var array $countries Available countries for filtering [name => code]
 * @var array $filters Current active filters ['country' => string|null, 'state' => string|null]
 * 
 * Features:
 * - Country dropdown with all supported countries
 * - State dropdown (Valid/Invalid/All)
 * - Auto-submit on selection change (JavaScript)
 * - Fallback button for non-JS browsers
 * - Accessible with proper ARIA labels
 * - Visual feedback for selected filters
 */

// Define state options with labels and values
$stateOptions = [
    'all' => [
        'label' => 'All phone numbers',
        'icon' => '📱',
        'description' => 'Show all phone numbers regardless of validation status'
    ],
    'valid' => [
        'label' => 'Valid phone numbers',
        'icon' => '✅',
        'description' => 'Show only phone numbers that pass validation'
    ],
    'invalid' => [
        'label' => 'Invalid phone numbers',
        'icon' => '❌',
        'description' => 'Show only phone numbers that fail validation'
    ],
];

// Get current filter values with defaults
$currentCountry = $filters['country'] ?? '';
$currentState = $filters['state'] ?? '';

// Check if any filter is active
$hasCountryFilter = !empty($currentCountry) && $currentCountry !== 'all';
$hasStateFilter = !empty($currentState) && $currentState !== 'all';
$hasAnyFilter = $hasCountryFilter || $hasStateFilter;

// Country icons mapping (flag emojis)
$countryIcons = [
    'Cameroon' => '🇨🇲',
    'Ethiopia' => '🇪🇹',
    'Morocco' => '🇲🇦',
    'Mozambique' => '🇲🇿',
    'Uganda' => '🇺🇬',
];
?>

<div class="filters" role="search" aria-label="Filter phone numbers">
    <form method="GET" 
          action="" 
          class="filter-form" 
          id="phone-filter-form"
          aria-describedby="filter-description">
        
        <!-- Hidden description for screen readers -->
        <p id="filter-description" class="sr-only">
            Use these filters to narrow down the phone numbers list by country and validation state.
            Changes are applied automatically.
        </p>
        
        <!-- Country Filter -->
        <div class="filter-group">
            <label for="country-filter" class="filter-label">
                <span class="filter-label-icon">🌍</span>
                <span class="filter-label-text">Country</span>
            </label>
            <div class="select-wrapper <?= $hasCountryFilter ? 'has-value' : '' ?>">
                <select name="country" 
                        id="country-filter" 
                        class="filter-select"
                        aria-label="Filter by country"
                        data-filter-type="country">
                    <option value="all" <?= !$hasCountryFilter ? 'selected' : '' ?>>
                        All countries
                    </option>
                    <optgroup label="African Countries">
                        <?php foreach ($countries as $name => $code): ?>
                            <?php 
                            $icon = $countryIcons[$name] ?? '🏳️';
                            $isSelected = $currentCountry === $name;
                            ?>
                            <option value="<?= htmlspecialchars($name) ?>" 
                                    <?= $isSelected ? 'selected' : '' ?>
                                    data-icon="<?= $icon ?>"
                                    data-code="<?= htmlspecialchars($code) ?>">
                                <?= $icon ?> <?= htmlspecialchars($name) ?> (<?= htmlspecialchars($code) ?>)
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                </select>
                <span class="select-arrow" aria-hidden="true">▼</span>
            </div>
        </div>

        <!-- State Filter (Valid/Invalid) -->
        <div class="filter-group">
            <label for="state-filter" class="filter-label">
                <span class="filter-label-icon">🔍</span>
                <span class="filter-label-text">Status</span>
            </label>
            <div class="select-wrapper <?= $hasStateFilter ? 'has-value' : '' ?>">
                <select name="state" 
                        id="state-filter" 
                        class="filter-select"
                        aria-label="Filter by validation status"
                        data-filter-type="state">
                    <?php foreach ($stateOptions as $value => $option): ?>
                        <?php $isSelected = ($currentState === $value) || ($value === 'all' && !$hasStateFilter); ?>
                        <option value="<?= $value ?>" 
                                <?= $isSelected ? 'selected' : '' ?>
                                title="<?= htmlspecialchars($option['description']) ?>">
                            <?= $option['icon'] ?> <?= htmlspecialchars($option['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="select-arrow" aria-hidden="true">▼</span>
            </div>
        </div>

        <!-- Filter Actions -->
        <div class="filter-actions">
            <!-- Submit button (visible when JS is disabled) -->
            <noscript>
                <button type="submit" class="filter-button filter-button-primary">
                    <span class="button-icon">🔍</span>
                    <span class="button-text">Apply Filters</span>
                </button>
            </noscript>
            
            <!-- Reset button (visible when filters are active) -->
            <?php if ($hasAnyFilter): ?>
                <a href="<?= htmlspecialchars(strtok($_SERVER['REQUEST_URI'], '?')) ?>" 
                   class="filter-button filter-button-reset"
                   title="Clear all filters and show all records">
                    <span class="button-icon">↺</span>
                    <span class="button-text">Reset</span>
                </a>
            <?php endif; ?>
        </div>

        
    </form>
    
    <!-- Filter Quick Actions (visible when filters applied) -->
    <?php if ($hasAnyFilter): ?>
        <div class="filter-summary" role="status" aria-live="polite">
            <span class="filter-summary-text">
                Filters applied:
                <?php if ($hasCountryFilter): ?>
                    <strong><?= htmlspecialchars($currentCountry) ?></strong>
                <?php endif; ?>
                <?php if ($hasCountryFilter && $hasStateFilter): ?>
                    &bull;
                <?php endif; ?>
                <?php if ($hasStateFilter): ?>
                    <strong><?= ucfirst(htmlspecialchars($currentState)) ?></strong>
                <?php endif; ?>
            </span>
        </div>
    <?php endif; ?>
</div>

<script>
/**
 * Filter Form Enhancement Script
 * Handles auto-submission and visual feedback
 */
(function() {
    'use strict';
    
    const form = document.getElementById('phone-filter-form');
    if (!form) return;
    
    const selects = form.querySelectorAll('.filter-select');
    const tableContainer = document.getElementById('phone-table-container');
    
    /**
     * Handle select change - auto submit form
     */
    selects.forEach(function(select) {
        select.addEventListener('change', function() {
            // Add loading state
            if (tableContainer) {
                tableContainer.classList.add('loading');
            }
            
            // Visual feedback on the select
            this.closest('.select-wrapper').classList.add('submitting');
            
            // Submit form
            form.submit();
        });
        
        // Add visual feedback on focus
        select.addEventListener('focus', function() {
            this.closest('.filter-group').classList.add('focused');
        });
        
        select.addEventListener('blur', function() {
            this.closest('.filter-group').classList.remove('focused');
        });
    });
    
    /**
     * Info toggle functionality
     */
    const infoToggle = form.querySelector('.info-toggle');
    const infoText = document.getElementById('filter-help-text');
    
    if (infoToggle && infoText) {
        infoToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            infoText.classList.toggle('visible', !isExpanded);
        });
    }
    
    /**
     * Keyboard shortcuts
     * Alt+C = Focus country filter
     * Alt+S = Focus state filter
     * Alt+R = Reset filters
     */
    document.addEventListener('keydown', function(e) {
        if (!e.altKey) return;
        
        switch(e.key.toLowerCase()) {
            case 'c':
                e.preventDefault();
                document.getElementById('country-filter')?.focus();
                break;
            case 's':
                e.preventDefault();
                document.getElementById('state-filter')?.focus();
                break;
            case 'r':
                e.preventDefault();
                const resetBtn = form.querySelector('.filter-button-reset');
                if (resetBtn) {
                    resetBtn.click();
                }
                break;
        }
    });
})();
</script>

<style>
/* Filter Styles */
.filters {
    margin-bottom: 25px;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: flex-end;
}

/* Filter Group */
.filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 200px;
    transition: transform 0.2s;
}

.filter-group.focused {
    transform: translateY(-2px);
}

/* Filter Label */
.filter-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-color);
}

.filter-label-icon {
    font-size: 14px;
}

.filter-label-text {
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Select Wrapper */
.select-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.select-wrapper.has-value .filter-select {
    border-color: var(--primary-color);
    background-color: #f0f7ff;
}

.select-wrapper.submitting .filter-select {
    opacity: 0.7;
}

.select-wrapper.submitting::after {
    content: '';
    position: absolute;
    right: 35px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    border: 2px solid var(--border-color);
    border-top-color: var(--primary-color);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

/* Filter Select */
.filter-select {
    appearance: none;
    -webkit-appearance: none;
    width: 100%;
    padding: 12px 40px 12px 14px;
    font-size: 14px;
    font-family: inherit;
    border: 2px solid var(--border-color);
    border-radius: var(--radius);
    background-color: var(--white);
    cursor: pointer;
    transition: all 0.2s ease;
    color: var(--text-color);
}

.filter-select:hover {
    border-color: var(--primary-color);
}

.filter-select:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.filter-select option {
    padding: 10px;
}

.filter-select optgroup {
    font-weight: 600;
    color: var(--text-light);
}

/* Select Arrow */
.select-arrow {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 10px;
    color: var(--text-light);
    pointer-events: none;
    transition: transform 0.2s;
}

.filter-select:focus + .select-arrow {
    transform: translateY(-50%) rotate(180deg);
}

/* Filter Actions */
.filter-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.filter-button {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 500;
    border: 2px solid transparent;
    border-radius: var(--radius);
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
}

.filter-button-primary {
    background-color: var(--primary-color);
    color: var(--white);
    border-color: var(--primary-color);
}

.filter-button-primary:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
}

.filter-button-reset {
    background-color: var(--white);
    color: var(--text-color);
    border-color: var(--border-color);
}

.filter-button-reset:hover {
    border-color: var(--danger-color);
    color: var(--danger-color);
}

.button-icon {
    font-size: 14px;
}

/* Filter Info */
.filter-info {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}

.info-toggle {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    transition: background-color 0.2s;
}

.info-toggle:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

.info-icon {
    font-size: 18px;
}

.info-text {
    font-size: 13px;
    color: var(--text-light);
    max-width: 250px;
    opacity: 0.8;
}

.info-text.visible {
    opacity: 1;
}

/* Filter Summary */
.filter-summary {
    margin-top: 12px;
    padding: 10px 14px;
    background-color: #f8f9fa;
    border-radius: var(--radius);
    font-size: 13px;
    color: var(--text-light);
}

.filter-summary strong {
    color: var(--primary-color);
}

/* Animation */
@keyframes spin {
    to { transform: translateY(-50%) rotate(360deg); }
}

/* Responsive */
@media screen and (max-width: 768px) {
    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-group {
        min-width: 100%;
    }
    
    .filter-actions {
        justify-content: stretch;
    }
    
    .filter-button {
        flex: 1;
        justify-content: center;
    }
    
    .filter-info {
        margin-left: 0;
        margin-top: 10px;
        justify-content: center;
    }
    
    .info-text {
        text-align: center;
        max-width: none;
    }
}
</style>