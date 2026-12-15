# firasshamieh.com

The personal site of [Firas Shamieh](https://firasshamieh.com), software engineer in Beirut.

A developer reference: case studies on the systems I have built, written as much for other engineers as for anyone who wants to know how I work.

Built with **Laravel 12** and Blade. No CSS framework, no JavaScript framework, self-hosted fonts.

## What is in it

- `/` — the hub: three doors (Dev today, Comedy and Stream later)
- `/dev` — the developer reference: selected work, notes, about, contact
- `/dev/work/{slug}` — case studies, one Markdown file each in `resources/content/work/`

Live case studies: [voice ordering](https://firasshamieh.com/dev/work/voice-ordering), Awkword, 3annak, Rook.

## Stack

| | |
|---|---|
| Backend | PHP 8.4+, Laravel 12, Blade components |
| Front end | Hand-written CSS, Vite, self-hosted variable fonts (Newsreader, Inter, JetBrains Mono) |
| Data | Markdown files for content, no database needed |
| Tests | Pest (Laravel's defaults; tests for the content parser and routes) |

The built assets in `public/build` are committed so that shared hosting does not need Node to serve the site.

## Local development

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build        # or: npm run dev

php artisan serve
```

Then open `http://localhost:8000`. No database is required: sessions, cache and queue are configured for files in `.env.example`.

## Adding a case study

Create `resources/content/work/<slug>.md`:

```markdown
---
title: The thing you built
kicker: Work — The thing
lede: One sentence that makes a stranger want to read it.
role: Sole engineer
stack: PHP · Laravel · PostgreSQL
status_key: building      # live | building | personal | archived
status: ◐ In development
period: 2026
---

Markdown body. Headings, code blocks, tables and raw HTML all work.
```

Then link the slug from `resources/views/dev/home.blade.php` with `<x-work-row ... href="/dev/work/<slug>" />`.

## Deploying to Hostinger

The production site runs on Hostinger web hosting.

1. **Connect the repository.** hPanel → Advanced → Git, authorise GitHub, choose `n0tRandomlyGenerated/firasshamieh.com`, branch `main`.
2. **Point the web root at `public/`.** Laravel expects only the `public` directory to be web-accessible. In hPanel, set the domain's document root to the app's `public/` folder. If the plan fixes the root to `public_html`, deploy the app outside it and either symlink or adjust the paths in `public/index.php`.
3. **Environment.** Create `.env` on the server from `.env.example` and set:

   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://firasshamieh.com
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   Generate the key once: `php artisan key:generate`.
4. **Dependencies.** `composer install --no-dev --optimize-autoloader`.
5. **Cache the config and views.**

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

   The compiled assets are already in `public/build`, so `npm run build` does not have to run on the server.

After a code change: `git pull`, then re-run `php artisan view:cache` (config and route caches as needed).

**If a deploy adds or changes a route and the site still returns 404**: the route cache is stale. Run `php artisan route:clear` (and re-cache if you want), because a cached route list survives a deploy and Laravel will not see new routes until it is cleared.

## Structure

```
app/Http/Controllers/WorkController.php   reads Markdown case studies
resources/content/work/*.md               case studies
resources/views/components/               Blade components (layout, status bar, work row...)
resources/views/dev/                      the dev section
resources/css/app.css                     the whole design system
resources/js/app.js                       font imports only
routes/web.php                            /, /dev, /dev/work/{slug}
```

## Licence

Code is public for reading and reference. All content, text and design are © Firas Shamieh.
