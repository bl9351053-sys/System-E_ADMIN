# System-E Admin - Evacuation Management System

A comprehensive full-stack Laravel web application for managing evacuations, disaster predictions, facilities, and evacuees. Built as an admin interface connected to System-E.

## Features

### Core Functionalities

- **Strict Authentication** - Secure login system with session management
- **Dashboard with Visual Charts** - Real-time statistics and data visualization using Chart.js
- **Post/Add Updates** - Create and manage system announcements and emergency updates
- **Add Predictions** - Track disaster predictions with severity levels and probability
- **Add Evacuation Areas** - Manage evacuation centers with capacity tracking
- **Monitor Facilities** - Track hospitals, fire stations, and other emergency facilities
- **Show Families Evacuated** - Comprehensive family tracking system
- **Show People Evacuated** - Individual evacuee management
- **Show Total Evacuation Areas** - Complete overview of all evacuation centers
- **Reports** - Generate detailed reports with CSV export functionality
- **System-E Integration** - Bidirectional data sync with main System-E application

### Technical Features

- Modern UI with TailwindCSS
- Interactive charts and data visualization
- CRUD operations for all entities
- Relationship management between families and evacuees
- Real-time occupancy tracking
- Status monitoring for facilities
- Export functionality for reports
- **Data synchronization with System-E** (database or API)
- Command-line sync tools
- Web-based sync interface

## Requirements

- PHP 8.2 or higher
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Node.js & NPM

## Installation

### 1. Clone or Navigate to the Project

```bash
cd c:\4caps\System-E_Admin
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

Copy the example environment file:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Database Setup

Create the SQLite database file (if not exists):

```bash
type nul > database\database.sqlite
```

Run migrations:

```bash
php artisan migrate
```

Seed the database with sample data:

```bash
php artisan db:seed
```

### 5. Build Assets

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 6. Start the Application

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## System-E Integration

System-E Admin can connect to the main System-E application for real-time data synchronization.

### Quick Setup (Shared Database)

Add to your `.env` file:

```env
SYSTEME_CONNECTION_TYPE=database
SYSTEME_DB_DATABASE=C:/4caps/System - E/database/database.sqlite
```

Then sync data:

```bash
php artisan systeme:sync --type=all
```

Or use the web interface at: `http://localhost:8000/systeme/sync`

**For detailed setup instructions, see:** `SYSTEME_CONNECTION_GUIDE.md`

## Default Login Credentials

After seeding the database, use these credentials to login:

- **Email:** admin@systeme.com
- **Password:** password

**Important:** Change the default password after first login in production!

## Database Structure

### Tables

- **users** - Admin users with authentication
- **updates** - System updates and announcements
- **predictions** - Disaster predictions and forecasts
- **evacuation_areas** - Evacuation centers and shelters
- **facilities** - Emergency facilities (hospitals, fire stations, etc.)
- **families** - Family records with evacuation status
- **evacuees** - Individual evacuee information

### Relationships

- Users → Updates (one-to-many)
- Users → Predictions (one-to-many)
- Evacuation Areas → Families (one-to-many)
- Families → Evacuees (one-to-many)

## Usage Guide

### Dashboard

Access the main dashboard at `/dashboard` to view:
- Total evacuees and families
- Evacuation area occupancy charts
- Facility status distribution
- Recent updates and critical predictions

### Managing Updates

1. Navigate to **Updates** in the sidebar
2. Click **Add Update**
3. Fill in title, content, type (emergency/warning/info/success), and status
4. Published updates appear on the dashboard

### Managing Predictions

1. Go to **Predictions**
2. Click **Add Prediction**
3. Enter disaster type, severity, probability, and affected areas
4. Set validity period for the prediction

### Managing Evacuation Areas

1. Navigate to **Evacuation Areas**
2. Add new areas with capacity and location details
3. Track current occupancy and available space
4. Monitor status (available/full/closed/maintenance)

### Managing Facilities

1. Go to **Facilities**
2. Add hospitals, fire stations, police stations, etc.
3. Track operational status and resources
4. Update staff count and contact information

### Managing Families

1. Navigate to **Families**
2. Register new families with member count
3. Assign to evacuation areas
4. Track evacuation status (pending/evacuated/returned)
5. Add individual evacuee details

### Generating Reports

1. Go to **Reports**
2. Choose report type:
   - **Evacuation Report** - Filter by status, area, date range
   - **Facility Report** - View all facilities by type and status
   - **Prediction Report** - Filter by severity and disaster type
3. Export data to CSV for external analysis

## Project Structure

```
System-E_Admin/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── UpdateController.php
│   │   │   ├── PredictionController.php
│   │   │   ├── EvacuationAreaController.php
│   │   │   ├── FacilityController.php
│   │   │   ├── FamilyController.php
│   │   │   └── ReportController.php
│   │   └── Middleware/
│   │       └── AdminAuth.php
│   └── Models/
│       ├── User.php
│       ├── Update.php
│       ├── Prediction.php
│       ├── EvacuationArea.php
│       ├── Facility.php
│       ├── Family.php
│       └── Evacuee.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── dashboard.blade.php
│       ├── updates/
│       ├── predictions/
│       ├── evacuation-areas/
│       ├── facilities/
│       ├── families/
│       └── reports/
└── routes/
    └── web.php
```

## Security

- All routes except login are protected by authentication middleware
- CSRF protection enabled on all forms
- Password hashing using bcrypt
- Session-based authentication
- Input validation on all forms

## Development

### Running Tests

```bash
php artisan test
```

### Code Style

```bash
./vendor/bin/pint
```

### Clearing Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Troubleshooting

### Database Issues

If you encounter database errors:

```bash
php artisan migrate:fresh --seed
```

### Permission Issues

Ensure storage and cache directories are writable:

```bash
chmod -R 775 storage bootstrap/cache
```

### Asset Issues

If styles/scripts don't load:

```bash
npm run build
php artisan view:clear
```

## Support

For issues or questions related to System-E Admin, please contact the development team.

## License

This project is proprietary software developed for System-E evacuation management.
