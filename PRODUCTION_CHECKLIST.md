# Production Deployment Checklist (Ethio Telecom Shared Hosting)

## Prerequisites
- [ ] Active cPanel/DirectAdmin account provided by Ethio telecom.
- [ ] Registered domain name (syntaxtechnology.net) pointing to the hosting nameservers.
- [ ] SSL Certificate provisioned (e.g., AutoSSL or Let's Encrypt enabled via cPanel).
- [ ] PHP version >= 8.2 selected in the hosting panel.
- [ ] Empty MySQL database, user, and password generated via the hosting panel.
- [ ] Local build completed successfully (`npm run build`, `composer install --no-dev --optimize-autoloader`).

## Configuration (Environment Variables)
Prepare the `.env` file for the production server. Ensure the following variables are set appropriately:

- `APP_NAME="Syntax Technology"`
- `APP_ENV=production`
- `APP_KEY` (must be generated securely)
- `APP_DEBUG=false`
- `APP_URL` (e.g., `https://www.syntaxtechnology.net`)
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1` (or localhost depending on cPanel configuration)
- `DB_PORT=3306`
- `DB_DATABASE` (Panel-generated name, e.g., `syntaxic_prod`)
- `DB_USERNAME` (Panel-generated user)
- `DB_PASSWORD` (Panel-generated password)
- `SESSION_DRIVER=file`
- `SESSION_LIFETIME=120`
- `SESSION_SECURE_COOKIE=true`
- `SESSION_HTTP_ONLY=true`
- `QUEUE_CONNECTION=sync` (Shared hosting restriction)
- `CACHE_STORE=file`

## Deployment Sequence
- [ ] 1. Upload Core: Upload the application directory to `~/syntax_app/` (outside `public_html`).
- [ ] 2. Upload Public: Copy the contents of `public/` (including `build/` assets) to `~/public_html/`.
- [ ] 3. Patch index.php: Edit `~/public_html/index.php` to point the `vendor` and `bootstrap` paths to `../syntax_app/`.
- [ ] 4. Environment: Upload `.env` to `~/syntax_app/`.
- [ ] 5. Database: Import the local database schema dump via phpMyAdmin, or run `php artisan migrate --force` via SSH if available.
- [ ] 6. Storage Link: Create the storage symlink (`ln -s /home/username/syntax_app/storage/app/public /home/username/public_html/storage`).
- [ ] 7. Cache clear: Run optimization commands or clear `bootstrap/cache` manually.

## Verification Procedure
- [ ] 1. Navigate to `https://www.syntaxtechnology.net` and verify the homepage loads without asset errors.
- [ ] 2. Click through all main navigation links (Print, Learn, Build) and verify 200 HTTP status codes.
- [ ] 3. Test a public form submission (e.g. Printing quote with file upload). Verify it succeeds.
- [ ] 4. Navigate to `https://www.syntaxtechnology.net/admin/login` and authenticate with seeded admin credentials.
- [ ] 5. Verify the dashboard loads and displays the newly submitted lead.
- [ ] 6. Download the file attached to the printing quote to verify storage permissions and the `FileDownloadController` work correctly.
