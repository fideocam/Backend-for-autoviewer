# Backend for Autoviewer

Simple PHP/MySQL admin and XML feed for [AutoViewer](https://www.airtightinteractive.com/projects/autoviewer/) style galleries (multi-level: galleries → images).

## Requirements

- **PHP** 8.2 or newer, with extensions:
  - `mysqli`
  - `gd` (image resize on upload)
  - `fileinfo` (MIME validation on upload)
- **MySQL** or **MariaDB**
- A web server (Apache, nginx + PHP-FPM, etc.)

Optional: [Composer](https://getcomposer.org/) only to validate platform requirements (`composer check-platform-reqs`).

## Install

1. **Clone or copy** this repository onto your server (web root or a subdirectory).

2. **Create a MySQL database** and a user with `CREATE`, `SELECT`, `INSERT`, `UPDATE`, `DELETE` on that database (or use an existing database only for this app).

3. **Edit `config.php`** and set:

   - `$host` — database host (often `localhost`)
   - `$database` — database name
   - `$username` / `$password` — database credentials

4. **Run the installer once** in a browser (then remove or protect the file):

   - Open `https://your-site.example/admin/install.php`
   - It creates tables `galleriat` and `kuvat` (and will **drop** those tables if they already exist).

5. **Create an `images/` directory** next to `index.php` (repo root), writable by the web server (e.g. `chmod 755` or `775` depending on your setup). Image files are stored here.

6. **Admin UI**: open `https://your-site.example/admin/index.php` to manage galleries and images.

   - There is **no built-in login**. Restrict `/admin/` with HTTP authentication, VPN, IP allowlisting, or your own auth before exposing this to the internet.

7. **AutoViewer (Flash) assets** for the public gallery page:

   - From the official [AutoViewer download](https://www.airtightinteractive.com/projects/autoviewer/autoviewer.zip), copy at least **`autoviewer.swf`** into the **same directory** as `gallery.php` (repository root).
   - Add **`swfobject.js`** next to `gallery.php` (the page loads `swfobject.js`; it was not always bundled in older zips—use a compatible [SWFObject 1.x](https://github.com/swfobject/swfobject) script if needed).

8. **Optional**: run `composer install` (or `composer check-platform-reqs`) to confirm PHP extensions match `composer.json`.

## Autoviewer: still available and what “latest” means

- **Still published**: Airtight Interactive still hosts AutoViewer and the zip on their project page: [AutoViewer](https://www.airtightinteractive.com/projects/autoviewer/) (download and usage instructions: [instruct.html](https://www.airtightinteractive.com/projects/autoviewer/instruct.html)).
- **Official technical requirement** (from their docs): **Flash Player 8 or higher** and JavaScript for embedding.
- **Modern browsers**: Adobe Flash Player was [discontinued at end of 2020](https://www.adobe.com/products/flashplayer/end-of-life.html). Standard current browsers **do not run Flash**, so the original `autoviewer.swf` UI will not work for most visitors without a legacy environment or a Flash-compatible runtime (e.g. community projects such as **Ruffle**—compatibility is not guaranteed for every SWF).
- **Paid variant**: [AutoViewer-Pro](https://www.airtightinteractive.com/projects/autoviewer/pro/) is still referenced on the same site; it targets the same Flash-era stack.

If you need a gallery that works everywhere today, plan a **separate HTML/JavaScript viewer** that consumes the same (or similar) XML from `gallerydata.php`, or replace the Flash embed in `gallery.php` entirely.

This repository includes a **modern JavaScript viewer** (see below).

## JavaScript viewer (React + Bootstrap + Swiper)

The `viewer/` folder contains a static **React** app (built from `viewer-app/`) that lists galleries and shows a full-width slideshow with **autoplay**, **keyboard** and **mouse** navigation, using [**Swiper**](https://swiperjs.com/) (MIT). Styling uses **Bootstrap 5**. Routing uses the URL **hash** (`#/`, `#/gallery/3`) so it works from a plain static directory without SPA rewrite rules.

Data sources:

- `api/galleries.php` — JSON list of galleries (`id`, `link`, `nimi`).
- `gallerydata.php?id=…` — same XML as the Flash viewer (parsed in the browser).

### Deploy (production)

1. From the repo root, install and build once (Node.js 18+):

   ```bash
   cd viewer-app && npm ci && npm run build
   ```

   Output is written to **`viewer/`** next to `index.php`.

2. Open **`https://your-site.example/viewer/`** (or `/path/to/repo/viewer/`). Links resolve to `../api/galleries.php`, `../gallerydata.php`, and `../images/…` automatically when the app lives in the `viewer/` subdirectory.

### Local development

1. In one terminal, from the **repository root**, start PHP’s built-in server (serves `api/`, `gallerydata.php`, `images/`):

   ```bash
   php -S 127.0.0.1:8080 -t .
   ```

2. In another terminal:

   ```bash
   cd viewer-app && npm install && npm run dev
   ```

3. Open the URL Vite prints (usually `http://127.0.0.1:5173/`). The Vite dev server **proxies** `/api`, `/gallerydata.php`, and `/images` to `http://127.0.0.1:8080` (see `viewer-app/vite.config.ts`).

Alternatively, set **`VITE_API_BASE`** to your PHP origin (e.g. `http://127.0.0.1:8080`) and run `npm run dev`; requests then hit that base directly.

## Layout (after install)

| Path | Role |
|------|------|
| `index.php` | Public list of galleries |
| `gallery.php` | Flash viewer shell (needs `autoviewer.swf` + `swfobject.js`) |
| `viewer/` | Built **React** gallery (no Flash); open `viewer/index.html` via web server |
| `viewer-app/` | Source for the React app (run `npm run build` to refresh `viewer/`) |
| `api/galleries.php` | JSON gallery list for the JS viewer |
| `gallerydata.php` | XML feed for AutoViewer and the JS viewer (`?id=<gallery_id>`) |
| `images/` | Uploaded JPEGs (served as `images/<filename>` in XML) |
| `admin/` | Gallery and image management |

## Security notes

- Remove or block **`admin/install.php`** after the database is created.
- Protect **`/admin/`**; the admin scripts do not implement application-level authentication.
- Keep **`config.php`** out of public git if you store real credentials (use a template in git and deploy real values on the server).

## License

AutoViewer itself is governed by [Airtight’s terms](https://www.airtightinteractive.com/projects/autoviewer/) (do not redistribute their SWF against their license). This PHP backend is separate; check your repository or upstream for backend licensing.
