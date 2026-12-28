# Humphrey Yeboah's portfolio

The source of [humphreyyeboah.com](https://humphreyyeboah.com): a public site with my projects and a contact form, and an admin panel to manage them.

Built with Laravel 13, Filament 5, Livewire 4, Tailwind CSS 4, daisyUI and maryUI.

## Local setup

You need PHP 8.3 or newer, Composer and Node.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
php artisan serve
```

The admin panel is at `/admin`. Outside production, the seeder creates the user `admin@example.com` with the password `password`.

## Settings

| Setting | What it does |
| --- | --- |
| `CONTACT_EMAIL` | Where messages from the contact form are sent |
| `MAINTENANCE_MODE_ENABLED` | Shows the "under construction" page instead of the home page |

Only users with the `Super Admin` role can open the admin panel or preview unpublished projects.

## Tests

```sh
php artisan test
```

## Deploying

The compiled CSS and JavaScript in `public/build` are committed, because the server doesn't run Node. Run `npm run build` and commit the result after changing any styles, scripts or views.

After pushing, run this on the server:

```sh
bash deploy.sh
```
