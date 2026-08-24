# PROJECT SPECIFICATION

## Business Objectives
* Position Syntax Technology as a premium, unified technology and creative solutions company.
* Serve as a primary conversion platform for three core business engines: Printing & Advertising, Computer Training, and Software Solutions.
* Reduce pre-consultation friction by capturing structured business needs.
* Provide an organized administration system for managing inbound leads.
* Establish trust and demonstrate technical competence through real case studies and a professional aesthetic.

## Primary Users
1. **Prospective Clients (Printing & Advertising):** Businesses needing visual, branding, and print materials.
2. **Prospective Students (Training):** Individuals or organizations seeking computer skills and certifications.
3. **Prospective Clients (Software):** Businesses needing custom digital solutions or websites.
4. **Administrators:** Syntax Technology staff managing leads, content, and portfolios.

## User Journeys
1. **Printing Customer Flow:**
   * Lands on Home or Printing page.
   * Views portfolio/services.
   * Clicks "Start a Project".
   * Selects "Printing and Advertising".
   * Fills out requirements (product, size, quantity, deadline, uploads file if needed).
   * Submits and receives a confirmation reference number.
2. **Training Applicant Flow:**
   * Lands on Home or Training page.
   * Browses courses and available batches.
   * Clicks "Register" or "Start a Project" -> "Computer Training".
   * Provides details (course, schedule, individual/organization).
   * Submits and receives a confirmation reference number.
3. **Software Consultation Prospect Flow:**
   * Lands on Home or Software Solutions page.
   * Reads case studies and solution overviews.
   * Clicks "Start a Project" -> "Software Solutions".
   * Describes organization, problem, desired outcome, timeline.
   * Submits and receives a confirmation reference number.
4. **Website Administrator Flow:**
   * Logs into the `/admin` portal securely.
   * Views dashboard summarizing new leads.
   * Manages status of leads (New, Contacted, Qualified, Proposal, Won, Lost).
   * Manages portfolio items, courses, batches, and testimonials.

## Sitemap
* `/` - Home
* `/services/printing` - Printing and Advertising
* `/services/training` - Computer Training
* `/services/software` - Software Solutions
* `/portfolio` - Work / Portfolio
* `/about` - About Syntax
* `/insights` - Insights
* `/contact` - Contact (General)
* `/start` - Start a Project (Core Conversion Flow)
* `/admin` - Administration Dashboard (Protected)

## Page Responsibilities
* **Home:** Route users quickly to their relevant pillar (Print, Learn, Build). Build initial trust.
* **Service Pages:** Detail offerings, show proof of work, clear CTA to `/start`.
* **Start a Project:** Adaptive dynamic form to capture structured lead data.
* **Portfolio/Work:** Showcase past projects with high-quality imagery and results.
* **Admin Dashboard:** Centralize lead management and content updates (CRUD operations).

## Conversion Goals
* Generate Printing and Advertising quotation requests.
* Generate Training registrations.
* Generate Software consultation requests.

## Functional Requirements
* **Dynamic Lead Form:** A single entry point (`/start`) that branches based on the selected pillar.
* **Reference Generator:** Generate human-readable reference codes (e.g., `PRN-202310-001`) upon form submission.
* **Admin Lead Pipeline:** A Kanban-style or status-driven list for tracking leads from "New" to "Won/Lost".
* **Content Management:** Admins can add/edit training courses, batches, portfolio items, and insights.
* **File Uploads:** Secure handling of client files for printing quotes.
* **Authentication:** Secure login for administrators.

## Non-Functional Requirements
* **Design System:** Premium Ethiopian Digital Industrial (modern editorial, precise, strong typography). No AI-slop, gradients, or excessive glassmorphism.
* **Mobile-First:** Fully responsive, prioritizing mobile usability, touch targets >= 44px.
* **Resilience:** Graceful degradation, support for low-bandwidth environments.
* **Localization Readiness:** English-first architecture, built cleanly to support Amharic later (UTF-8, translatable strings).

## Hosting Constraints
* Must be deployable to standard Ethio telecom Linux shared hosting.
* **Target Architecture:** PHP, Laravel, MySQL, Blade, Tailwind CSS, Alpine.js.
* **No persistent Node.js processes** required in production.

## Security Requirements
* CSRF protection on all forms.
* Secure authentication and session management.
* Strict input validation and sanitization (both client and server).
* Secure file upload handling (restrict file types, validate headers, store securely outside public root).
* Rate limiting on form submissions to prevent spam.
* Prevent database credentials or sensitive config from being exposed.

## SEO Requirements
* Semantic HTML5 markup.
* Unique `<title>` and `<meta description>` per page.
* Canonical URLs.
* Open Graph metadata.
* `robots.txt` and `sitemap.xml` generation.
* Clean, human-readable routing.

## Accessibility Requirements
* WCAG 2.1 AA compliance target.
* Keyboard navigability (clear focus states).
* Accessible forms (labels, clear error states, aria attributes).
* Sufficient color contrast.

## Performance Requirements
* Fast initial page load (server-rendered Blade templates).
* Optimized and lazy-loaded imagery.
* Minimal JavaScript (Alpine.js only where needed).
* Efficient CSS (Tailwind JIT compiled).

## Administration Requirements
* Dashboard overview.
* Lead management pipeline.
* Content management for Portfolio, Training, Insights.
* Website settings configuration.

## Explicit Out-of-Scope Items
* Multi-language translations (Amharic) in this phase.
* Enterprise ERP features (invoicing, deep accounting).
* Complex microservices or Docker-based production infrastructure.
* Real-time chat widgets.
