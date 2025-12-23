<?php
/**
 * Pagination Partial
 * 
 * Renders accessible pagination controls with multiple navigation options.
 * Supports keyboard navigation and screen reader announcements.
 * 
 * Available Variables:
 * @var \App\DTO\PaginationDTO $pagination Pagination metadata object
 * @var \App\Controllers\PhoneNumberController $controller Controller for building URLs
 * 
 * Features:
 * - Previous/Next navigation buttons
 * - Page number links with current page indicator
 * - First/Last page quick navigation
 * - Page jump input for direct navigation
 * - Results summary display
 * - Full keyboard accessibility
 * - ARIA live regions for updates
 */

// Only render if there's more than one page
if ($pagination->totalPages <= 1) {
    return;
}

// Configuration
$maxVisiblePages = 5; // Maximum number of page links to show
$showFirstLast = $pagination->totalPages > $maxVisiblePages;
$showPageJump = $pagination->totalPages > 10;

// Calculate visible page range
$pageRange = $pagination->getPageRange(2);

// Calculate result range for display
$rangeStart = $pagination->offset + 1;
$rangeEnd = min($pagination->offset + $pagination->itemsPerPage, $pagination->totalItems);

// Ellipsis indicators
$showStartEllipsis = $pageRange[0] > 2;
$showEndEllipsis = end($pageRange) < $pagination->totalPages - 1;
?>

<nav class="pagination" 
     role="navigation" 
     aria-label="Phone numbers pagination"
     data-current-page="<?= $pagination->currentPage ?>"
     data-total-pages="<?= $pagination->totalPages ?>">
    
    <!-- Pagination Summary (Screen Reader) -->
    <div class="pagination-summary sr-only" role="status" aria-live="polite">
        Page <?= $pagination->currentPage ?> of <?= $pagination->totalPages ?>.
        Showing results <?= $rangeStart ?> to <?= $rangeEnd ?> of <?= $pagination->totalItems ?> total.
    </div>
    
    <!-- Results Info -->
    <div class="pagination-info">
        <span class="pagination-results">
            Showing 
            <strong><?= number_format($rangeStart) ?></strong>
            –
            <strong><?= number_format($rangeEnd) ?></strong>
            of
            <strong><?= number_format($pagination->totalItems) ?></strong>
            results
        </span>
        <span class="pagination-pages-info">
            Page <strong><?= $pagination->currentPage ?></strong> of <strong><?= $pagination->totalPages ?></strong>
        </span>
    </div>
    
    <!-- Main Pagination Controls -->
    <div class="pagination-controls">
        
        <!-- First Page Button -->
        <?php if ($showFirstLast): ?>
            <?php if ($pagination->currentPage > 1): ?>
                <a href="<?= htmlspecialchars($controller->buildPageUrl(1)) ?>" 
                   class="pagination-btn pagination-first"
                   aria-label="Go to first page"
                   title="First page">
                    <span class="btn-icon" aria-hidden="true">«</span>
                    <span class="btn-text sr-only">First</span>
                </a>
            <?php else: ?>
                <span class="pagination-btn pagination-first disabled" 
                      aria-disabled="true"
                      title="Already on first page">
                    <span class="btn-icon" aria-hidden="true">«</span>
                </span>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Previous Page Button -->
        <?php if ($pagination->hasPrevious): ?>
            <a href="<?= htmlspecialchars($controller->buildPageUrl($pagination->getPreviousPage())) ?>" 
               class="pagination-btn pagination-prev"
               aria-label="Go to previous page (page <?= $pagination->getPreviousPage() ?>)"
               title="Previous page"
               rel="prev">
                <span class="btn-icon" aria-hidden="true">‹</span>
                <span class="btn-text">Prev</span>
            </a>
        <?php else: ?>
            <span class="pagination-btn pagination-prev disabled" 
                  aria-disabled="true"
                  title="No previous page">
                <span class="btn-icon" aria-hidden="true">‹</span>
                <span class="btn-text">Prev</span>
            </span>
        <?php endif; ?>

        <!-- Page Numbers -->
        <div class="pagination-pages" role="list">
            
            <!-- First page if not in range -->
            <?php if ($showStartEllipsis): ?>
                <a href="<?= htmlspecialchars($controller->buildPageUrl(1)) ?>" 
                   class="pagination-page"
                   aria-label="Go to page 1"
                   role="listitem">
                    1
                </a>
                <span class="pagination-ellipsis" aria-hidden="true">…</span>
            <?php endif; ?>
            
            <!-- Page number links -->
            <?php foreach ($pageRange as $page): ?>
                <?php if ($page === $pagination->currentPage): ?>
                    <span class="pagination-page current" 
                          aria-current="page"
                          aria-label="Page <?= $page ?>, current page"
                          role="listitem">
                        <?= $page ?>
                    </span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($controller->buildPageUrl($page)) ?>" 
                       class="pagination-page"
                       aria-label="Go to page <?= $page ?>"
                       role="listitem">
                        <?= $page ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
            
            <!-- Last page if not in range -->
            <?php if ($showEndEllipsis): ?>
                <span class="pagination-ellipsis" aria-hidden="true">…</span>
                <a href="<?= htmlspecialchars($controller->buildPageUrl($pagination->totalPages)) ?>" 
                   class="pagination-page"
                   aria-label="Go to page <?= $pagination->totalPages ?>"
                   role="listitem">
                    <?= $pagination->totalPages ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Next Page Button -->
        <?php if ($pagination->hasNext): ?>
            <a href="<?= htmlspecialchars($controller->buildPageUrl($pagination->getNextPage())) ?>" 
               class="pagination-btn pagination-next"
               aria-label="Go to next page (page <?= $pagination->getNextPage() ?>)"
               title="Next page"
               rel="next">
                <span class="btn-text">Next</span>
                <span class="btn-icon" aria-hidden="true">›</span>
            </a>
        <?php else: ?>
            <span class="pagination-btn pagination-next disabled" 
                  aria-disabled="true"
                  title="No next page">
                <span class="btn-text">Next</span>
                <span class="btn-icon" aria-hidden="true">›</span>
            </span>
        <?php endif; ?>
        
        <!-- Last Page Button -->
        <?php if ($showFirstLast): ?>
            <?php if ($pagination->currentPage < $pagination->totalPages): ?>
                <a href="<?= htmlspecialchars($controller->buildPageUrl($pagination->totalPages)) ?>" 
                   class="pagination-btn pagination-last"
                   aria-label="Go to last page (page <?= $pagination->totalPages ?>)"
                   title="Last page">
                    <span class="btn-text sr-only">Last</span>
                    <span class="btn-icon" aria-hidden="true">»</span>
                </a>
            <?php else: ?>
                <span class="pagination-btn pagination-last disabled" 
                      aria-disabled="true"
                      title="Already on last page">
                    <span class="btn-icon" aria-hidden="true">»</span>
                </span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- Page Jump Form -->
    <?php if ($showPageJump): ?>
        <form class="pagination-jump" 
              method="GET" 
              action=""
              aria-label="Jump to specific page">
            
            <!-- Preserve existing query parameters -->
            <?php 
            $queryParams = $_GET;
            unset($queryParams['page']);
            foreach ($queryParams as $key => $value): 
            ?>
                <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
            <?php endforeach; ?>
            
            <label for="page-jump-input" class="pagination-jump-label">
                Go to page:
            </label>
            <input type="number" 
                   id="page-jump-input"
                   name="page" 
                   class="pagination-jump-input"
                   min="1" 
                   max="<?= $pagination->totalPages ?>"
                   value="<?= $pagination->currentPage ?>"
                   aria-label="Page number"
                   aria-describedby="page-jump-hint">
            <span id="page-jump-hint" class="sr-only">
                Enter a number between 1 and <?= $pagination->totalPages ?>
            </span>
            <button type="submit" class="pagination-jump-btn" aria-label="Go to entered page">
                Go
            </button>
        </form>
    <?php endif; ?>
</nav>

<script>
/**
 * Pagination Enhancement Script
 * Handles keyboard navigation and page jump validation
 */
(function() {
    'use strict';
    
    const pagination = document.querySelector('.pagination');
    if (!pagination) return;
    
    const currentPage = parseInt(pagination.dataset.currentPage, 10);
    const totalPages = parseInt(pagination.dataset.totalPages, 10);
    
    /**
     * Keyboard navigation for pagination
     * Left Arrow: Previous page
     * Right Arrow: Next page
     * Home: First page
     * End: Last page
     */
    document.addEventListener('keydown', function(e) {
        // Only handle if not in an input field
        if (e.target.matches('input, textarea, select')) return;
        
        let targetPage = null;
        
        switch(e.key) {
            case 'ArrowLeft':
                if (currentPage > 1) {
                    targetPage = currentPage - 1;
                }
                break;
                
            case 'ArrowRight':
                if (currentPage < totalPages) {
                    targetPage = currentPage + 1;
                }
                break;
                
            case 'Home':
                if (e.ctrlKey && currentPage !== 1) {
                    e.preventDefault();
                    targetPage = 1;
                }
                break;
                
            case 'End':
                if (e.ctrlKey && currentPage !== totalPages) {
                    e.preventDefault();
                    targetPage = totalPages;
                }
                break;
        }
        
        if (targetPage !== null) {
            const link = pagination.querySelector(`a[aria-label*="page ${targetPage}"]`);
            if (link) {
                link.click();
            }
        }
    });
    
    /**
     * Page jump form validation
     */
    const jumpForm = pagination.querySelector('.pagination-jump');
    const jumpInput = document.getElementById('page-jump-input');
    
    if (jumpForm && jumpInput) {
        jumpForm.addEventListener('submit', function(e) {
            const page = parseInt(jumpInput.value, 10);
            
            if (isNaN(page) || page < 1 || page > totalPages) {
                e.preventDefault();
                jumpInput.classList.add('error');
                jumpInput.focus();
                
                // Show error message
                showJumpError(`Please enter a number between 1 and ${totalPages}`);
                return;
            }
            
            // Don't submit if already on that page
            if (page === currentPage) {
                e.preventDefault();
                return;
            }
        });
        
        // Clear error on input change
        jumpInput.addEventListener('input', function() {
            this.classList.remove('error');
            hideJumpError();
        });
    }
    
    /**
     * Show jump error message
     */
    function showJumpError(message) {
        let errorEl = pagination.querySelector('.jump-error');
        if (!errorEl) {
            errorEl = document.createElement('span');
            errorEl.className = 'jump-error';
            errorEl.setAttribute('role', 'alert');
            jumpForm.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }
    
    /**
     * Hide jump error message
     */
    function hideJumpError() {
        const errorEl = pagination.querySelector('.jump-error');
        if (errorEl) {
            errorEl.remove();
        }
    }
    
    /**
     * Add loading state when clicking pagination links
     */
    pagination.querySelectorAll('a.pagination-btn, a.pagination-page').forEach(function(link) {
        link.addEventListener('click', function() {
            // Add loading class to pagination
            pagination.classList.add('loading');
            
            // Add visual feedback to clicked element
            this.classList.add('active-loading');
        });
    });
    
    /**
     * Prefetch adjacent pages on hover
     */
    const prefetchLinks = pagination.querySelectorAll('.pagination-prev a, .pagination-next a');
    prefetchLinks.forEach(function(link) {
        link.addEventListener('mouseenter', function() {
            const href = this.getAttribute('href');
            if (href && !document.querySelector(`link[href="${href}"]`)) {
                const prefetch = document.createElement('link');
                prefetch.rel = 'prefetch';
                prefetch.href = href;
                document.head.appendChild(prefetch);
            }
        });
    });
})();
</script>

<style>
/* Pagination Container */
.pagination {
    display: flex;
    flex-direction: column;
    gap: 16px;
    align-items: center;
    padding: 20px 0;
}

.pagination.loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Pagination Info */
.pagination-info {
    display: flex;
    justify-content: space-between;
    width: 100%;
    font-size: 14px;
    color: var(--text-light);
    flex-wrap: wrap;
    gap: 10px;
}

.pagination-info strong {
    color: var(--text-color);
    font-weight: 600;
}

/* Pagination Controls */
.pagination-controls {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
}

/* Pagination Buttons */
.pagination-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-color);
    background-color: var(--white);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
}

.pagination-btn:hover:not(.disabled) {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: var(--white);
}

.pagination-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
}

.pagination-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

.pagination-btn.active-loading {
    background-color: var(--primary-color);
    color: var(--white);
}

.btn-icon {
    font-size: 16px;
    line-height: 1;
}

.pagination-first .btn-icon,
.pagination-last .btn-icon {
    font-size: 14px;
}

/* Page Number Links */
.pagination-pages {
    display: flex;
    align-items: center;
    gap: 4px;
}

.pagination-page {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-color);
    background-color: var(--white);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    text-decoration: none;
    transition: all 0.2s ease;
}

.pagination-page:hover:not(.current) {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: var(--white);
}

.pagination-page:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
}

.pagination-page.current {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: var(--white);
    font-weight: 600;
    cursor: default;
}

.pagination-ellipsis {
    padding: 0 8px;
    color: var(--text-light);
    user-select: none;
}

/* Page Jump Form */
.pagination-jump {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
    padding-top: 16px;
    border-top: 1px solid var(--border-color);
}

.pagination-jump-label {
    font-size: 14px;
    color: var(--text-light);
    white-space: nowrap;
}

.pagination-jump-input {
    width: 70px;
    padding: 8px 12px;
    font-size: 14px;
    text-align: center;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    transition: border-color 0.2s, box-shadow 0.2s;
}

.pagination-jump-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.pagination-jump-input.error {
    border-color: var(--danger-color);
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2);
}

.pagination-jump-input::-webkit-inner-spin-button,
.pagination-jump-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.pagination-jump-input[type=number] {
    -moz-appearance: textfield;
}

.pagination-jump-btn {
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    color: var(--white);
    background-color: var(--primary-color);
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: background-color 0.2s;
}

.pagination-jump-btn:hover {
    background-color: var(--primary-dark);
}

.jump-error {
    display: block;
    width: 100%;
    margin-top: 4px;
    font-size: 12px;
    color: var(--danger-color);
}

/* Keyboard Shortcuts Hint */
.pagination-shortcuts {
    font-size: 12px;
    color: var(--text-light);
    opacity: 0.7;
}

.shortcut-hint {
    cursor: help;
}

/* Responsive Pagination */
@media screen and (max-width: 768px) {
    .pagination-info {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .pagination-controls {
        width: 100%;
    }
    
    .pagination-btn .btn-text {
        display: none;
    }
    
    .pagination-btn {
        padding: 10px 12px;
    }
    
    .pagination-page {
        min-width: 36px;
        height: 36px;
        font-size: 13px;
    }
    
    .pagination-pages {
        flex-wrap: wrap;
    }
    
    .pagination-jump {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .pagination-shortcuts {
        display: none;
    }
}

@media screen and (max-width: 480px) {
    .pagination-first,
    .pagination-last,
    .pagination-ellipsis {
        display: none;
    }
    
    .pagination-pages {
        max-width: 180px;
        justify-content: center;
    }
}
</style>