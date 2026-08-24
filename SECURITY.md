# SECURITY SPECIFICATION

## 1. Authentication
*   **Implementation:** Laravel native session-based authentication (`Auth` facade).
*   **Scope:** Only administrators can log in. Registration is disabled. Admin accounts are seeded manually or via Artisan command.
*   **Password Security:** Hashed using Bcrypt.

## 2. Authorization
*   **Implementation:** Route middleware.
*   **Policy:** The `/admin/*` routes are protected by the `auth` middleware. A custom `admin` middleware ensures the `is_admin` boolean on the User model is true.

## 3. Cross-Site Request Forgery (CSRF)
*   **Implementation:** Laravel's native CSRF protection.
*   **Policy:** Every state-mutating request (POST, PUT, DELETE) must include the `@csrf` directive in Blade forms. Requests lacking a valid token throw a `419 Page Expired` exception.

## 4. Input Validation & Mass Assignment
*   **Validation:** All incoming HTTP requests to create or update data must be validated using Laravel Form Requests. Never trust user input.
*   **Mass Assignment:** Eloquent models must explicitly define `$fillable` arrays. `$guarded = [*]` is the default implicitly.

## 5. Output Escaping
*   **Implementation:** Blade template engine (`{{ $variable }}`).
*   **Policy:** Raw output (`{!! $variable !!}`) is strictly forbidden unless rendering explicitly trusted HTML from the admin interface (e.g., WYSIWYG editor for Insights), which must be sanitized via a library like HTMLPurifier before storage.

## 6. Secure File Uploads
*   **Storage:** Client uploads (e.g., printing files) MUST be stored on the `local` disk (which translates to `storage/app/printing_attachments` or similar) so they are inaccessible from the public web.
*   **Validation:**
    *   Strict MIME type validation (e.g., `mimes:pdf,jpg,jpeg,png,ai,psd,zip`).
    *   Maximum file size limit (e.g., `max:20480` for 20MB).
*   **Retrieval:** Files are downloaded via a protected controller route (`/admin/download`), which checks admin authorization before returning the file stream.

## 7. Rate Limiting
*   **Implementation:** Laravel `ThrottleRequests` middleware.
*   **Global:** 60 requests per minute per IP.
*   **Lead Submissions:** 5 requests per minute per IP (prevents spamming the "Start a Project" form).
*   **Login:** 5 attempts per minute (prevents brute-force).

## 8. Environment & Secrets
*   **Policy:** Secrets (Database credentials, App Key) are stored exclusively in the `.env` file. The `.env` file must never be committed to version control.
*   **Error Exposure:** `APP_DEBUG` must be set to `false` in production to prevent leaking stack traces.

## 9. HTTPS / SSL
*   **Assumption:** Ethio telecom shared hosting will provide an SSL certificate (e.g., AutoSSL/Let's Encrypt).
*   **Policy:** The application will force HTTPS via middleware or `.htaccess` redirects on production. Secure cookies (`SESSION_SECURE_COOKIE=true`) must be enabled.
