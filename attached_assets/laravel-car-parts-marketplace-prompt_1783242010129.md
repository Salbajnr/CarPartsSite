# Build Prompt: Laravel Car Parts Marketplace

Copy everything below into your AI coding agent (Claude Code, Cursor, etc.)

---

## Project Overview

Build a professional, production-grade **car parts marketplace web application** using the **Laravel framework** (latest LTS version), inspired by DoneDeal.ie's Car Parts section. The site connects private sellers and dealerships with buyers searching for new/used car parts. Prioritize clean UI/UX, fast search/filtering, trust signals, and mobile responsiveness.

## Tech Stack

- **Backend:** Laravel 11+ (PHP 8.2+)
- **Frontend:** Blade + Alpine.js + Tailwind CSS (or Livewire/Volt if you prefer reactive components without a separate SPA build)
- **Database:** MySQL/PostgreSQL
- **Search/Filtering:** Laravel Scout (with Meilisearch or database driver) for fast full-text search and faceted filters
- **Image handling:** Laravel media library (spatie/laravel-medialibrary) with image optimization/thumbnails
- **Auth:** Laravel Breeze or Jetstream for user auth (email/password + optional social login)

## Core Features

### 1. Public listing/browse page (`/car-parts`)
- Grid of listing cards showing: thumbnail image, title, price (with optional strikethrough "was" price), location (town/county), time posted (relative, e.g. "2 hours ago"), seller name + type badge (Private Seller / Independent Dealership / Trusted Dealership / Franchise Dealer), star rating + review count, photo count indicator, and tags (e.g. "Warranty," "Delivery Available").
- Result count and sort dropdown ("Best Match," "Newest," "Price Low-High," "Price High-Low") above the grid.
- Left sidebar filters: Category/part type, Make, Model, Location (county), Price range slider, Seller type, Condition (New/Used), "With Warranty," "With Delivery." Filters should update results without full page reload (Livewire or AJAX).
- "Featured"/"Spotlight" listings visually distinguished (border/badge) and injected periodically into the grid — build this as a paid-placement flag on the listing model.
- Pagination (numbered, not infinite scroll) with "Showing X–Y of Z results."
- Fully responsive: sidebar collapses into a "Filters" modal/drawer on mobile.

### 2. Listing detail page (`/car-parts/{slug}-{id}`)
- Image gallery/carousel with thumbnail strip.
- Title, price, condition, category, make/model/year compatibility fields.
- Seller info card: name, type badge, rating, member since, "View all ads from this seller" link, contact button (reveal phone / message form).
- Description, specs table (part number, condition, warranty length).
- "Report this ad" and "Share" actions.
- Related/similar listings section at bottom.

### 3. Seller/dealer storefront page (`/dealer/{slug}`)
- Dealer banner/logo, business name, type badge, total active listings count, rating summary.
- Grid of all their listings (reuse listing card component), filterable by category.
- Contact info (address, phone, opening hours).

### 4. Post-a-listing flow (`/sell` or `/place-ad`)
- Multi-step form: Category selection → Vehicle compatibility (make/model/year) → Part details (title, description, condition, price) → Photo upload (drag-drop, multiple images, reorder, set cover image) → Location → Contact preferences → Review & publish.
- Save-as-draft capability.
- Basic content moderation hooks (flag banned words, require min. 1 photo).

### 5. User dashboard (`/account`)
- My Ads (active/expired/draft) with edit, mark-as-sold, delete, and "boost/feature this ad" actions.
- Saved/favorited listings.
- Messages/inbox between buyers and sellers.
- Profile & seller-type settings (Private / Dealer application).

### 6. Search
- Global search bar in header (autocomplete suggestions for part names, makes, models).
- Search results page reusing the listing grid component with query highlighted.

### 7. Admin panel (`/admin`, use Filament PHP)
- Manage categories, users, listings (approve/reject/remove), reported ads, featured/spotlight placements, and site-wide settings.

## Data Model (minimum)

- `users` (name, email, password, seller_type: private|dealer|franchise, rating_avg, rating_count, is_verified)
- `dealers` (user_id, business_name, slug, logo, description, address, phone, opening_hours)
- `categories` (name, slug, parent_id — for nested part categories: Engine, Brakes, Body Parts, Electronics, etc.)
- `vehicle_makes` / `vehicle_models` (for compatibility filters)
- `listings` (user_id, category_id, title, slug, description, price, original_price, condition: new|used, is_featured, status: active|sold|expired|draft, county, town, has_warranty, has_delivery, views_count, published_at)
- `listing_images` (listing_id, path, sort_order, is_cover)
- `listing_vehicle_compatibility` (listing_id, make_id, model_id, year_from, year_to)
- `favorites` (user_id, listing_id)
- `reviews` (reviewer_id, seller_id, rating, comment)
- `messages` (sender_id, receiver_id, listing_id, body, read_at)
- `reports` (listing_id, reporter_id, reason)

## Design & UX Requirements

- Clean, modern, trustworthy aesthetic — generous whitespace, clear price hierarchy, high-contrast CTAs (e.g., a brand accent color for "Place Ad" / "Contact Seller" buttons).
- Card-based design system: consistent border-radius, subtle shadow on hover, skeleton loaders while content fetches.
- Trust signals surfaced prominently: seller type badges, star ratings, verified/warranty tags — style these as small colored pills.
- Sticky header nav with logo, Buy/Sell links, search bar, and auth state (Login or Avatar+Dropdown).
- Mobile-first: bottom nav bar on mobile for Home/Search/Sell/Messages/Account.
- Use skeleton loading states and empty states (e.g., "No parts match your filters — try widening your search").
- Accessible: proper alt text, keyboard-navigable filters, sufficient color contrast (WCAG AA).

## Non-functional Requirements

- SEO: server-rendered Blade pages with proper meta tags, Open Graph tags, canonical URLs, and slug-based URLs (`/car-parts/bmw-e46-turbo-charger-12345`).
- Performance: eager-load relationships to avoid N+1 queries, cache category/filter option lists, optimize/lazy-load images (WebP + responsive `srcset`).
- Image storage on S3-compatible storage (configurable via `.env`), not local disk, for production readiness.
- Rate-limit listing creation and messaging to prevent spam/abuse.
- Write feature tests (Pest or PHPUnit) for: listing creation, filtering/search, favoriting, messaging, and admin moderation actions.

## Deliverable Instructions for the Agent

1. Scaffold the Laravel project with the packages above installed and configured.
2. Build migrations + models + factories/seeders (seed ~50 realistic dummy listings across multiple categories so the UI can be reviewed with real-looking data).
3. Build the Blade/Tailwind component library first (listing card, filter sidebar, seller badge, star rating, pagination) as reusable partials/Blade components before wiring up pages.
4. Implement pages in this order: browse/listing page → listing detail page → auth + post-a-listing flow → dashboard → dealer storefront → admin panel.
5. After each major feature, run and fix tests before moving to the next.
6. At the end, provide a summary of what was built, any assumptions made, and a list of suggested next steps (payments for featured ads, SMS/email notifications, etc.).

---

**Note:** clarify with me before starting if you want a monolith Blade+Livewire app (simpler, faster to ship) vs. a Laravel API + separate frontend (Vue/React/Inertia) — I'd recommend **Laravel + Livewire/Volt + Tailwind** for a solo-maintained marketplace like this, since it avoids managing a separate SPA build pipeline while still giving reactive filtering/search.
