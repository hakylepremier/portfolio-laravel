# Humphrey Yeboah's Portfolio

My personal website, where I share the projects I've worked on and where people can get in touch with me about building theirs. I manage the content from a private admin panel.

**Live site:** [humphreyyeboah.com](https://humphreyyeboah.com)

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="docs/home-dark.jpg">
  <img src="docs/home-light.jpg" alt="The home page, with the heading Hello, I'm Humphrey Yeboah">
</picture>

## Features

**Website**

- Home page with an introduction, my skills and featured projects
- Projects page with live search
- A page for each project, with its links, tech stack and a write-up in Markdown with highlighted code
- Contact form that emails me
- Light and dark mode, following the visitor's device
- Layout that adapts to phones and desktops

**Admin panel**

- Create and edit projects, with photo uploads and a Markdown editor
- Keep projects as drafts, which only the admin can preview
- Organise projects by category, type, stack and stage
- Choose which projects and links appear on the home page through their order

## Built with

- [Laravel 13](https://laravel.com)
- [Filament 5](https://filamentphp.com) for the admin panel
- [Livewire 4](https://livewire.laravel.com) for search and the contact form
- [Tailwind CSS 4](https://tailwindcss.com), [daisyUI](https://daisyui.com) and [maryUI](https://mary-ui.com) for the design
- [Laravel Permission](https://spatie.be/docs/laravel-permission) for roles

## Run it locally

You need PHP 8.3 or newer, Composer and Node.js.

```sh
git clone https://github.com/hakylepremier/portfolio-laravel.git
cd portfolio-laravel

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

npm install
npm run build
php artisan serve
```

Then open http://localhost:8000. The admin panel is at `/admin`, and the sample login is `admin@example.com` with the password `password`. The seeder never creates that account in production.

It uses SQLite by default. To use MySQL, change the `DB_` settings in `.env` before running the migrations. While working on the design, run `npm run dev` in a second terminal to see changes straight away.

### Settings

| Setting in `.env` | What it does |
| --- | --- |
| `CONTACT_EMAIL` | Where messages from the contact form are sent |
| `MAINTENANCE_MODE_ENABLED` | Shows an "under construction" page instead of the home page |

Locally, emails are written to `storage/logs/laravel.log` instead of being sent.

## Tests

```sh
php artisan test
```

## Deploying

The server doesn't run Node, so the compiled files in `public/build` are committed. After changing styles, scripts or views, run `npm run build` and commit the result.

Once the changes are pushed, run this in the project folder on the server:

```sh
bash deploy.sh
```

It installs the PHP packages, runs new migrations and refreshes the caches, with the site in maintenance mode while it works.

## Contact

- [LinkedIn](https://www.linkedin.com/in/humphrey-yeboah-9850881b3/)
- [X](https://www.twitter.com/hakylepremier)
- [GitHub](https://github.com/hakylepremier)
