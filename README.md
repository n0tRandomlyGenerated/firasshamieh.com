# firasshamieh.com

The personal site of [Firas Shamieh](https://firasshamieh.com), software engineer in Beirut.

The site uses the **Signal / Noise** design system: one identity across software and stand-up, with a recurring procedural WebGL sculpture, shared navigation, hard-edged editorial grids, and distinct channel colors.

Built with **Laravel 12**, Blade, Vite and Three.js. No CSS or JavaScript framework. Fonts and all visual assets are self-hosted.

## What is in it

- `/` — the three-channel home: Dev, Comedy and the Batman signal
- `/dev` — selected work, notes, about and contact
- `/dev/work/{slug}` — five Markdown case studies
- `/dev/notes/{slug}` — three Markdown engineering notes
- `/comedy` — clips, performance photography, show posters and bookings
- `/dev/proto/catalogue` — the complete catalogue of products and experiments

Awkword is the live product. 3annak is pre-launch and always described as in development.

## Stack

| | |
|---|---|
| Backend | PHP 8.4+, Laravel 12, Blade components |
| Front end | Hand-written CSS, vanilla JavaScript, Vite, dynamically imported Three.js |
| Type | Self-hosted Bricolage Grotesque, Figtree and JetBrains Mono, all SIL OFL |
| Data | Markdown articles plus `resources/content/site.php` for shared indexes |
| Tests | Laravel feature tests for routes, content and public copy rules |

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

Then add its shared index entry to `resources/content/site.php` so it appears in the work index and article navigation.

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
app/Http/Controllers/                     Markdown article controllers
resources/content/site.php               shared project, note and experiment indexes
resources/content/work/*.md              case studies
resources/content/notes/*.md             engineering notes
resources/views/components/              layout, navigation, scene and index components
resources/views/dev/                     Dev, articles and full catalogue
resources/css/app.css                    the complete Signal / Noise design system
resources/js/app.js                      navigation, reveals, contents and scene loading
resources/js/signal-scene.js             procedural Three.js ribbon sculpture
routes/web.php                           all public routes
```

## Licence

Code is public for reading and reference. All content, text and design are © Firas Shamieh.
