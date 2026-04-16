# MIU Admissions System

A complete Laravel 11 REST API for managing university admissions at Mount International University (MIU).

## Features

- **Applicant portal**: Registration, login, online application submission
- **Officer portal**: Walk-in applications, application review, admission/rejection decisions
- **Programme & Intake management**: CRUD with pivot relationships
- **Payment items & fees**: Per-programme fee schedules with optional overrides
- **Bursaries**: Full or partial bursary assignment
- **Admission letters**: Auto-generated PDF via DomPDF, emailed to students
- **Audit logging**: Every request is logged with user, IP, and status
- **Role-based access**: Sanctum-backed guards for `applicant` and `officer`

## Tech Stack

- Laravel 11
- Laravel Sanctum (API authentication)
- barryvdh/laravel-dompdf (PDF generation)
- spatie/laravel-permission (installed)
- SQLite (testing), MySQL/PostgreSQL (production)

## Getting Started

```bash
# Install dependencies
composer install

# Copy environment file and set your DB credentials
cp .env.example .env
php artisan key:generate

# Run migrations and seed sample data
php artisan migrate --seed

# Start the development server
php artisan serve
```

## Default Credentials (after seeding)

| Role             | Email             | Password |
|------------------|-------------------|----------|
| Admission Officer | admin@miu.ac.ug  | password |

## API Base URL

```
/api/v1/
```

## Authentication

### Applicant
```
POST /api/v1/auth/applicant/register
POST /api/v1/auth/applicant/login
POST /api/v1/auth/applicant/logout  (Bearer token required)
```

### Officer
```
POST /api/v1/auth/officer/login
POST /api/v1/auth/officer/logout   (Bearer token required)
```

## Key Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | /api/v1/programmes | Public | List all programmes |
| GET | /api/v1/intakes | Public | List all intakes |
| POST | /api/v1/applications | Applicant | Submit application |
| POST | /api/v1/applications/walkin | Officer | Walk-in application |
| POST | /api/v1/applications/{id}/approve | Officer | Approve & generate letter |
| POST | /api/v1/applications/{id}/reject | Officer | Reject with reason |
| GET | /api/v1/students/admitted | Officer | List admitted students |
| GET | /api/v1/admission-letter/{id} | Officer | Download PDF letter |

## Running Tests

```bash
php artisan test
```

## Brand Colors

See `docs/ui/miu-colors.md` for the MIU color palette used across PDF and email templates.

## License

MIT

