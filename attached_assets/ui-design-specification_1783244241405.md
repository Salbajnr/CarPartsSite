# UI Design Specification: Car Parts Marketplace

Give this to your AI agent alongside the build prompt and strict instructions. It describes each page in detail so the agent can implement (or improve on) the reference design instead of guessing.

---

## Global Design System

**Color palette**
- Primary brand color: one strong accent (e.g., deep blue or green) used for primary CTAs ("Place Ad," "Contact Seller," active nav states)
- Neutral grays for text hierarchy: near-black for headings, mid-gray for metadata (location, time posted), light-gray for borders/dividers
- Success green for "In stock"/"Verified," amber/orange for "Featured/Spotlight," red reserved only for errors/warnings
- White/off-white card backgrounds on a very light gray page background (so cards visibly "lift" off the page)

**Typography**
- One sans-serif family throughout (e.g., Inter, or system font stack)
- Clear scale: page titles ~28-32px bold, section headers ~20px semibold, card titles ~16px semibold, body/metadata ~14px regular, fine print ~12px
- Prices always bold and visually the heaviest element on a listing card

**Spacing & shape**
- Consistent 8px spacing scale
- Cards: rounded corners (8-12px radius), subtle border or soft shadow, slightly stronger shadow on hover
- Consistent gutter/padding across grid (16-24px between cards)

**Header (persistent on every page)**
- Left: logo (links home)
- Center-left: primary nav links (Buy, Sell, Dealerships, Blog/Research — keep minimal, 3-4 max)
- Center: search bar with placeholder text like "Search car parts, e.g. 'BMW E46 headlight'"
- Right: "Place Ad" button (filled, primary color, always visible — this is the #1 conversion action) then Login/Signup or Avatar dropdown if logged in
- On scroll, header becomes sticky/condensed (shrinks height, keeps search + Place Ad visible)

**Footer (persistent)**
- 4-column link layout: Explore (categories), Support (Help, Contact, Safety Tips), Company (About, Careers, Blog), Legal (Terms, Privacy)
- Bottom bar: copyright, social icons, app store badges if applicable

**Mobile nav**
- Header collapses to: hamburger/logo/search-icon/Place-Ad-icon
- Fixed bottom tab bar: Home, Search, Sell (raised/circular button, visually dominant), Messages, Account

---

## Page 1: Browse/Listing Page (`/car-parts`)

**Top section**
- Breadcrumb: `Home > Car Parts` (small gray text, top-left, above everything)
- Page title: "Car Parts For Sale in [Region]" + subtext with live result count: "2,406 results"
- Sort dropdown, right-aligned on the same row as the result count: options like Best Match / Newest First / Price: Low to High / Price: High to Low

**Layout: two columns on desktop (sidebar + grid), single column on mobile**

**Left sidebar (desktop only, ~25% width, sticky while scrolling)**
- "Filters" header with a "Clear all" text link
- Collapsible filter groups (accordion style), each showing a few options by default with "Show more":
  - Category (checkboxes: Engine Parts, Brakes, Body Parts, Electronics, Wheels & Tyres, Interior, etc.)
  - Make / Model (searchable dropdown, cascading — Model list depends on Make selected)
  - Location (county multi-select or map-radius picker)
  - Price range (min/max input fields + a slider)
  - Condition (New / Used radio or checkboxes)
  - Seller type (Private Seller / Dealer)
  - Toggle switches: "Warranty included," "Delivery available"
- Filters apply live (no separate "Apply" button needed) with a subtle loading state on the grid while results update
- On mobile: this whole sidebar becomes a "Filters" button that opens a full-screen modal/drawer with the same content, plus a fixed "Show X results" button at the bottom

**Right side: Results grid**
- Responsive grid: 1 column mobile, 2 columns tablet, 3-4 columns desktop
- Occasional visually distinct "Featured/Spotlight" card every 6-8 items — same card shape but with a colored top border or ribbon badge and slightly elevated shadow, clearly marked "Featured" (not disguised as organic)

**Individual listing card anatomy (this is the most important component — get it right):**
1. Image area (top, ~4:3 or 1:1 ratio): main photo, with a small "1/7" photo-count pill bottom-right of the image if multiple photos exist, and a heart/favorite icon top-right (fills in when saved)
2. Below image, left-aligned text block:
   - Title (1-2 lines, truncate with ellipsis if longer, semibold)
   - Location + relative time on one line, gray, small text: "Drogheda, Louth · 3 hours ago"
3. Price row: large bold current price; if discounted, show original price with strikethrough in gray directly before/after it
4. Seller row (bottom of card): small avatar/icon or dealer logo, seller/dealer name, seller-type pill badge (color-coded: gray for Private Seller, blue for Independent Dealership, gold/green for Trusted/Franchise Dealership), star rating with number of reviews next to it
5. Optional tag row: small pill badges for "Warranty," "Delivery," "New" — only show what applies, don't leave empty space

**Bottom of grid**
- Numbered pagination control, centered, with "Showing 1-30 of 2,406" text above it
- No infinite scroll — this keeps performance predictable and lets users bookmark a page

**Empty state:** icon/illustration + "No parts match your filters" + "Clear filters" button

---

## Page 2: Listing Detail Page (`/car-parts/{slug}`)

**Layout: two columns on desktop (left ~65% media+details, right ~35% seller card+actions), stacked on mobile with seller card appearing right after the price**

**Left column**
- Breadcrumb: `Home > Car Parts > [Category] > [Listing Title]`
- Image gallery: large main image, thumbnail strip below (or beside, on desktop), click-to-zoom/lightbox on click, swipeable on mobile
- Title (large, bold) directly below gallery
- Price (very large, bold) + original price strikethrough if applicable
- Key facts row as small labeled chips: Condition, Category, Part Number (if provided), Posted date
- "Compatible with" section: make/model/year range shown as a clean table or tag list
- Full description (preserve line breaks, no truncation)
- Map or plain text location (town/county — never exact address for private sellers, for safety/privacy)
- Related/similar listings carousel at the very bottom (reuse the listing card component)

**Right column (sticky on scroll, desktop)**
- Seller card: avatar/logo, name, seller-type badge, star rating + review count, "Member since [date]," link "View all ads from this seller"
- Primary action button: "Contact Seller" (opens a message form modal, or reveals phone number on click for phone-based contact — don't show phone number by default, gate it behind a click to reduce scraping)
- Secondary actions below: "Save/Favorite" (heart icon + text), "Share," "Report this ad" (small, low-emphasis text link)
- Safety tips box (small, muted style): brief reminders like "Never send money before seeing the item"

---

## Page 3: Dealer/Seller Storefront (`/dealer/{slug}`)

**Header/banner section**
- Full-width or contained banner image (optional), dealer logo (circular or square, overlapping banner bottom edge like a profile page), business name (large bold), seller-type badge, star rating summary, "Total Stock: X ads"
- Contact info block: phone (click to reveal), address, opening hours table (collapsed to "Open now"/"Closed" with expand option)

**Body**
- Horizontal category filter tabs (All / Car Parts / Breaking & Repairables / etc.) to filter this dealer's own listings
- Grid of their listings using the same listing card component as the browse page — consistency here matters, don't create a different card style
- Pagination or "Load more" at the bottom

---

## Page 4: Post-a-Listing Flow (`/sell`)

**Overall pattern:** multi-step wizard, one screen at a time (not one giant scrolling form) — reduces perceived effort and abandonment.

**Top of every step:** progress indicator (numbered steps or a progress bar), e.g. "Step 2 of 6," with step labels visible on desktop, condensed to just the bar on mobile.

- **Step 1 – Category:** large tappable category tiles with icons (Engine, Brakes, Body, Electronics, Wheels & Tyres, Interior, Other), single-select
- **Step 2 – Vehicle compatibility:** Make dropdown → Model dropdown (cascading) → Year range (two dropdowns or a range slider); "Add another vehicle" link for multi-fit parts
- **Step 3 – Part details:** Title input (with live character count), Description textarea (with placeholder guidance text like "Include condition, part number, reason for selling"), Condition toggle (New/Used), Price input with currency symbol locked, optional "Price on request" toggle
- **Step 4 – Photos:** drag-and-drop upload zone with a dashed border, thumbnail previews in a reorderable grid, first photo auto-marked "Cover" with a small badge (draggable to change), minimum-1-photo validation shown inline, not just on submit
- **Step 5 – Location & delivery:** county dropdown, town text input, toggle switches for "Delivery available" / "Warranty included" (reveal a short text field for warranty length if toggled on)
- **Step 6 – Review & publish:** full preview of the listing card + detail view exactly as buyers will see it, "Save as Draft" (secondary button) and "Publish Ad" (primary button) side by side

**Persistent elements across all steps:** Back button (top-left), Next/Continue button (bottom-right, disabled until required fields are valid), autosave indicator ("Draft saved" subtle text) so users don't lose progress if they navigate away.

---

## Page 5: User Dashboard (`/account`)

**Layout:** left-side vertical nav (My Ads, Saved Listings, Messages, Reviews, Settings), main content area on the right. Collapses to a horizontal scrollable tab bar on mobile.

**My Ads tab**
- Status filter tabs: All / Active / Draft / Sold / Expired
- List view (not grid) — each row: small thumbnail, title, price, status pill (color-coded: green Active, gray Draft, blue Sold, red Expired), view count, and an actions menu (Edit, Mark as Sold, Boost/Feature, Delete) via a kebab/three-dot icon
- "Post New Ad" button top-right, always visible

**Saved Listings tab:** same card grid as the browse page, plus an "Unsave" action on hover/tap.

**Messages tab:** classic inbox layout — conversation list on the left (avatar, name, listing thumbnail, last message preview, unread indicator dot), open conversation thread on the right (or full-screen on mobile).

---

## Page 6: Admin Panel (`/admin`)

- Use a standard admin dashboard layout (left sidebar nav: Dashboard, Listings, Users, Categories, Reports, Settings; top bar with admin profile)
- Dashboard home: key metric cards (Total Listings, New Today, Active Users, Pending Reports) + a simple line chart of listings-per-day
- Listings table: sortable/filterable table with bulk actions (approve, remove, feature), status column color-coded
- Reports table: reported ad, reason, reporter, action buttons (Dismiss / Remove Listing / Ban User)

---

## Interaction & Motion Details (small things that make it feel "professional")

- Buttons: subtle scale or brightness change on hover/press, never an abrupt color snap
- Cards: soft shadow-lift on hover (desktop only — no hover states needed on touch)
- Skeleton loaders (gray animated placeholder blocks) while listings/images load — never a blank white flash
- Toast notifications (top-right, auto-dismiss) for actions like "Ad published," "Added to favorites," "Message sent"
- Form validation errors appear inline, next to the field, in real time on blur — not only after submit
- Image lightbox with smooth fade/zoom transition, keyboard arrow navigation, and click-outside-to-close

---

## Instruction to give the agent alongside this doc

"Implement every page above as its own Blade view with the shared component library (listing-card, seller-badge, star-rating, filter-sidebar, pagination, toast) built first and reused everywhere — never duplicate the listing card markup across pages. Where this spec is vague, make a reasonable professional choice and note the assumption in your milestone report rather than asking me, but do not deviate from the explicit structural rules (two-column layout, sticky sidebar/seller card, step-based sell flow, list-view for My Ads)."
