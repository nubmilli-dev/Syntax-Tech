# SHARED HOSTING DEPLOYMENT STRATEGY

## Environment Constraints
Target: Ethio telecom Linux shared hosting (typically cPanel or DirectAdmin).
Constraints: No root access, no persistent daemon workers (Node.js/Supervisor), limited SSH access, specific directory structures (`public_html`).

## Directory Structure Mapping
To ensure security, the Laravel core files must not be exposed to the web root.

**Target Server Structure:**
```
/home/syntaxict/
├── syntax_app/          <-- Laravel core (app, config, resources, routes, storage, vendor)
└── public_html/         <-- Document root (contents of Laravel's /public folder)
    ├── index.php
    ├── .htaccess
    └── build/           <-- Compiled Vite assets
```

## Deployment Sequence

### 1. Local Build & Preparation
1.  Run tests: `php artisan test`
2.  Compile frontend assets: `npm run build`
3.  Install production dependencies: `composer install --optimize-autoloader --no-dev`
4.  Clear local caches: `php artisan optimize:clear`

### 2. File Transfer
1.  Upload the entire project to the `syntax_app` directory (outside `public_html`).
2.  Move or copy the *contents* of `syntax_app/public` into `public_html`.

### 3. Bootstrap Modification
Modify `public_html/index.php` to point to the correct paths:
```php
// Change:
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// To:
require __DIR__.'/../syntax_app/vendor/autoload.php';
$app = require_once __DIR__.'/../syntax_app/bootstrap/app.php';
```

### 4. Storage Symlink
Since Artisan commands (`php artisan storage:link`) might not be available via SSH, we have provided a `symlink.php` script in the `public` directory.
1. Upload `symlink.php` into your `public_html/` folder.
2. Visit `https://yourdomain.com/symlink.php` in your browser.
3. If successful, it will create the mapping from `public_html/storage` to `../syntax_app/storage/app/public`.
4. **CRITICAL:** Delete `symlink.php` after it succeeds for security!

### 5. Environment Configuration
1.  Create `.env` inside `syntax_app/`.
2.  Set `APP_ENV=production`.
3.  Set `APP_DEBUG=false`.
4.  Configure database credentials provided by the hosting panel (cPanel MySQL Databases).

### 6. Database Migration
If SSH is available: `php artisan migrate --force`.
If SSH is NOT available: Export a local SQL dump (after running migrations) and import it via phpMyAdmin on the host.

### 7. Caching & Optimization
If SSH is available, run:
*   `php artisan config:cache`
*   `php artisan route:cache`
*   `php artisan view:cache`

### 8. Queue Handling
Since persistent queue workers (`queue:work`) are unlikely to be supported on shared hosting, update `.env`:
`QUEUE_CONNECTION=sync`
This ensures emails are sent immediately during the web request rather than waiting for a background job.
