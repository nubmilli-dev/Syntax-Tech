# SEO Audit

## Verification Results

*   **Titles**: Verified. The `app.blade.php` layout accepts a dynamic `$title` property with a default of 'Syntax Technology | Creative, Skills and Digital Solutions'.
*   **Meta Descriptions**: Verified. The layout accepts a dynamic `$description` property describing the core business (Print, Learn, Build) with relevant Ethiopian context.
*   **Canonical URLs**: Verified. `url()->current()` is generated in the `<head>`.
*   **Open Graph Metadata**: Verified. `og:title`, `og:description`, `og:type` and an optional `og:image` are included.
*   **Sitemap**: Created `sitemap.xml` mapping the primary high-value lead conversion pages.
*   **Robots**: Created `robots.txt` allowing all crawlers and pointing to the `sitemap.xml`.
*   **Semantic Structure**: Verified. The application utilizes proper `<header>`, `<main>`, `<footer>`, `<nav>`, and `<section>` elements. 
*   **Heading Hierarchy**: Verified. `home.blade.php` properly flows from an `<h1>` hero to `<h2>` sections and `<h3>`/`<h4>` sub-components without skipping levels.
*   **Structured Data**: *Not implemented at this phase.* Business address, organization schema, and course schema can be added when exact physical addresses and course curricula are finalized.

## Limitations
- Dynamic meta descriptions/titles for dynamically generated content (like individual courses or future blog posts) require programmatic overrides from their respective Controllers. Currently supported via component props.
- No `lang` translations present yet (English only).
