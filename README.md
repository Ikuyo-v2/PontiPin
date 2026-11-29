# PontiPin

PontiPin is a web application for discovering and reviewing cafes in Pontianak, West Kalimantan. Users can browse cafe listings, view cafe details and menus, submit reviews, and manage accounts through a simple Laravel-based interface. The application also includes an admin area for managing users and menu data.

## Features

- Cafe catalog with locations and cafe information
- Cafe detail pages with menus and user reviews
- User registration, login, and logout
- Review submission for authenticated users
- Interactive maps using Leaflet
- Admin access with password protection
- Admin user and menu management
- SQLite database support for local development

## Technology

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Tailwind CSS 4, Vite 8
- **Database:** SQLite by default
- **Maps:** Leaflet
- **Testing:** Pest and PHPUnit
- **Package managers:** Composer and npm

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/       # Application request handlers
│   └── Middleware/        # Admin access protection
└── Models/                # Eloquent models and domain relationships

database/
├── migrations/            # Database schemas
└── seeders/               # Initial cafe and test user data

resources/
├── css/                   # Application styles
├── js/                    # Frontend JavaScript
└── views/                 # Blade templates

routes/
└── web.php                # Web application routes

tests/
├── Feature/               # HTTP and feature tests
└── Unit/                  # Unit tests
```

## Requirements

Make sure the following software is installed:

- PHP 8.3 or newer
- Composer
- Node.js 20.19+ or 22.12+
- npm
- A browser with JavaScript enabled

SQLite is used by default, so a separate database server is not required for local development.

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd Ponti-Pin
```

### 2. Install dependencies and configure the application

Run the setup script:

```bash
composer run setup
```

This command installs Composer and npm dependencies, creates `.env` if it does not exist, generates `APP_KEY`, creates or prepares the SQLite database, runs migrations, and builds frontend assets.

If you need to perform the setup manually:

```bash
composer install
npm install

copy .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```


### 3. Add initial data

The repository includes seeders for cafe data and a default test user:

```bash
php artisan db:seed
```

The local SQLite database file is not included in GitHub. Running the seeder creates the predefined data only in your own local database.

### 4. Start the development server

Run Laravel and Vite together:

```bash
composer run dev
```

Open `http://localhost:8000` in a browser.

For a Laravel-only server without the Vite development process:

```bash
php artisan serve
npm run dev
```

## Configuration

The default database configuration uses SQLite. The database file is located at `database/database.sqlite`.

The application also reads the following environment values:

| Variable | Description | Default |
| --- | --- | --- |
| `APP_NAME` | Application name | `Laravel` |
| `APP_URL` | Application base URL | `http://localhost:8000` |
| `APP_DEBUG` | Show detailed debug information | `true` |
| `DB_CONNECTION` | Laravel database connection | `sqlite` |
| `ADMIN_PASSWORD` | Password for the admin area | `1234` |

Set `APP_NAME=PontiPin` in `.env` and change `ADMIN_PASSWORD` before using the application publicly.

## Usage

### Public pages

| Route | Description |
| --- | --- |
| `/` | Cafe homepage |
| `/explore-cafe` | Browse the cafe catalog |
| `/explore-cafe/{id}` | View cafe details |
| `/cafe-page/{id}` | View a cafe page and its reviews |
| `/login` | Log in |
| `/register` | Create an account |

### Admin pages

| Route | Description |
| --- | --- |
| `/admin/access` | Enter the admin password |
| `/admin-page` | Manage users and cafe menus |

The admin password is configured through `ADMIN_PASSWORD` in `.env`.

## Database

Create or update database tables with:

```bash
php artisan migrate
```

Reset all tables and start again:

```bash
php artisan migrate:fresh
```

Reset and seed predefined data:

```bash
php artisan migrate:fresh --seed
```

The cafe seeder currently defines sample cafes and menus. The default test account created by the database seeder is:

- Email: `test@example.com`
- Password: `password`

Change or remove this test account before publishing or deploying the application.

## Testing

Run the Pest test suite:

```bash
php artisan test
```

Run a specific test file:

```bash
php artisan test tests/Feature/AuthTest.php
```

Before creating a pull request or merging changes, also run:

```bash
vendor/bin/pint --dirty --format agent
```

## Production Notes

- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Generate a unique `APP_KEY`
- Configure a supported production database if SQLite is not suitable
- Set `SESSION_DRIVER`, `CACHE_STORE`, and `QUEUE_CONNECTION` to production-appropriate services
- Replace the default `ADMIN_PASSWORD`
- Remove or update the seeded test account
- Build frontend assets with `npm run build`

## License

No License information

## Contribution

Daniel - Back end
Gevin - Front end
Eduardo - Frond end
Axelle - Design
