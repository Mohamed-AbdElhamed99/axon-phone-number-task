# 📱 Phone Numbers Categorization Application

A single-page PHP application for listing, validating, and categorizing phone numbers from African countries. Built as part of the AXON recruitment exercise.

![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue)
![SQLite](https://img.shields.io/badge/Database-SQLite%203-green)
![License](https://img.shields.io/badge/License-MIT-yellow)

---

## 📋 Table of Contents

- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Usage](#-usage)
- [Project Structure](#-project-structure)
- [Architecture](#-architecture)
- [API Reference](#-api-reference)
- [Validation Rules](#-validation-rules)
- [Extending the Application](#-extending-the-application)
- [Testing](#-testing)
- [Troubleshooting](#-troubleshooting)

---

## ✨ Features

- **📋 List Phone Numbers**: Display all phone numbers from SQLite database in a responsive table
- **🌍 Country Categorization**: Automatically detect and categorize by country (Cameroon, Ethiopia, Morocco, Mozambique, Uganda)
- **✅ Validation**: Validate phone numbers using country-specific regex patterns
- **🔍 Filtering**: Filter by country and validation state (Valid/Invalid)
- **📄 Pagination**: Server-side pagination with customizable page size
- **📱 Responsive Design**: Mobile-friendly interface
- **♿ Accessibility**: ARIA labels, keyboard navigation, screen reader support
- **🎨 Modern UI**: Clean, professional design with visual feedback

---

## 💻 Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.1 or higher |
| SQLite | 3.x |
| Web Server | Apache/Nginx or PHP built-in server |
| Composer | Optional (for autoloading) |

### PHP Extensions Required

- `pdo_sqlite` - SQLite database driver
- `mbstring` - Multibyte string support

---

## 🚀 Installation

### Step 1: Clone or Extract the Project

```bash
# If using git
git clone <repository-url> phone-numbers-app
cd phone-numbers-app

# Or extract the zip file
unzip phone-numbers-app.zip
cd phone-numbers-app
```

### Step 2: Install Dependencies (Optional)

The project includes a manual autoloader, but you can use Composer for PSR-4 autoloading:

```bash
composer install
```

Or generate autoloader only:

```bash
composer dump-autoload
```

### Step 3: Initialize the Database

Run the database initialization script to create the SQLite database with sample data:

```bash
php database/init.php
```

**Expected Output:**
```
Removed existing database.
Created customer table.
Inserted 41 sample records.
Database initialized successfully at: /path/to/database/sample.db
```

### Step 4: Start the Development Server

Using PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

### Step 5: Access the Application

Open your web browser and navigate to:

```
http://localhost:8000
```

---

## 📖 Usage

### Viewing Phone Numbers

1. Navigate to the application URL
2. The main page displays all phone numbers in a paginated table
3. Each row shows:
   - **Country**: Detected country with flag emoji
   - **State**: Validation status (OK = valid, NOK = invalid)
   - **Country Code**: The international dialing code
   - **Phone Number**: The local phone number

### Filtering Phone Numbers

#### By Country
1. Click the "Country" dropdown
2. Select a country (Cameroon, Ethiopia, Morocco, Mozambique, or Uganda)
3. The table updates automatically to show only numbers from that country

#### By Validation State
1. Click the "Status" dropdown
2. Select "Valid phone numbers" or "Invalid phone numbers"
3. The table updates to show only matching numbers

#### Combining Filters
- Both filters can be used together
- Active filters are displayed as tags below the dropdowns
- Click the "×" on a tag to remove that specific filter
- Click "Clear all filters" to reset everything

### Navigating Pages

- Use **Prev** / **Next** buttons to move between pages
- Click page numbers for direct navigation
- Use **«** (First) and **»** (Last) for quick navigation
- Enter a page number in the "Go to page" input for direct access

### Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Alt + C` | Focus country filter |
| `Alt + S` | Focus state filter |
| `Alt + R` | Reset all filters |
| `←` / `→` | Previous / Next page |
| `↑` / `↓` | Navigate table rows |
| `Enter` | Select focused row |

### Copying Phone Numbers

- Hover over any phone number to reveal the copy button (📋)
- Click to copy the full phone number to clipboard
- A notification confirms the copy action

---

## 📁 Project Structure

```
phone-numbers-app/
│
├── public/                          # Web root (document root)
│   ├── index.php                    # Application entry point
│   ├── css/
│   │   └── style.css               # Main stylesheet
│   └── js/
│       └── app.js                  # Client-side JavaScript
│
├── src/                             # Application source code (PSR-4)
│   ├── Config/
│   │   └── Database.php            # Database connection (Singleton)
│   │
│   ├── Controllers/
│   │   └── PhoneNumberController.php # Main controller
│   │
│   ├── DTO/
│   │   ├── PhoneNumberDTO.php      # Phone number data transfer object
│   │   └── PaginationDTO.php       # Pagination metadata object
│   │
│   ├── Models/
│   │   ├── PhoneNumber.php         # Phone number entity
│   │   └── Country.php             # Country entity
│   │
│   ├── Repositories/
│   │   └── PhoneNumberRepository.php # Data access layer
│   │
│   ├── Services/
│   │   ├── PhoneValidatorService.php # Validation orchestration
│   │   └── PaginationService.php     # Pagination logic
│   │
│   └── Validators/
│       ├── ValidatorInterface.php    # Validator contract
│       ├── AbstractValidator.php     # Base validator class
│       ├── CameroonValidator.php     # Cameroon validation
│       ├── EthiopiaValidator.php     # Ethiopia validation
│       ├── MoroccoValidator.php      # Morocco validation
│       ├── MozambiqueValidator.php   # Mozambique validation
│       └── UgandaValidator.php       # Uganda validation
│
├── templates/                        # View templates
│   ├── layout.php                   # Base HTML layout
│   ├── phone-list.php               # Main phone list view
│   └── partials/
│       ├── filters.php              # Filter dropdowns
│       ├── table.php                # Data table
│       └── pagination.php           # Pagination controls
│
├── database/
│   ├── init.php                     # Database setup script
│   └── sample.db                    # SQLite database (generated)
│
├── vendor/
│   └── autoload.php                 # PSR-4 autoloader
│
├── composer.json                    # Composer configuration
└── README.md                        # This file
```

---

## 🏗 Architecture

### Design Patterns Used

| Pattern | Implementation | Purpose |
|---------|---------------|---------|
| **MVC** | Controllers, Models, Templates | Separation of concerns |
| **Repository** | `PhoneNumberRepository` | Data access abstraction |
| **Strategy** | `ValidatorInterface` + implementations | Pluggable validation algorithms |
| **Singleton** | `Database` class | Single database connection |
| **DTO** | `PhoneNumberDTO`, `PaginationDTO` | Immutable data transfer |
| **Factory Method** | `fromArray()` methods | Object creation from data |

### Request Flow

```
┌──────────┐     ┌────────────┐     ┌─────────────┐     ┌────────────┐
│  Client  │────>│ index.php  │────>│ Controller  │────>│ Repository │
└──────────┘     └────────────┘     └─────────────┘     └────────────┘
                                           │                   │
                                           ▼                   ▼
                                    ┌─────────────┐     ┌────────────┐
                                    │  Services   │     │  Database  │
                                    └─────────────┘     └────────────┘
                                           │
                                           ▼
                                    ┌─────────────┐
                                    │  Templates  │
                                    └─────────────┘
```

### Layer Responsibilities

| Layer | Classes | Responsibility |
|-------|---------|----------------|
| **Presentation** | Templates (*.php) | HTML rendering, user interface |
| **Controller** | `PhoneNumberController` | Request handling, coordination |
| **Service** | `PhoneValidatorService`, `PaginationService` | Business logic |
| **Repository** | `PhoneNumberRepository` | Data access, queries |
| **Model** | `PhoneNumber`, `Country` | Domain entities |
| **DTO** | `PhoneNumberDTO`, `PaginationDTO` | Data transfer |
| **Validator** | `*Validator` classes | Validation strategies |

---

## 📚 API Reference

### PhoneNumberController

```php
// Main action - returns data for the view
public function index(): array

// Build URL for pagination
public function buildPageUrl(int $page): string

// Build URL with filter parameters
public function buildFilterUrl(string $filterName, string $filterValue): string
```

### PhoneValidatorService

```php
// Register a new country validator
public function registerValidator(ValidatorInterface $validator): self

// Check if a phone number is valid
public function isValid(string $phoneNumber): bool

// Detect country from phone number
public function detectCountry(string $phoneNumber): ?string

// Categorize a phone number into a DTO
public function categorize(PhoneNumber $phoneNumber): PhoneNumberDTO
```

### PhoneNumberRepository

```php
// Find all phone numbers with pagination
public function findAll(int $limit, int $offset): array

// Find by country code with pagination
public function findByCountryCode(string $countryCode, int $limit, int $offset): array

// Count total records
public function countAll(): int

// Count by country code
public function countByCountryCode(string $countryCode): int
```

---

## ✅ Validation Rules

Each country has specific validation rules defined by regular expressions:

| Country | Code | Pattern | Description |
|---------|------|---------|-------------|
| **Cameroon** | +237 | `\(237\)\ ?[2368]\d{7,8}$` | Starts with 2, 3, 6, or 8, followed by 7-8 digits |
| **Ethiopia** | +251 | `\(251\)\ ?[1-59]\d{8}$` | Starts with 1-5 or 9, followed by 8 digits |
| **Morocco** | +212 | `\(212\)\ ?[5-9]\d{8}$` | Starts with 5-9, followed by 8 digits |
| **Mozambique** | +258 | `\(258\)\ ?[28]\d{7,8}$` | Starts with 2 or 8, followed by 7-8 digits |
| **Uganda** | +256 | `\(256\)\ ?\d{9}$` | Exactly 9 digits |

### Phone Number Format

Phone numbers in the database follow this format:
```
(XXX) XXXXXXXXX
```

Where:
- `XXX` = Country code (e.g., 237, 251, 212)
- Space after `)` is optional
- Remaining digits = Local phone number

---

## 🔧 Extending the Application

### Adding a New Country

1. **Create a new validator class** in `src/Validators/`:

```php
<?php
// src/Validators/NigeriaValidator.php

declare(strict_types=1);

namespace App\Validators;

class NigeriaValidator extends AbstractValidator
{
    protected const COUNTRY_NAME = 'Nigeria';
    protected const COUNTRY_CODE = '+234';
    protected const REGEX_PATTERN = '/\(234\)\ ?[789]\d{9}$/';
}
```

2. **Register the validator** in `PhoneValidatorService`:

```php
// In registerDefaultValidators() method
$this->registerValidator(new NigeriaValidator());
```

3. **Add flag emoji** (optional) in templates:

```php
// In templates/partials/table.php
$countryFlags = [
    // ... existing flags
    'Nigeria' => '🇳🇬',
];
```

### Changing Items Per Page

Modify the constant in `PhoneNumberController`:

```php
private const ITEMS_PER_PAGE = 20; // Change from 10 to 20
```

### Adding New Filters

1. Add the filter input in `templates/partials/filters.php`
2. Handle the filter in `PhoneNumberController::getXxxFilter()`
3. Apply the filter in `fetchPhoneNumbers()` method

---

## 🧪 Testing

### Manual Testing Checklist

- [ ] Application loads without errors
- [ ] All phone numbers are displayed
- [ ] Country filter works correctly
- [ ] State filter (Valid/Invalid) works correctly
- [ ] Combined filters work together
- [ ] Pagination navigates correctly
- [ ] Filters persist during pagination
- [ ] Reset filters works
- [ ] Copy to clipboard works
- [ ] Mobile responsive layout works
- [ ] Keyboard navigation works

### Running with Different Data

Edit `database/init.php` to add custom test data:

```php
$sampleData = [
    ['Test User', '(237) 699123456'],  // Valid Cameroon
    ['Test User', '(237) 199123456'],  // Invalid Cameroon
    // Add more test cases
];
```

Then reinitialize:

```bash
php database/init.php
```

---

## ❓ Troubleshooting

### Common Issues

#### "Database connection failed"

**Cause**: Database file doesn't exist or path is incorrect.

**Solution**:
```bash
php database/init.php
```

#### "Class not found" errors

**Cause**: Autoloader not working.

**Solution**:
```bash
composer dump-autoload
# Or ensure vendor/autoload.php exists
```

#### Blank page or 500 error

**Cause**: PHP errors are hidden.

**Solution**: Enable error display temporarily:
```php
// In public/index.php
error_reporting(E_ALL);
ini_set('display_errors', '1');
```

#### Filters not working

**Cause**: JavaScript disabled or error.

**Solution**: 
- Check browser console for errors
- Use the noscript fallback button to apply filters

### Getting Help

1. Check PHP error logs: `tail -f /var/log/php_errors.log`
2. Enable debug mode in `index.php`
3. Verify database has data: `sqlite3 database/sample.db "SELECT COUNT(*) FROM customer;"`

---

## 📄 License

This project was created as a recruitment exercise for AXON.

---

## 👨‍💻 Author

Created as part of the AXON recruitment process.

---

## 🙏 Acknowledgments

- AXON for providing the exercise requirements
- PHP community for excellent documentation
- SQLite for lightweight database solution