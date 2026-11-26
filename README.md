# Workopia

A job board built with Laravel. Employers can post and manage job listings, and signed-in users can search for jobs, bookmark them, and apply with a PDF resume. The job owner is notified by email when someone applies.

## Features

- **Job listings:** browse a paginated list, view details, create, edit and delete listings (with company logo upload)
- **Search:** filter jobs by keywords (title, description, tags) and location (address, city, state, zipcode)
- **Authentication:** register, log in and log out
- **Authorization:** only the owner of a listing can edit or delete it (`JobPolicy`)
- **Bookmarks:** save and remove favorite jobs, with a dedicated bookmarks page
- **Applications:** apply to a job with a PDF resume; one application per user per job
- **Email notifications:** the job owner receives an email with the applicant's details and resume attached
- **Dashboard:** manage your own listings, see their applicants, download resumes and delete applicants
- **Profile:** update your name, email and avatar
- **Map:** each job page shows its location on a Mapbox map

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel |
| Frontend | Blade templates, Tailwind CSS, Alpine.js |
| Build tool | Vite |
| Database | PostgreSQL |
| Maps | Mapbox GL JS and the Mapbox Geocoding API |
| Code style | Laravel Pint |
| Tests | Pest |

## Requirements

- PHP 8.3 or higher with the usual Laravel extensions (`pdo_pgsql`, `mbstring`, `fileinfo`, etc.)
- [PostgreSQL](https://www.postgresql.org/) 14 or higher
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) (current LTS) and npm
- A free [Mapbox](https://www.mapbox.com/) account for the map (optional; the rest of the app works without it)

## Getting started

```bash
# 1. Install dependencies
composer install
npm install

# 2. Create your environment file and app key
cp .env.example .env
php artisan key:generate

# 3. Create the PostgreSQL database (see "Database setup" below),
#    then set the DB_* values in .env and run the migrations
php artisan migrate

# 4. Expose uploaded files (company logos and avatars)
php artisan storage:link
```

### Database setup

Create an empty database.

Then point `.env` at it:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=workopia
DB_USERNAME=postgres
DB_PASSWORD=your-password
```

### Seed demo data (optional)

```bash
php artisan db:seed
```

This creates a demo account plus 10 random users, a set of sample job listings and a few bookmarks:

| Email | Password |
|---|---|
| `test@test.com` | `123456789` |



