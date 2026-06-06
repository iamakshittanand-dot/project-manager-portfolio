# AutomatLife WordPress Theme

**Premium AI & Business Automation SaaS Theme**  
Brand: AutomatLife | Domain: automatlife.com  
Version: 1.0.0 | Industry: Automation, AI, Business Growth

---

## 🚀 Overview

AutomatLife is a high-performance, WordPress-compatible SaaS theme built for an AI automation and business growth company. It combines a futuristic, premium design aesthetic with strict performance optimization — targeting Lighthouse scores of 90+ and First Contentful Paint under 1.5 seconds.

---

## ✅ Completed Features

| Feature | Status |
|---|---|
| Full WordPress theme structure | ✅ Complete |
| `style.css` — Modular CSS with design tokens | ✅ Complete |
| `functions.php` — Full WordPress setup | ✅ Complete |
| `header.php` — Sticky nav, dropdown, mobile hamburger | ✅ Complete |
| `footer.php` — Footer with social, menus, copyright | ✅ Complete |
| `page-home.php` — Full landing page | ✅ Complete |
| `page-testimonials.php` — Grid + video placeholders | ✅ Complete |
| `page-contact.php` — Form + WhatsApp CTA + Map placeholder | ✅ Complete |
| `page-website-chatbot.php` — Service page | ✅ Complete |
| `page-business-automations.php` — Service page | ✅ Complete |
| `page-content-creator-zone.php` — Service page | ✅ Complete |
| `assets/js/main.js` — Vanilla JS (no jQuery) | ✅ Complete |
| `index.html` — Browser preview (standalone) | ✅ Complete |

---

## 📁 Folder Structure

```
automatlife/                    ← WordPress theme root
├── style.css                   ← Main theme stylesheet (with theme header)
├── functions.php               ← Theme setup, enqueues, nav walker, AJAX
├── header.php                  ← Site header, navigation, meta tags
├── footer.php                  ← Site footer, social links, menus
├── page-home.php               ← Template: Home Page
├── page-testimonials.php       ← Template: Testimonials Page
├── page-contact.php            ← Template: Contact Page
├── page-website-chatbot.php    ← Template: Website Chatbot Service
├── page-business-automations.php ← Template: Business Automations Service
├── page-content-creator-zone.php ← Template: Content Creator Zone Service
└── assets/
    ├── js/
    │   └── main.js             ← Vanilla JS (deferred, non-blocking)
    ├── images/
    │   ├── favicon.svg         ← Add your SVG favicon
    │   └── apple-touch-icon.png ← Add 180×180px PNG
    └── icons/
        └── *.svg               ← Optional: inline SVG icons

index.html                      ← Standalone browser preview
README.md                       ← This file
```

---

## ⚡ Performance Architecture

### What makes it fast:

| Technique | Implementation |
|---|---|
| **No jQuery** | Pure vanilla JS throughout |
| **Deferred JS** | `strategy: 'defer'` in `wp_enqueue_script` |
| **CSS animations only** | All effects via CSS transitions/keyframes |
| **IntersectionObserver** | Scroll reveal without scroll events |
| **Passive event listeners** | `{ passive: true }` on scroll |
| **No animation libraries** | Zero GSAP, Anime.js, AOS, etc. |
| **System font fallback** | Inter → system-ui → sans-serif chain |
| **Font preloading** | `<link rel="preload">` for Inter WOFF2 |
| **`font-display: swap`** | No invisible text during font load |
| **SVG icons** | All icons are inline SVG (no icon fonts) |
| **Native lazy loading** | `loading="lazy"` on all images |
| **`preconnect` hints** | Google Fonts DNS resolved early |
| **Emoji scripts removed** | `automatlife_disable_emojis()` |
| **Clean wp_head** | Removed RSD, WLW manifest, generator |
| **CSS custom properties** | Design tokens — no duplicate values |
| **RequestAnimationFrame** | Scroll handler debounced via rAF |

---

## 🎨 Design System

### Color Palette
```css
--color-primary:        #837cff   /* Brand purple */
--color-primary-dark:   #6b63f5
--color-primary-light:  #a9a4ff
--color-primary-xlight: #e8e7ff
--color-bg:             #05050d   /* Deep dark background */
--color-bg-2:           #0b0b18
--color-surface:        #13132b   /* Card surface */
--color-text-primary:   #f0f0ff
--color-text-secondary: #9b9bc0
```

### Typography
- **Primary:** Inter (400, 500, 600, 700, 800)
- **Secondary:** Nunito Sans (400, 600, 700)
- Loading strategy: Google Fonts + `font-display: swap` + `<link rel="preload">`

---

## 🔧 WordPress Installation

### Step 1: Upload Theme
```
1. Zip the /automatlife/ folder
2. Go to WordPress Admin → Appearance → Themes → Add New → Upload Theme
3. Upload the ZIP file and activate
```

### Step 2: Set Up Pages & Templates
Create the following pages in **WordPress Admin → Pages → Add New**:

| Page Title | Template | Slug |
|---|---|---|
| Home | Home Page | `/` |
| Testimonials | Testimonials Page | `/testimonials/` |
| Contact | Contact Page | `/contact/` |
| Website Chatbot | Website Chatbot | `/services/website-chatbot/` |
| Business Automations | Business Automations | `/services/business-automations/` |
| Content Creator Zone | Content Creator Zone | `/services/content-creator-zone/` |

### Step 3: Set Home Page
```
WordPress Admin → Settings → Reading
→ "A static page" → Select "Home"
```

### Step 4: Register Navigation Menus
```
WordPress Admin → Appearance → Menus
```

Create these menus and assign to locations:

| Menu | Location |
|---|---|
| Primary Navigation | `primary` |
| Footer — Services | `footer-1` |
| Footer — Company | `footer-2` |
| Footer — Resources | `footer-3` |
| Legal/Bottom Bar | `legal` |

**For the Services dropdown:**
- Add "Services" as a custom link (URL: `#`)
- Add Website Chatbot, Business Automations, Content Creator Zone as child items
- Add a description to each child item (shown as subtitle in dropdown)

### Step 5: Add Favicon
```
Upload to: /automatlife/assets/images/favicon.svg
Upload to: /automatlife/assets/images/apple-touch-icon.png (180×180px)
```

### Step 6: Replace Placeholder Content
Look for `<!-- REPLACE` comments throughout the PHP files:

```php
<!-- Replace with actual video -->
<video controls preload="none" poster="assets/images/thumb.jpg">
  <source src="assets/videos/demo.mp4" type="video/mp4">
</video>

<!-- Replace avatar initials with actual image -->
<img src="path/to/avatar.jpg" alt="Person Name" loading="lazy" width="44" height="44">

<!-- Replace Google Maps placeholder -->
<iframe src="https://www.google.com/maps/embed?pb=YOUR_CODE" ...></iframe>
```

### Step 7: Update Contact Details
In `header.php` and `footer.php`, update:
```
WhatsApp: https://wa.me/YOUR_NUMBER
Email: hello@automatlife.com
Social links: Twitter, LinkedIn, Instagram, YouTube
```

### Step 8: Configure Contact Form AJAX
The contact form submits via AJAX to `automatlife_handle_contact_form()` in `functions.php`.

For a more robust form solution, consider:
- **Contact Form 7** — Replace `<form>` with `[contact-form-7]` shortcode
- **WPForms Lite** — Drag-and-drop builder with free tier
- **Gravity Forms** — Enterprise-grade forms

---

## 📄 Page Templates Reference

### page-home.php
- Hero section (animated gradient BG, badge, H1, CTA buttons, video placeholder)
- Features section (6 cards, CSS hover effects)
- Services section (3 service cards with links)
- How It Works (3-step process)
- Testimonials preview (3 cards + link to full page)
- Final CTA section

### page-testimonials.php
- Stats row (500+ clients, 4.9 rating, etc.)
- Video testimonials placeholder (2 slots)
- Featured testimonial (wide card)
- Full 3-column testimonials grid (6 standard cards)
- CTA section

### page-contact.php
- Contact info column (email, phone, response time)
- WhatsApp CTA block
- Contact form with honeypot spam protection
- Google Maps placeholder

### page-website-chatbot.php
- Split hero (content + chatbot UI preview)
- 6 benefit items
- 6 use cases grid
- Demo video placeholder
- CTA section

### page-business-automations.php
- Split hero (content + SVG workflow diagram)
- Full workflow diagram (5-step nodes)
- 4 automation examples
- 12 industries grid
- CTA section

### page-content-creator-zone.php
- Split hero (content + dashboard mockup)
- 6 features (what's included)
- 3 bundle packages (Starter, Growth ⭐, Elite)
- 3-step growth system
- CTA section

---

## 🧩 JavaScript Features (`main.js`)

| Feature | Method |
|---|---|
| Sticky header on scroll | `IntersectionObserver` + `requestAnimationFrame` |
| Mobile nav toggle | Vanilla DOM, focus trap, Escape key |
| Desktop dropdown nav | Click toggle + keyboard navigation |
| Scroll reveal animations | `IntersectionObserver` (fires once per element) |
| Smooth scroll | Native CSS + JS offset for fixed header |
| Contact form AJAX | `fetch()` API + nonce verification |
| Button ripple effect | Dynamic CSS injection |
| Active nav link | `window.location.pathname` comparison |
| Form focus micro-interactions | Label color transitions |
| Lazy image fallback | `IntersectionObserver` for older browsers |
| Reduced motion respect | `prefers-reduced-motion` media query |

---

## 🔒 Security Features

- WordPress nonce verification on all AJAX requests
- Honeypot field for spam protection (CSS-hidden)
- `sanitize_text_field()`, `sanitize_email()`, `sanitize_textarea_field()` on all inputs
- `wp_verify_nonce()` before processing contact form
- `esc_html()`, `esc_url()`, `esc_attr()` on all output
- No inline scripts (CSP-compatible)

---

## 🗺️ SEO Structure

### H-Tag Hierarchy
- `<h1>` — One per page (hero headline or page title)
- `<h2>` — Section headings
- `<h3>` — Card/item headings
- `<h4>` — Sub-items within cards

### Schema.org
`functions.php` outputs `Organization` schema on the homepage:
```json
{
  "@type": "Organization",
  "name": "AutomatLife",
  "serviceType": ["Business Automation", "AI Chatbot", "Content Creation"]
}
```
Update `sameAs` array with real social profile URLs.

---

## 📱 Responsive Breakpoints

| Breakpoint | Behavior |
|---|---|
| `> 1024px` | Full desktop layout |
| `≤ 1024px` | 2-column grids, hidden service hero visual |
| `≤ 768px` | Single column, hamburger menu shown |
| `≤ 480px` | Fluid hero title, stacked CTA buttons |

---

## 🔮 Recommended Next Steps

1. **Add Blog** — Create `archive.php`, `single.php`, `index.php` for the blog
2. **Add a Pricing Page** — Full pricing table with tier comparison
3. **Add Portfolio/Case Studies** — Custom post type with CPT UI plugin
4. **Integrate CRM** — Add HubSpot embed or native WP CRM plugin
5. **SEO Plugin** — Install Yoast SEO or Rank Math for full meta control
6. **Analytics** — Add Google Analytics 4 via `wp_head` action (server-side)
7. **Cookie Banner** — GDPR compliance plugin (Cookiebot, CookieYes)
8. **Performance** — Install WP Rocket or LiteSpeed Cache
9. **Image Optimization** — Use Imagify or ShortPixel for WebP conversion
10. **CDN** — Cloudflare free tier recommended

---

## 🚫 Not Yet Implemented

- `archive.php` (blog archive)
- `single.php` (blog post)
- `index.php` (required WP fallback)
- `404.php` (custom 404 page)
- `search.php` (search results)
- Pricing page template
- Portfolio/case studies page
- About page
- Sitemap (use Yoast SEO plugin)

---

## 📬 Support & Customization

**Brand:** AutomatLife  
**Domain:** automatlife.com  
**Industry:** Automation, AI, Business Growth  
**Target Audience:** Business owners, agencies, content creators

---

*Built with ⚡ performance as priority — No jQuery, no animation libraries, pure vanilla JS.*
