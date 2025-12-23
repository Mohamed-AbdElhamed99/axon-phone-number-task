<?php

/**
 * Phone Numbers Application - Entry Point
 * 
 * Single Page Application for listing and categorizing phone numbers
 * 
 * @author Axon Recruitment Exercise
 */

declare(strict_types=1);

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoloader
require_once BASE_PATH . '/vendor/autoload.php';

use App\Controllers\PhoneNumberController;

try {
    // Initialize controller
    $controller = new PhoneNumberController();
    
    // Get data for the view
    $data = $controller->index();
    
    // Extract variables for the view
    $phoneNumbers = $data['phoneNumbers'];
    $pagination = $data['pagination'];
    $countries = $data['countries'];
    $filters = $data['filters'];
    
    // Start output buffering for the main content
    ob_start();
    include BASE_PATH . '/templates/phone-list.php';
    $content = ob_get_clean();
    
    // Set page title
    $title = 'Phone Numbers';
    
    // Render the layout with content
    include BASE_PATH . '/templates/layout.php';
    
} catch (PDOException $e) {
    // Database error
    http_response_code(500);
    echo '<h1>Database Error</h1>';
    echo '<p>Unable to connect to the database. Please ensure the database file exists.</p>';
    if (ini_get('display_errors')) {
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    }
} catch (Exception $e) {
    // General error
    http_response_code(500);
    echo '<h1>Application Error</h1>';
    echo '<p>An unexpected error occurred.</p>';
    if (ini_get('display_errors')) {
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    }
}