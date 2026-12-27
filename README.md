<div align="center">

# Darussalam Kost

### Boarding House Management System

A web-based management system for room reservations, rental payments, tenant administration, and property maintenance.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-5-FDAE4B?style=for-the-badge&logo=filament&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

</div>

---

## Overview

Darussalam Kost is a web-based boarding house management system
developed to simplify daily operations for a women-only boarding
house in Makassar, Indonesia.

The application integrates room availability, online reservations,
payment verification, tenant management, maintenance requests,
and administrative reporting into a centralized platform.

## Key Features

### Room Management

- Room availability tracking
- Room facilities and photo management
- Monthly rental pricing
- Room status filtering
- Individual electricity meter information
- Reservation availability validation

### Online Booking

- Interactive room selection
- Rental duration from 1 to 36 months
- Automatic rental cost calculation
- Booking approval and rejection
- Reservation history
- Room availability locking

### Payment Management

- Full first-month rental payment
- 50% down payment option
- 72-hour settlement deadline
- Live payment countdown
- Automatic remaining balance calculation
- Payment receipt uploads
- Administrative payment verification
- Separate down payment and settlement records
- Payment rejection and resubmission
- Payment deadline reminders

### Tenant Management

- Tenant registration
- Active rental tracking
- Automatic tenant activation
- Rental history
- Tenant profile management

### Maintenance Management

- Room damage reporting
- Supporting image uploads
- Technician assignment
- Maintenance progress tracking
- Repair status notifications

### Additional Features

- Database notifications
- Tenant feedback
- Dynamic boarding house regulations
- Dynamic property profile
- Google Maps integration
- Role-based access control
- Responsive user interface
- PDF, Excel, and Word report exports

## User Roles

| Role | Responsibilities |
|------|------------------|
| Administrator | Manage rooms, bookings, payments, tenants, reports, and property settings |
| Tenant | Browse rooms, submit reservations, manage payments, report damage, and provide feedback |
| Technician | Review assigned maintenance requests and update repair progress |

## Technology Stack

| Category | Technology |
|----------|------------|
| Programming Language | PHP, JavaScript |
| Backend Framework | Laravel 13 |
| Administration Panel | Filament 5 |
| Frontend | Blade, Bootstrap 5, CSS |
| Database | MySQL |
| Task Scheduling | Laravel Scheduler |
| Dependency Management | Composer, NPM |
| Version Control | Git and GitHub |

## Booking Workflow

```mermaid
flowchart TD
    A[Select Room] --> B[Select Rental Duration]
    B --> C{Payment Option}

    C -->|Full Payment| D[Submit First-Month Payment]
    C -->|50% Deposit| E[Submit Down Payment]

    E --> F[Admin Verification]
    F -->|Approved| G[72-Hour Countdown]
    F -->|Rejected| E

    G --> H[Submit Remaining Balance]
    G -->|Deadline Reached| I[Expired - Admin Review]

    H --> J[Settlement Verification]
    J -->|Approved| K[Booking Approved]
    J -->|Rejected Before Deadline| H

    D --> L[Payment Verification]
    L -->|Approved| K
    L -->|Rejected| D

    K --> M[Tenant Activated]
    M --> N[Room Occupied]
```

## Payment Simulation

| Description | Standard Room | Premium Room |
|-------------|--------------:|-------------:|
| Monthly Rent | Rp800,000 | Rp1,800,000 |
| Down Payment (50%) | Rp400,000 | Rp900,000 |
| Remaining Balance | Rp400,000 | Rp900,000 |
| Settlement Deadline | 72 Hours | 72 Hours |

The settlement deadline starts after the administrator
verifies the down payment.

The initial payment covers the first rental month.

## Project Structure

```text
app/
├── Console/
├── Filament/
├── Http/
├── Models/
├── Providers/
└── Services/

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/

routes/
├── console.php
└── web.php
```

## Installation

### Prerequisites

- PHP 8.4
- Composer
- MySQL
- Node.js and NPM
- Git

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/darussalam-kost-management-system.git

cd darussalam-kost-management-system
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`.

```env
APP_NAME="Darussalam Kost"
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=darussalam_kost
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Prepare the database and storage

Create an empty MySQL database before running migrations.

```bash
php artisan migrate
php artisan storage:link
npm run build
```

### 5. Start the application

```bash
php artisan serve --port=8001
```

### 6. Start the scheduler

Run the following command in a separate terminal during local development.

```bash
php artisan schedule:work
```

## Application Access

| Interface | URL |
|-----------|-----|
| User Login | http://127.0.0.1:8001/login |
| Tenant Dashboard | http://127.0.0.1:8001/user/dashboard |
| Administrator | http://127.0.0.1:8001/admin |
| Technician | http://127.0.0.1:8001/teknisi |

## Application Modules

- Dashboard
- Room Management
- Booking Management
- Payment Management
- Tenant Management
- Maintenance Management
- Feedback Management
- Notification Center
- Property Profile
- Boarding House Regulations
- Administrative Reports

## Security and Privacy

- Role-based authorization
- CSRF protection
- Server-side input validation
- Payment status validation
- Database transactions
- Duplicate payment verification protection

Sensitive credentials, database backups, payment receipts,
and personal tenant information must remain outside version control.

## Development Status

Active development and functional testing.

## Author

**Royandi**

Software Developer  
Bachelor of Informatics Engineering  
Universitas Dipa Makassar

## License

Private client project.

Redistribution and unauthorized use are restricted.

---

<div align="center">

**Darussalam Kost Management System**

Built with Laravel and Filament

</div>
# darussalam-kost-management-system
