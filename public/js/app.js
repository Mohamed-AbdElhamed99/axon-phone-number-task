/**
 * Phone Numbers Application JavaScript
 * 
 * Handles client-side interactions and enhancements
 */

(function() {
    'use strict';

    /**
     * Initialize application when DOM is ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        initFilterEnhancements();
        initTableEnhancements();
    });

    /**
     * Initialize filter dropdown enhancements
     */
    function initFilterEnhancements() {
        const filterSelects = document.querySelectorAll('.filter-select');
        
        filterSelects.forEach(function(select) {
            // Add loading state during form submission
            select.addEventListener('change', function() {
                const form = this.closest('form');
                if (form) {
                    showLoadingState();
                }
            });
        });
    }

    /**
     * Initialize table enhancements
     */
    function initTableEnhancements() {
        const table = document.querySelector('.phone-table');
        
        if (!table) return;

        // Add row click highlighting
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(function(row) {
            row.addEventListener('click', function() {
                // Remove active class from other rows
                rows.forEach(r => r.classList.remove('active'));
                // Add active class to clicked row
                this.classList.add('active');
            });
        });
    }

    /**
     * Show loading state overlay
     */
    function showLoadingState() {
        const container = document.querySelector('.table-container');
        if (!container) return;

        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';
    }

    /**
     * Hide loading state overlay
     */
    function hideLoadingState() {
        const container = document.querySelector('.table-container');
        if (!container) return;

        container.style.opacity = '1';
        container.style.pointerEvents = 'auto';
    }

})();