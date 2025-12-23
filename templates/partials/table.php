<?php
/**
 * Phone Numbers Table Partial
 * 
 * Renders an accessible, responsive data table with phone numbers.
 * Supports sorting indicators, row selection, and mobile-friendly layout.
 * 
 * Available Variables:
 * @var \App\DTO\PhoneNumberDTO[] $phoneNumbers Array of phone number DTOs to display
 * 
 * Features:
 * - Semantic HTML table structure
 * - Sortable column headers (visual indicators)
 * - Responsive design with mobile card view
 * - Row hover and selection states
 * - Accessibility with ARIA labels
 * - Data attributes for JavaScript enhancement
 * - Status badges with colors
 */

use App\DTO\PhoneNumberDTO;

// Table configuration
$tableId = 'phone-numbers-table';
$columns = [
    'country' => [
        'label' => 'Country',
        'sortable' => true,
        'class' => 'col-country',
        'width' => '20%',
    ],
    'state' => [
        'label' => 'State',
        'sortable' => true,
        'class' => 'col-state',
        'width' => '15%',
    ],
    'country_code' => [
        'label' => 'Country code',
        'sortable' => true,
        'class' => 'col-code',
        'width' => '15%',
    ],
    'number' => [
        'label' => 'Phone num.',
        'sortable' => false,
        'class' => 'col-number',
        'width' => '50%',
    ],
];

// Count statistics
$totalCount = count($phoneNumbers);
$validCount = 0;
$invalidCount = 0;

foreach ($phoneNumbers as $phone) {
    if ($phone->isValid()) {
        $validCount++;
    } else {
        $invalidCount++;
    }
}

// Country flag mapping
$countryFlags = [
    'Cameroon' => '🇨🇲',
    'Ethiopia' => '🇪🇹',
    'Morocco' => '🇲🇦',
    'Mozambique' => '🇲🇿',
    'Uganda' => '🇺🇬',
    'Unknown' => '🏳️',
];
?>

<div class="table-container" id="phone-table-container">
    <?php if (empty($phoneNumbers)): ?>
        <!-- Empty State -->
        <div class="table-empty-state" role="status">
            <div class="empty-icon" aria-hidden="true">📭</div>
            <h4 class="empty-title">No phone numbers found</h4>
            <p class="empty-message">
                Try adjusting your filters or search criteria to find phone numbers.
            </p>
        </div>
    <?php else: ?>
        <!-- Table Stats Bar -->
        <div class="table-stats" role="status" aria-live="polite">
            <span class="stat-item">
                <span class="stat-icon" aria-hidden="true">📊</span>
                <span class="stat-text">
                    Showing <strong><?= $totalCount ?></strong> records
                </span>
            </span>
            <span class="stat-separator" aria-hidden="true">|</span>
            <span class="stat-item stat-valid">
                <span class="stat-dot valid" aria-hidden="true"></span>
                <span class="stat-text">
                    <strong><?= $validCount ?></strong> valid
                </span>
            </span>
            <span class="stat-separator" aria-hidden="true">|</span>
            <span class="stat-item stat-invalid">
                <span class="stat-dot invalid" aria-hidden="true"></span>
                <span class="stat-text">
                    <strong><?= $invalidCount ?></strong> invalid
                </span>
            </span>
        </div>
        
        <!-- Data Table -->
        <div class="table-scroll-wrapper">
            <table class="phone-table" 
                   id="<?= $tableId ?>" 
                   role="grid"
                   aria-label="Phone numbers directory"
                   aria-describedby="table-description"
                   aria-rowcount="<?= $totalCount ?>">
                
                <!-- Hidden description for screen readers -->
                <caption id="table-description" class="sr-only">
                    Table of phone numbers showing country, validation state, country code, and phone number.
                    Use arrow keys to navigate between cells.
                </caption>
                
                <!-- Table Header -->
                <thead>
                    <tr role="row">
                        <?php foreach ($columns as $key => $column): ?>
                            <th scope="col" 
                                class="<?= $column['class'] ?> <?= $column['sortable'] ? 'sortable' : '' ?>"
                                style="width: <?= $column['width'] ?>"
                                role="columnheader"
                                <?php if ($column['sortable']): ?>
                                    aria-sort="none"
                                    tabindex="0"
                                    data-column="<?= $key ?>"
                                <?php endif; ?>>
                                <span class="th-content">
                                    <span class="th-label"><?= htmlspecialchars($column['label']) ?></span>
                                    <?php if ($column['sortable']): ?>
                                        <span class="sort-indicator" aria-hidden="true">
                                            <span class="sort-asc">▲</span>
                                            <span class="sort-desc">▼</span>
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                
                <!-- Table Body -->
                <tbody>
                    <?php foreach ($phoneNumbers as $index => $phone): ?>
                        <?php 
                        /** @var PhoneNumberDTO $phone */
                        $isValid = $phone->isValid();
                        $stateClass = $isValid ? 'state-valid' : 'state-invalid';
                        $stateLabel = $isValid ? 'Valid' : 'Invalid';
                        $flag = $countryFlags[$phone->country] ?? $countryFlags['Unknown'];
                        $rowNumber = $index + 1;
                        ?>
                        <tr role="row" 
                            aria-rowindex="<?= $rowNumber ?>"
                            data-id="<?= $phone->id ?>"
                            data-country="<?= htmlspecialchars($phone->country) ?>"
                            data-state="<?= $phone->state ?>"
                            data-valid="<?= $isValid ? 'true' : 'false' ?>"
                            class="<?= $index % 2 === 0 ? 'row-even' : 'row-odd' ?>">
                            
                            <!-- Country Column -->
                            <td data-label="<?= $columns['country']['label'] ?>" 
                                class="<?= $columns['country']['class'] ?>"
                                role="gridcell">
                                <span class="country-cell">
                                    <span class="country-flag" aria-hidden="true"><?= $flag ?></span>
                                    <span class="country-name"><?= htmlspecialchars($phone->country) ?></span>
                                </span>
                            </td>
                            
                            <!-- State Column -->
                            <td data-label="<?= $columns['state']['label'] ?>" 
                                class="<?= $columns['state']['class'] ?>"
                                role="gridcell">
                                <span class="state-badge <?= $stateClass ?>" 
                                      role="status"
                                      aria-label="<?= $stateLabel ?> phone number">
                                    <span class="state-icon" aria-hidden="true">
                                        <?= $isValid ? '✓' : '✗' ?>
                                    </span>
                                    <span class="state-text"><?= $phone->state ?></span>
                                </span>
                            </td>
                            
                            <!-- Country Code Column -->
                            <td data-label="<?= $columns['country_code']['label'] ?>" 
                                class="<?= $columns['country_code']['class'] ?>"
                                role="gridcell">
                                <span class="code-badge">
                                    <?= htmlspecialchars($phone->countryCode) ?>
                                </span>
                            </td>
                            
                            <!-- Phone Number Column -->
                            <td data-label="<?= $columns['number']['label'] ?>" 
                                class="<?= $columns['number']['class'] ?>"
                                role="gridcell">
                                <span class="phone-number" title="<?= htmlspecialchars($phone->fullNumber) ?>">
                                    <span class="number-value"><?= htmlspecialchars($phone->number) ?></span>
                                    <button type="button" 
                                            class="copy-btn" 
                                            data-copy="<?= htmlspecialchars($phone->fullNumber) ?>"
                                            title="Copy full number"
                                            aria-label="Copy phone number to clipboard">
                                        📋
                                    </button>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                
                <!-- Table Footer (optional summary) -->
                <tfoot>
                    <tr>
                        <td colspan="4" class="table-footer-cell">
                            <span class="footer-text">
                                End of results • <?= $totalCount ?> phone number<?= $totalCount !== 1 ? 's' : '' ?> displayed
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Copy Notification -->
        <div class="copy-notification" id="copy-notification" role="alert" aria-live="polite" hidden>
            <span class="notification-icon">✓</span>
            <span class="notification-text">Copied to clipboard!</span>
        </div>
    <?php endif; ?>
</div>

<script>
/**
 * Table Enhancement Script
 * Handles copy functionality, row selection, and keyboard navigation
 */
(function() {
    'use strict';
    
    const table = document.getElementById('phone-numbers-table');
    const notification = document.getElementById('copy-notification');
    
    if (!table) return;
    
    /**
     * Copy to clipboard functionality
     */
    table.addEventListener('click', function(e) {
        const copyBtn = e.target.closest('.copy-btn');
        if (!copyBtn) return;
        
        e.preventDefault();
        const textToCopy = copyBtn.dataset.copy;
        
        navigator.clipboard.writeText(textToCopy).then(function() {
            showNotification();
        }).catch(function(err) {
            console.error('Failed to copy:', err);
            // Fallback for older browsers
            fallbackCopy(textToCopy);
        });
    });
    
    /**
     * Show copy notification
     */
    function showNotification() {
        if (!notification) return;
        
        notification.hidden = false;
        notification.classList.add('visible');
        
        setTimeout(function() {
            notification.classList.remove('visible');
            setTimeout(function() {
                notification.hidden = true;
            }, 300);
        }, 2000);
    }
    
    /**
     * Fallback copy for browsers without clipboard API
     */
    function fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        
        try {
            document.execCommand('copy');
            showNotification();
        } catch (err) {
            console.error('Fallback copy failed:', err);
        }
        
        document.body.removeChild(textarea);
    }
    
    /**
     * Row selection on click
     */
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(function(row) {
        row.addEventListener('click', function(e) {
            // Don't select if clicking copy button
            if (e.target.closest('.copy-btn')) return;
            
            // Toggle selection
            const wasSelected = this.classList.contains('selected');
            
            // Remove selection from other rows (single select mode)
            rows.forEach(r => r.classList.remove('selected'));
            
            // Toggle current row
            if (!wasSelected) {
                this.classList.add('selected');
            }
        });
    });
    
    /**
     * Keyboard navigation for table
     */
    let focusedRowIndex = -1;
    
    table.addEventListener('keydown', function(e) {
        const rowsArray = Array.from(rows);
        
        switch(e.key) {
            case 'ArrowDown':
                e.preventDefault();
                focusedRowIndex = Math.min(focusedRowIndex + 1, rowsArray.length - 1);
                updateRowFocus(rowsArray);
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                focusedRowIndex = Math.max(focusedRowIndex - 1, 0);
                updateRowFocus(rowsArray);
                break;
                
            case 'Enter':
            case ' ':
                e.preventDefault();
                if (focusedRowIndex >= 0 && rowsArray[focusedRowIndex]) {
                    rowsArray[focusedRowIndex].click();
                }
                break;
                
            case 'Home':
                e.preventDefault();
                focusedRowIndex = 0;
                updateRowFocus(rowsArray);
                break;
                
            case 'End':
                e.preventDefault();
                focusedRowIndex = rowsArray.length - 1;
                updateRowFocus(rowsArray);
                break;
        }
    });
    
    function updateRowFocus(rowsArray) {
        rowsArray.forEach((row, index) => {
            row.classList.toggle('keyboard-focused', index === focusedRowIndex);
            if (index === focusedRowIndex) {
                row.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
        });
    }
    
    /**
     * Sortable headers (visual indication only - server-side sorting)
     */
    const sortableHeaders = table.querySelectorAll('th.sortable');
    sortableHeaders.forEach(function(th) {
        th.addEventListener('click', function() {
            // Toggle sort direction
            const currentSort = this.getAttribute('aria-sort');
            
            // Reset all headers
            sortableHeaders.forEach(h => h.setAttribute('aria-sort', 'none'));
            
            // Set new sort
            if (currentSort === 'none' || currentSort === 'descending') {
                this.setAttribute('aria-sort', 'ascending');
            } else {
                this.setAttribute('aria-sort', 'descending');
            }
            
            // Note: Actual sorting would require form submission with sort parameters
            console.log('Sort by:', this.dataset.column, this.getAttribute('aria-sort'));
        });
        
        // Keyboard activation
        th.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
})();
</script>

<style>
/* Table Container */
.table-container {
    background-color: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}

/* Table Stats Bar */
.table-stats {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background-color: #f8f9fa;
    border-bottom: 1px solid var(--border-color);
    font-size: 13px;
}

.stat-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.stat-icon {
    font-size: 14px;
}

.stat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.stat-dot.valid {
    background-color: var(--success-color);
}

.stat-dot.invalid {
    background-color: var(--danger-color);
}

.stat-separator {
    color: var(--border-color);
}

/* Table Scroll Wrapper */
.table-scroll-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Phone Table */
.phone-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

/* Table Header */
.phone-table thead {
    background-color: #f8f9fa;
}

.phone-table th {
    padding: 14px 16px;
    text-align: left;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-color);
    border-bottom: 2px solid var(--border-color);
    white-space: nowrap;
    user-select: none;
}

.phone-table th.sortable {
    cursor: pointer;
    transition: background-color 0.2s;
}

.phone-table th.sortable:hover {
    background-color: #e9ecef;
}

.phone-table th.sortable:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: -2px;
}

.th-content {
    display: flex;
    align-items: center;
    gap: 8px;
}

.sort-indicator {
    display: flex;
    flex-direction: column;
    font-size: 8px;
    line-height: 1;
    opacity: 0.3;
}

th[aria-sort="ascending"] .sort-indicator .sort-asc,
th[aria-sort="descending"] .sort-indicator .sort-desc {
    opacity: 1;
    color: var(--primary-color);
}

th[aria-sort="ascending"] .sort-indicator,
th[aria-sort="descending"] .sort-indicator {
    opacity: 1;
}

/* Table Body */
.phone-table td {
    padding: 14px 16px;
    font-size: 14px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.phone-table tbody tr {
    transition: background-color 0.15s;
}

.phone-table tbody tr:hover {
    background-color: #f8f9fa;
}

.phone-table tbody tr.selected {
    background-color: #e3f2fd;
}

.phone-table tbody tr.keyboard-focused {
    outline: 2px solid var(--primary-color);
    outline-offset: -2px;
}

.phone-table tbody tr:last-child td {
    border-bottom: none;
}

/* Row alternating colors */
.phone-table tbody tr.row-odd {
    background-color: #fafafa;
}

.phone-table tbody tr.row-odd:hover {
    background-color: #f0f0f0;
}

/* Country Cell */
.country-cell {
    display: flex;
    align-items: center;
    gap: 8px;
}

.country-flag {
    font-size: 18px;
}

.country-name {
    font-weight: 500;
}

/* State Badge */
.state-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.state-badge.state-valid {
    background-color: #d4edda;
    color: #155724;
}

.state-badge.state-invalid {
    background-color: #f8d7da;
    color: #721c24;
}

.state-icon {
    font-size: 10px;
}

/* Code Badge */
.code-badge {
    display: inline-block;
    padding: 4px 10px;
    background-color: #e9ecef;
    border-radius: var(--radius);
    font-family: 'Monaco', 'Consolas', monospace;
    font-size: 13px;
    font-weight: 500;
}

/* Phone Number Cell */
.phone-number {
    display: flex;
    align-items: center;
    gap: 10px;
}

.number-value {
    font-family: 'Monaco', 'Consolas', monospace;
    font-size: 14px;
    letter-spacing: 0.5px;
}

.copy-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: var(--radius);
    opacity: 0;
    transition: opacity 0.2s, background-color 0.2s;
    font-size: 14px;
}

tr:hover .copy-btn {
    opacity: 0.6;
}

.copy-btn:hover {
    opacity: 1 !important;
    background-color: rgba(0, 0, 0, 0.05);
}

/* Table Footer */
.phone-table tfoot {
    background-color: #f8f9fa;
}

.table-footer-cell {
    padding: 12px 16px;
    text-align: center;
    border-top: 1px solid var(--border-color);
}

.footer-text {
    font-size: 12px;
    color: var(--text-light);
}

/* Empty State */
.table-empty-state {
    padding: 60px 20px;
    text-align: center;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
}

.empty-title {
    font-size: 18px;
    color: var(--text-color);
    margin: 0 0 8px 0;
}

.empty-message {
    font-size: 14px;
    color: var(--text-light);
    margin: 0;
}

/* Copy Notification */
.copy-notification {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%) translateY(100px);
    background-color: #333;
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
    z-index: 1000;
}

.copy-notification.visible {
    transform: translateX(-50%) translateY(0);
}

.notification-icon {
    color: var(--success-color);
}

/* Responsive Table */
@media screen and (max-width: 768px) {
    .table-stats {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .phone-table thead {
        display: none;
    }

    .phone-table,
    .phone-table tbody,
    .phone-table tr,
    .phone-table td {
        display: block;
    }

    .phone-table tbody tr {
        margin-bottom: 16px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .phone-table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #eee;
    }

    .phone-table td::before {
        content: attr(data-label);
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: var(--text-light);
    }

    .phone-table td:last-child {
        border-bottom: none;
    }
    
    .phone-table tfoot {
        display: none;
    }
    
    .copy-btn {
        opacity: 1;
    }
}
</style>