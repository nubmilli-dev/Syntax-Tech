# ARCHITECTURE DECISIONS

## Application Architecture
*   **Pattern:** Monolithic MVC (Model-View-Controller) architecture.
*   **Framework:** Laravel (PHP).
*   **Frontend:** Server-rendered Blade templates augmented with Tailwind CSS (styling) and Alpine.js (lightweight client-side interactivity).
*   **Rationale:** Provides the most stable, SEO-friendly, and maintainable foundation that is 100% compatible with traditional Linux shared hosting without requiring background Node.js processes.

## Laravel Directory Responsibilities
*   `app/Http/Controllers/`: Request handling, validation coordination, and view rendering.
*   `app/Models/`: Eloquent ORM classes, relationships, and data access.
*   `app/Services/`: **(Custom)** Business logic (e.g., `LeadManagementService`, `ReferenceGeneratorService`). Keeps controllers thin and testable.
*   `app/Http/Requests/`: Form request validation rules.
*   `resources/views/`: Blade templates grouped by feature (e.g., `public/`, `admin/`, `components/`).
*   `routes/web.php`: All application routing (API routes not used to minimize surface area since there's no SPA).

## Routing Strategy
*   **Public Routes:** Root-level routes (`/`, `/services/*`, `/start`). Cacheable where possible.
*   **Admin Routes:** Grouped under `/admin/*` prefix. Protected by `auth` and `admin` middleware.

## Controller Responsibilities
*   Controllers are responsible purely for HTTP request lifecycle: receiving the request, passing data to the Service layer, handling the response (redirect or view).
*   Controllers must NOT contain complex business logic (e.g., reference number generation).

## Business Service Responsibilities
*   **`LeadService`:** Handles branching logic for saving specific request types (Printing vs. Training vs. Software) and linking them to a parent `Lead`.
*   **`ReferenceGeneratorService`:** Generates guaranteed-unique, human-readable reference IDs (e.g., `SYN-PRN-2310-001`).

## Validation Strategy
*   **Client-Side:** HTML5 required attributes and Alpine.js for dynamic form visibility/basic constraints.
*   **Server-Side (Primary):** Laravel Form Requests (`app/Http/Requests`). Strict rule definitions. Validation failures redirect back with errors and old input.

## Authentication Strategy
*   Laravel's native session-based authentication.
*   Only administrators will have accounts. No public user registration is permitted to reduce security surface area.

## Authorization Strategy
*   Simple Role-Based Access Control (RBAC). Since only admins log in, a middleware checking `is_admin` on the `User` model is sufficient.

## File Storage Strategy
*   **Public Assets:** Stored in `public/` (images, css, js).
*   **User Uploads (Quotes):** Stored in `storage/app/private/uploads`. Files must NEVER be stored in the public document root to prevent arbitrary code execution (e.g., uploaded `.php` files). Admins will stream files via a protected `/admin/download/{file}` route.

## Email Strategy
*   Laravel Mailables sending via SMTP.
*   Queues will be configured to run synchronously (`QUEUE_CONNECTION=sync`) as shared hosting often prevents persistent queue workers, unless a cron-based `queue:work --stop-when-empty` is reliably supported.

## Error Handling Strategy
*   Generic HTTP error pages (404, 500) styled to match the brand.
*   Detailed exception traces disabled in production (`APP_DEBUG=false`).
*   Errors logged securely to `storage/logs/laravel.log`.

## Rate Limiting Strategy
*   Global web throttle: 60 requests per minute.
*   Form submissions (`/start`): 5 requests per minute per IP to prevent spam.
*   Admin Login: 5 attempts per minute per IP to prevent brute-force.

## SEO Architecture
*   Dynamic meta tags injected via a base Blade layout component (`<x-layout.app>`).
*   Title, description, and OpenGraph tags passed from controllers.
*   `sitemap.xml` and `robots.txt` served statically or dynamically based on content freshness.

## Shared Hosting Deployment Architecture
*   **Structure Separation:** The Laravel core files (`app`, `storage`, `vendor`, etc.) will sit *above* the `public_html` directory for security. Only the contents of the Laravel `public` directory will be placed inside `public_html`.
*   **Symlinking:** If terminal access is permitted, `public_html/storage` will symlink to `../storage/app/public`. If not, assets will be stored directly in a mapped public folder.
