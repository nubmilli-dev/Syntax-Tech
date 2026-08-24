# DESIGN SYSTEM: SYNTAX TECHNOLOGY

## 1. Brand Color System
The color system communicates technical precision, premium service, and creative energy.

*   **Primary (Technical & Trust):**
    *   `primary-900`: `#0F172A` (Deep Slate - used for primary text, deep backgrounds, footer)
    *   `primary-600`: `#334155` (Slate - secondary text, muted UI elements)
*   **Secondary (Creative & Energy):**
    *   `secondary-500`: `#F59E0B` (Amber - primary call-to-action buttons, high-impact highlights)
    *   `secondary-600`: `#D97706` (Dark Amber - hover states for CTAs)
*   **Accent (Digital Precision):**
    *   `accent-500`: `#06B6D4` (Cyan - subtle tech accents, active states, digital motifs)
*   **Background & Surface (Clean & Professional):**
    *   `background`: `#FAFAFA` (Off-white - main page background to reduce eye strain)
    *   `surface`: `#FFFFFF` (Pure white - cards, modals, form fields)
*   **Semantic:**
    *   `success`: `#10B981` (Emerald)
    *   `warning`: `#F59E0B` (Amber)
    *   `error`: `#EF4444` (Red)
    *   `border`: `#E2E8F0` (Slate-200)

## 2. Typography
A premium two-font strategy balancing geometric precision with absolute legibility.

*   **Headings:** `Plus Jakarta Sans`, sans-serif. Used for its precise, modern, and industrial geometry.
    *   H1: `text-5xl` (48px), `font-bold`, `tracking-tight`, `leading-tight`
    *   H2: `text-4xl` (36px), `font-bold`, `tracking-tight`, `leading-tight`
    *   H3: `text-2xl` (24px), `font-semibold`, `tracking-tight`
    *   H4: `text-xl` (20px), `font-semibold`
*   **Body:** `Inter`, sans-serif. Used for its unparalleled readability in UI and long-form text.
    *   Body Large: `text-lg` (18px), `leading-relaxed`
    *   Body Base: `text-base` (16px), `leading-relaxed`
    *   Body Small: `text-sm` (14px), `leading-normal`

## 3. Spacing & Layout
A mathematical approach to whitespace to avoid clutter and establish a premium feel.

*   **Grid:** 12-column fluid grid.
*   **Container:** Max-width `max-w-7xl` (1280px) centered (`mx-auto`).
*   **Section Spacing (Vertical):**
    *   Standard Section: `py-24` (96px) desktop, `py-16` (64px) mobile.
    *   Tight Section: `py-12` (48px) desktop, `py-8` (32px) mobile.
*   **Component Padding:**
    *   Standard Card: `p-6` (24px) or `p-8` (32px).
    *   Buttons: `px-6 py-3` for standard, `px-4 py-2` for small.

## 4. Component Primitives
*   **Buttons:**
    *   *Primary:* Background Secondary (Amber), Text White, rounded-md, font-semibold. (e.g., "Start a Project")
    *   *Secondary:* Background Primary-900 (Slate), Text White, rounded-md, font-semibold.
    *   *Outline:* Transparent background, Border Primary-900, Text Primary-900.
*   **Cards:**
    *   Background Surface (White), Border `border-slate-200`, slight shadow `shadow-sm`, rounded corners `rounded-xl`. No excessive drop-shadows or glassmorphism.
*   **Forms (Inputs, Selects, Textareas):**
    *   Background Surface, Border `border-slate-300`, Text `primary-900`.
    *   Focus state: `focus:ring-2 focus:ring-accent-500 focus:border-accent-500 focus:outline-none`.
    *   Labels: `text-sm font-semibold text-primary-600 mb-1 block`.
*   **Badges/Tags:**
    *   Rounded-full, `px-2.5 py-0.5`, `text-xs font-medium`. Background and text colors based on semantic meaning (e.g., New = Green, Pending = Amber).

## 5. UX System & Interactions
*   **Hover States:** Subtle transformations. Buttons shift background color slightly (e.g., `hover:bg-secondary-600`). Cards may elevate slightly `hover:shadow-md hover:-translate-y-0.5` with a `transition-all duration-200`.
*   **Focus States:** Explicit and accessible. All interactive elements must have a visible focus ring (using the Accent color) for keyboard navigation.
*   **Disabled States:** Opacity 50% (`opacity-50`), `cursor-not-allowed`, removed hover effects.
*   **Motion Rules:** Purposeful animation only. No decorative bouncing or infinite loops.
    *   Page transitions: Simple fade-in.
    *   Dropdowns/Modals: Fade-in and slight slide-up (`translate-y-2` to `translate-y-0`).
*   **Validation Feedback:**
    *   Inline errors appear below the input field in `text-error` (Red).
    *   Input border turns Red (`border-error`).
    *   Success states (if applicable) use a green checkmark icon.

## 6. Anti-Slop Guidelines
*   NO gradient text.
*   NO overlapping translucent blobs in the background.
*   NO borders that exist on only one side of a card unless acting as a strict semantic status indicator.
*   NO nesting of multiple bordered cards inside other bordered cards.
*   Use negative space instead of lines to separate content where possible.
