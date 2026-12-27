# Ironquill: a secure Laravel blog rebuilt from vulnerable PHP

A small blog that began as deliberately vulnerable PHP and was rebuilt in Laravel so the old attacks no longer work. People can register, write posts, comment and search. Admins can see the list of users.

![The post list with a featured post](docs/screenshot.png)

## What was fixed

| Weakness in the old version | How it is closed here |
|---|---|
| SQL injection | Eloquent sends user input as values, never as part of the query |
| Scripts running from posts and comments | Blade escapes everything it prints |
| Forged requests, and deleting through a link | Every form carries a token, and deleting needs a `DELETE` request |
| Anyone could edit any post | Only the author can edit or delete it |
| Open admin page | Only users with the admin role get in |
| Passwords stored as plain text | Hashed, and never read by the admin page |
| Server versions shown to visitors | Removed |

## Run it

You need PHP 8.2 or newer with SQLite, Composer and Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install && npm run build
php artisan serve
```

Open http://127.0.0.1:8000. To make someone an admin, let them register, then run `php artisan user:make-admin person@example.com`.

## Tests

```bash
php artisan test
```

The 27 tests cover sign-in, password resets, profiles, the admin page, who may edit a post, and escaping of scripts.

## Limits before putting it online

Set `APP_ENV=production` and `APP_DEBUG=false`, and use HTTPS. Commenting has no rate limit yet, so add one to stop spam.
