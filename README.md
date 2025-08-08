## Todo App (Laravel 11)

Simple task management app: CRUD, filtering, e-mail reminders, change history, public share links with token, and Google Calendar integration.

### Requirements
- PHP 8.2+, Composer, Node 18+ (for local dev) or Docker + Docker Compose

### Local setup (without Docker)
1. Clone the repo and enter the project directory.
2. Copy env and generate an app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Use SQLite for simplicity:
   ```bash
   sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
   touch database/database.sqlite
   php artisan migrate --force
   ```
4. Use database queue locally and run server + worker:
   ```bash
   echo "QUEUE_CONNECTION=database" >> .env
   php artisan serve
   php artisan queue:work
   ```

### Docker setup
1. Configure `.env` to use MySQL from docker-compose (host `mysql`):
   - `DB_CONNECTION=mysql`
   - `DB_HOST=mysql`
   - `DB_PORT=3306`
   - `DB_DATABASE=laravel`
   - `DB_USERNAME=laravel`
   - `DB_PASSWORD=laravel`
2. Build and start containers:
   ```bash
   docker-compose up -d --build
   ```
3. Install dependencies and run migrations inside the container:
   ```bash
   docker-compose exec app bash -lc "composer install && php artisan key:generate && php artisan migrate --force"
   ```
4. App is available at `http://localhost:8080`.

Services in `docker-compose.yml`:
- `app`: PHP-FPM (PHP 8.2) + Composer
- `nginx`: serves `public/`, maps port 8080
- `mysql`: MySQL 8 (credentials in compose file)
- `queue`: `php artisan queue:work`
- `scheduler`: runs `php artisan schedule:run` every minute
- `node`: Vite dev server on port `5173` (optional)

### Features
- CRUD for tasks: name, description, priority, status, due date
- Filtering by priority, status, and due date range
- E-mail reminders 1 day before due date (Queues + Scheduler)
- Public share links with access token and expiration
- Full change history per task (version snapshots)
- Google Calendar integration (Spatie) – attach/detach events

### Google Calendar integration
1. Add required credentials to `.env` and configure according to `spatie/laravel-google-calendar` documentation.
2. Use the button on the task page to “Add to Google Calendar / Detach from Google Calendar”.

Note: If the package is not installed in `vendor`, run:
```bash
composer require spatie/laravel-google-calendar
```

### E-mail in development
To log e-mails instead of sending them:
```env
MAIL_MAILER=log
```

### GitHub/GitLab
Publish the repo (GitHub example):
```bash
git init
git add .
git commit -m "Init"
git branch -M main
git remote add origin git@github.com:<your-user>/<your-repo>.git
git push -u origin main
```

### Tests / lint
- Run `php artisan test` and `vendor/bin/pint` (optional) after changes.

### Deploy
- Use docker-compose/Compose, or build an image from `Dockerfile` and deploy per your infra.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
