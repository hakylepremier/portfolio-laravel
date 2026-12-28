# Humphrey Yeboah's Portfolio

My personal website, where I share the projects I've worked on and where people can get in touch with me about building theirs. I manage the content from a private admin panel.

**Live site:** [humphreyyeboah.com](https://humphreyyeboah.com)

![The home page: a table of messy claims on the left, and the same claims cleaned up on the right](docs/home.jpg)

## Features

**Website**

- Home page that opens on a table of messy data you can drag a line across to clean up
- A full-width section for each main project, with its own drawing, some of them interactive
- Case studies built from blocks: text, charts, timelines, steps, pictures and custom drawings
- Projects page with live search
- Contact form that emails me
- Works on phones, with a keyboard, and with reduced motion turned on

**Admin panel**

- Create and edit projects, with photo uploads, a Markdown editor and a case study builder
- Keep projects as drafts, and preview them on desktop and phone sizes before publishing
- See every custom drawing in one place
- Organise projects by category, type, stack and stage
- Choose where a project goes on the home page, its background, its drawing and its order

## Built with

- [Laravel 13](https://laravel.com)
- [Filament 5](https://filamentphp.com) for the admin panel
- [Livewire 4](https://livewire.laravel.com) for search and the contact form
- [Tailwind CSS 4](https://tailwindcss.com) for the design, and [Alpine.js](https://alpinejs.dev) for the interactive drawings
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
| `PUBLIC_EMAIL` | The email address shown on the website |
| `MAINTENANCE_MODE_ENABLED` | Shows an "under construction" page instead of the home page |

Locally, emails are written to `storage/logs/laravel.log` instead of being sent.

### Adding a drawing

Add a Blade file to `resources/views/drawings`. It then appears in the admin panel under "Custom drawing". If it needs a script, add an Alpine component in `resources/js/drawings` and register it in `resources/js/app.js`.

## Tests

```sh
php artisan test
```

## Projects as JSON

A project can be written as a JSON file. In the admin panel, **Fill from JSON** on a project puts the file into the form, and the Preview tab shows how it will look. Nothing is saved until you save the project. **Download as JSON** gives you the saved version to start from. To download several at once, select them in the projects list and choose **Download as JSON** from the bulk actions.

```json
{
    "title": "A project",
    "slug": "a-project",
    "summary": "Shown on the homepage and the projects page.",
    "description": "Opens the project's own page.",
    "section": "main",
    "theme": "dark",
    "button_text": "Read more",
    "stage": "Released",
    "category": "Data Analysis",
    "stacks": ["Python"],
    "cover": [{ "type": "drawing", "name": "report-batch" }],
    "blocks": [
        { "type": "text", "heading": "A heading", "body": "Markdown, with tables." },
        { "type": "bars", "items": [{ "label": "Before", "value": "9 hours", "percent": 100, "highlight": false }], "caption": "Optional" },
        { "type": "timeline", "segments": [{ "label": "Basic", "dates": "1 Jan to 30 Jun", "size": 1, "highlight": true }], "markers": [{ "label": "Claim A", "date": "14 Mar", "position": 20 }] },
        { "type": "steps", "items": [{ "label": "Upload it", "detail": "once", "highlight": false }] },
        { "type": "note", "body": "Small print, always last." }
    ]
}
```

- Every field is optional. Fields that aren't in the file stay as they are in the form.
- `published`, `order`, `types` and `content` work too. A new project starts as a draft unless the file has `"published": true`.
- `section` is `main`, `side` or `null`, and `theme` is `dark`, `light` or `blue`.
- `stage`, `category`, `types` and `stacks` use names that are already in the admin panel.
- Photos and links are added by hand.

## Deploying

The server doesn't run Node, so the compiled files in `public/build` are committed. After changing styles, scripts or views, run `npm run build` and commit the result.

Every push to `main` runs the tests in GitHub Actions. If they pass, it signs in to the server over SSH and runs `deploy.sh`, which installs the PHP packages, runs new migrations and refreshes the caches, with the site in maintenance mode while it works.

To deploy by hand, run `bash deploy.sh` in the project folder on the server.

The workflow needs these repository secrets: `SSH_HOST`, `SSH_PORT`, `SSH_USER`, `SSH_KEY` and `SSH_KNOWN_HOSTS`. The app's own settings stay in `.env` on the server.

## Contact

- [LinkedIn](https://www.linkedin.com/in/humphrey-yeboah-9850881b3/)
- [X](https://www.twitter.com/hakylepremier)
- [GitHub](https://github.com/hakylepremier)
