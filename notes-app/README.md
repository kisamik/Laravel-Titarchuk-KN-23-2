# Записник

Застосунок для нотаток на Laravel 13. Тітарчук О.С., група КН-23-2.

## Запуск

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate   # лише при першому запуску
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Застосунок відкривається за адресою http://127.0.0.1:8000.
Сповіщення надсилаються через чергу: `php artisan queue:work`.
Листи записуються у `storage/logs/laravel.log` (MAIL_MAILER=log).

Облікові записи (пароль `password`):

- `titarchuk@example.com` - адміністратор (вказаний у ADMIN_EMAILS)
- `other@example.com` - звичайний користувач

API (HTTP Basic): `curl -u titarchuk@example.com:password http://127.0.0.1:8000/api/notes`

Тести (Pest): `php artisan test`
