# HDS Hyderabad — Client Asset Checklist

This checklist documents all brand graphics, photos, and digital media assets required from the client prior to official production launch.

---

## 1. Required Brand Assets

| Asset Name | Target Location | Recommended Dimensions | Aspect Ratio | Accepted Formats | Max File Size | Purpose & Guidelines |
|---|---|---|---|---|---|---|
| **Official Brand Logo** | Admin Panel &rarr; Settings &rarr; Logo | 512 &times; 512 px (or 1024 &times; 1024 px) | 1:1 or horizontal | PNG (transparent background) or SVG | 2 MB | Header, footer, and admin navigation. Vector SVG or transparent PNG preferred. |
| **Favicon Master** | `public/favicon.ico` & `public/favicon.svg` | 512 &times; 512 px | 1:1 | ICO / SVG / PNG | 500 KB | Browser tab icon and bookmark icon. Replaces temporary monogram placeholder. |
| **Social Share Banner (Open Graph)** | `public/images/og-banner.jpg` | 1200 &times; 630 px | 1.91:1 | JPG or PNG | 1 MB | Displayed when website links are shared on WhatsApp, Facebook, LinkedIn, Twitter/X. |
| **Partner Brands / Featured Stores** | Homepage Marquee (TODO) | Vector logos or clean text list | N/A | SVG or text | N/A | TODO: Client to supply confirmed list of approved partner shop/brand names and vector logos. The homepage brands marquee is hidden until real partner data is supplied. |

---

## 2. Shop Catalog & Marketing Assets

| Asset Name | Target Location | Recommended Dimensions | Aspect Ratio | Accepted Formats | Max File Size | Purpose & Guidelines |
|---|---|---|---|---|---|---|
| **Product Photos** | Admin Panel &rarr; Products | 800 &times; 800 px (Recommended) | 1:1 (Square) | JPG, WebP, PNG | 2 MB | Clear product images on clean, bright, uncluttered backgrounds. Displayed in square (1:1) aspect ratio frames across all shop and admin cards. |
| **Category Thumbnails** | Admin Panel &rarr; Categories | 600 &times; 400 px | 3:2 | JPG, WebP, PNG | 2 MB | Visual cards for Groceries, Mobile Accessories, Bakeries, Pharmacies, etc. |
| **Service Cards / Icons** | Admin Panel &rarr; Services | 400 &times; 400 px | 1:1 | PNG (transparent) or SVG | 1 MB | Service icons for Urgent Courier, Grocery Delivery, Food Pickup, etc. |

---

## 3. Brand Identity Notes

- **Primary Colors:**
  - Sky Blue: `#0EA5E9` (Tailwind `sky-500`)
  - Deep Sky: `#0369A1` (Tailwind `sky-700`)
  - Brand Yellow: `#FFC21A`
  - Dark Slate: `#0F172A`
- **Zero External Dependencies:**
  - All public views render without external image CDN dependencies. In the absence of an uploaded photo, the application uses local lightweight CSS and vector illustrations.
