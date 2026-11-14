# HDS Hyderabad (Home Delivery Services Hyderabad)

[![Tests](https://img.shields.io/badge/PHPUnit-102%20passed-brightgreen.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13.x-red.svg)]()
[![PHP](https://img.shields.io/badge/PHP-8.4-blue.svg)]()
[![Tailwind](https://img.shields.io/badge/TailwindCSS-v3-38bdf8.svg)]()

> **"Anything from any shop, delivered to your door."**  
> A fast, responsive, trustworthy web application and dispatch portal for Hyderabad's on-demand local delivery service. Customers can request purchases from any shop, supermarket, bakery, or pharmacy, or dispatch urgent parcels across town, while riders fulfill doorstep deliveries.

- **Reference Facebook Page:** [https://www.facebook.com/homedeliveryserviceshyderabad](https://www.facebook.com/homedeliveryserviceshyderabad)
- **Standard Operating Hours:** Daily 9:00 AM – 10:30 PM (with Friday midday prayer break)

---

## Brand Palette & Design System

- **Sky Blue (Primary):** `#0ea5e9` / `#0284c7` (Brand header, banners, buttons, accents)
- **Signal Yellow (Accent):** `#ffc21a` (Primary action CTAs, highlight badges, slider indicator)
- **Dark Slate / Navy:** `#0f172a` / `#1e293b` (Headings, dark cards, footer, admin shell)
- **Crisp Sky White / Tint:** `#f0f9ff` / `#f8fafc` (Backgrounds, delivery slip card)
- **Typography:** **Archivo** (headings) & **Mulish** (body) loaded via Bunny Fonts (privacy-friendly Google Fonts mirror).

---

## Quick Setup Instructions

Follow these steps to run the application locally:

### 1. Clone the repository & enter directory
```bash
git clone <repository-url>
cd hds-hyderabad
git checkout dev
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Set up the environment file
```bash
cp .env.example .env
php artisan key:generate
```

Configure your MySQL database in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hds-hyderabad
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ **SECURITY NOTICE:**  
> The seed credentials are read from `.env` (`ADMIN_PASSWORD`). **Always change `ADMIN_PASSWORD` in your `.env` before deploying to staging or production!**

### 4. Run database migrations & seed demo data
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```
This sets up the schema, links public asset storage, and seeds:
- 1 Administrator account
- 3 Core Delivery Services
- 4 Customer Testimonials (tagged with `Sample:` badges)
- 10 Realistic Hyderabad demo orders (Pending, Confirmed, Delivered, Cancelled)
- 3 Shop Categories (Mobiles, Mobile Accessories, Grocery & Essentials)
- 12 Demo Products with generic sample names and prices

### 5. Install & compile frontend assets
```bash
npm install
npm run build
# OR for live hot-reloading:
npm run dev
```

### 6. Start the development server
```bash
php artisan serve
```
The application will be running at: **[http://localhost:8000](http://localhost:8000)**

---

## Seeded Admin Login Credentials

| Role | Email | Password | Access URL |
|---|---|---|---|
| **Administrator** | `admin@hdshyderabad.com` | `password` | [http://localhost:8000/login](http://localhost:8000/login) |

*Post-login automatically redirects to the admin operations dashboard at `/admin`.*

---

## Feature Tour

### Public Website
- **Shared Responsive Layout:** Clean sticky header with quick phone/WhatsApp contact links, mobile navigation drawer, and comprehensive footer.
- **Home Page Sections:**
  1. **Hero:** Brand headline, quick highlights (hours, cash on delivery), and action buttons.
  2. **Order Form (Delivery Slip):** Perforated dispatch slip styling with fields for customer name, phone, pickup shop, item description, and drop-off address.
  3. **Services Grid:** Dynamic cards loaded from database.
  4. **How It Works:** 3-step visual guide (Order → Pick Up → Handover).
  5. **Testimonials:** Verified sample reviews with 5-star ratings.
  6. **Contact & Hours:** Operating schedule, Friday break notice, and `"Map Coming Soon — Serving All Hyderabad City"` placeholder box.
- **Dedicated Public Pages:** `/about`, `/services`, `/contact`.

### Public Shop Catalog (`/shop`)
- **Browse-Only Architecture:** No cart, checkout, or online payments. Fast, lightweight browsing with direct WhatsApp conversion.
- **Category Navigation & Filtering:** Route `/shop` shows active categories as filter tabs with item counts, plus `/shop/category/{category:slug}` for deep-linked category views.
- **Product Detail View (`/shop/{product:slug}`):** High-res product thumbnail, category badge, description, price in PKR (or "Price on request" fallback), and in-stock / out-of-stock badge.
- **Direct WhatsApp Ordering:** Instant "Order on WhatsApp" button linking to `https://wa.me/{config('hds.whatsapp')}?text=...` with a prefilled greeting: `"Hello, I want to order: {name} ({price}). Please confirm availability and delivery charge."`.
- **Out-of-Stock Guard:** Out-of-stock items have their order button cleanly disabled and replaced with a prominent "Out of stock" warning.
- **Strict Active Visibility:** Both the product and its parent category must be active (`is_active = true`) to appear in public catalog listings, category filters, and detail pages. Inactive records immediately 404.

### Order Feature & Anti-Spam Security
- **Form Request Validation:** Custom `StoreOrderRequest` with Pakistani phone regex formatting.
- **Customer Consent:** Mandatory privacy consent checkbox linking to `/privacy-policy`, validated server-side.
- **Silent Honeypot Trap:** Hidden `website` field traps bots without saving spam records to MySQL, while seamlessly presenting the confirmation page.
- **Rate Limiting:** `throttle:10,1` on `POST /order` strictly limiting to 10 orders per minute to prevent flood attacks.
- **Session Flash Protection:** Order data is flashed to the session for the `/order/success` screen without exposing database IDs in query parameters or URLs.
- **WhatsApp Integration:** Automatically generates a prefilled `https://wa.me/...` link containing the order slip details so the customer can forward it directly to the rider coordinator.

### Production Hardening & Accessibility
- **Security Headers Middleware:** Automatically attaches `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, and `Referrer-Policy: strict-origin-when-cross-origin` to all responses.
- **Dynamic SEO & Robots Control:**
  - `GET /robots.txt`: Disallows `/admin` and `/login`, points search engines to `/sitemap.xml` strictly using `config('app.url')`.
  - `GET /sitemap.xml`: Generates an XML sitemap of all public pages, active categories, and active products belonging to active categories.
  - Guarded `LocalBusiness` JSON-LD & Open Graph metadata that only activates when published with verified business details on a production HTTPS domain.
- **Branded Error Pages:** Fully styled `403`, `404`, `419` (with "Refresh & Try Again" trigger), `500` (system error, database-independent), and `503` maintenance screens.
- **Hero Slider Accessibility:** WCAG 2.2 compliant carousel with `role="region"`, `role="group"`, `aria-roledescription`, reduced-motion media query check, keyboard arrow navigation, and an accessible Pause/Play toggle button.
- **Real Binary Favicon:** Valid 16x16 / 32x32 binary ICO icon (`favicon.ico`) with standard header bytes and SVG companion (`favicon.svg`).

### Admin Operations Desk (`/admin`)
- **Real-Time Operational Dashboard:**
  - Status counters for Pending, Confirmed, Delivered, and Cancelled orders with direct quick-filter links.
  - Period metrics computed in `Asia/Karachi` timezone: orders placed today, this week, and this month.
  - Real delivered revenue metric: total delivery charges earned strictly on delivered orders (labeled clearly as delivery charges, never gross sales).
  - Catalog overview counters: active products, shop categories, and active services.
  - 5 most recent orders with instant one-click view access.
- **Orders Management (`/admin/orders`):**
  - Formatted human-readable order references (e.g. `#HDS-000123`).
  - Search by customer name or mobile number.
  - Date range filters (`from` and `to` pickup dates) preserving query strings across pagination.
  - Status tab filtering (`all`, `pending`, `confirmed`, `delivered`, `cancelled`).
  - Order details view (`/admin/orders/{id}`) with dispatch controls to update order status and set agreed delivery charges in PKR.
  - Direct WhatsApp link prefilled with the order reference and customer details.
- **Site Settings & Content Management (`/admin/settings`):**
  - Centralized, cached key-value configuration (`settings` table) driving all copy and business details across the public site.
  - 7 categorized tabs: Business Info, Operating Hours, Homepage Highlights, How It Works (3 Steps), About Page & Promises, Services & Pricing, Footer & SEO.
  - Brand Logo Upload: validates file type (jpg, png, webp) and size (max 2 MB), stores to `public` disk, and deletes old files only after a successful save.
  - Pakistani phone & WhatsApp normalizer (converts `+92`, `0092`, and leading `0` into clean international 11–15 digit digits).
  - Public stat toggle: `show_completed_orders_stat` allows toggling the public completed deliveries metric on or off.
- **Testimonials Management (`/admin/testimonials`):**
  - Full CRUD management with customer name, optional role/neighborhood, rating selector (1 to 5 stars), testimonial quote, display sort order, and active toggle.
- **Services CRUD (`/admin/services`):** Create, update, toggle visibility, and delete services with sort ordering.
- **Categories CRUD (`/admin/categories`):** Manage catalog categories with name, image upload, sort order, and active toggle. Includes deletion protection that prevents deleting categories containing products.
- **Products CRUD (`/admin/products`):** Manage catalog inventory with category association, pricing, stock and active toggles, search by name, and category filter dropdown.
- **Secure File Storage:** Images uploaded through admin are validated (max 2 MB; jpg, png, webp), stored to `public` disk with original extension, and old image files are safely removed from disk upon successful replacement or model deletion.

---

## Automated Test Suite

Run the full PHPUnit test suite:
```bash
php artisan test
```
**Test coverage includes 102 automated tests across all critical workflows:**
- Public pages rendering (`PageTest`)
- Public dynamic settings integration, stat toggle, fallback monograms & escaping (`PublicDynamicViewsTest`)
- Settings helper, cache invalidation, and phone/WhatsApp normalization (`SettingHelperTest`)
- Admin settings update, tab validation, logo upload/replacement (`SettingsManagementTest`)
- Admin testimonial CRUD, ratings 1-5, and active filtering (`TestimonialManagementTest`)
- Real dashboard aggregates, period filters, and revenue calculation (`DashboardMetricsTest`)
- Admin order filtering, search, date range, status transitions & delivery charges (`OrderManagementTest`)
- Order submission, consent validation, honeypot, session flash, and 10/min rate limiting (`OrderSubmissionTest`)
- Admin authentication & redirects (`AuthenticationTest`)
- Admin service CRUD lifecycle (`ServiceManagementTest`)
- Public shop catalog, category filters, product details, WhatsApp links, and active guards (`ShopTest`)
- Admin category CRUD, validation, image upload/cleanup, and product deletion protection (`CategoryManagementTest`)
- Admin product CRUD, validation, category filtering, search, and stock toggles (`ProductManagementTest`)
- Security headers middleware (`SecurityHeadersTest`)
- Dynamic robots.txt and sitemap.xml (`SitemapAndRobotsTest`)
- Branded error pages and database outage handling (`ErrorPagesTest`)
- Hero carousel WCAG accessibility, reduced-motion, and play/pause controls (`SliderAccessibilityTest`)
- SEO metadata, Open Graph, and guarded LocalBusiness JSON-LD schema (`SeoMetaTest`)
- Binary favicon format and header validation (`FaviconTest`)

---

## Client Content & Placeholder Checklist

The following items are placeholders in this demo and need real client confirmation and verified assets prior to public launch (marked in code with `<!-- TODO -->` comments):

| Item | Current Demo State | Client Action Required |
|---|---|---|
| **Logo** | Text-based "HDS" badge or uploaded image | Provide official brand vector logo / emblem via Settings |
| **Hero Image** | Radial SVG geometric pattern | Provide high-res photo of Hyderabad delivery rider |
| **WhatsApp Helpline** | Placeholder `923001234567` | Configure active business WhatsApp number in Settings |
| **Phone Helpline** | `+92 300 1234567` | Configure active business phone number in Settings |
| **Office Address** | "Hyderabad, Sindh, Pakistan" | Provide physical office address for contact page |
| **Friday Prayer Hours** | Placeholder `9:00 AM – 12:30 PM, 2:30 PM – 10:30 PM` | Confirm exact Friday midday prayer break hours |
| **Friday Prayer Break Claim** | Seeded Friday note explaining midday break | Confirm official policy on Friday dispatch pauses |
| **Cash on Delivery Claim** | Seeded claim that customers pay upon handover | Confirm cash handling and accepted digital payment options |
| **Same-Day Speed Claim** | Seeded claim of 30–60 minute fulfillment | Confirm standard delivery SLA per Hyderabad zone |
| **Original Receipts Claim** | Seeded claim that riders provide store invoices with zero markup | Confirm invoicing policy and store receipt handling |
| **Pricing Explanation** | Notice that dispatch pre-agrees on delivery fares | Confirm standard distance/zone rate sheet and fee model |
| **Coverage Areas** | Seeded neutral placeholder listing Hyderabad zones | Confirm exact service boundaries and outer area coverage |
| **Shop Inventory** | 12 generic sample items & demo prices | Replace with actual products, real retail pricing & product photos |
| **Google Maps** | "Map Coming Soon" placeholder box | Provide verified Google Maps embed coordinates |
| **Testimonials** | Seeded sample reviews with `Sample:` badge | Replace with verified customer feedback via Testimonials admin |
| **About Page Narrative** | General local narrative | Confirm official company history and founder statement |

---

## Suggested Next Steps (Post-Demo Roadmap)

1. **Rider Management System:**
   - Dedicated `riders` table with phone, motorcycle registration, and active/offline status.
   - Assign specific riders to orders with rider delivery notifications.
2. **Automated Distance & Zone Pricing:**
   - Predefined delivery rates between major Hyderabad zones (e.g. Saddar to Qasimabad, Latifabad to Auto Bhan, Jamshoro runs).
3. **Delivery Gallery / Showcase:**
   - Customer photo feed of cakes, gifts, and food deliveries across Hyderabad.
4. **Transparent Rates Page:**
   - Published rate card for everyday delivery runs, heavy parcel fees, and midnight emergency surcharges.
5. **Customer Accounts & Order Tracking:**
   - Optional customer login to save favorite addresses and reorder with one click.
6. **Automated SMS & WhatsApp Alerts:**
   - Integration with a local Pakistani SMS gateway (e.g. TeleStax / Zong e-SMS) to text customers when their rider is on the way.
7. **Online Mobile Payments:**
   - Direct integration with JazzCash, Easypaisa, or Raast QR codes.
