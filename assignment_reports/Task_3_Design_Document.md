# BTEC Unit 13: Website Design & Development
## Task 3: Comprehensive Design Document & Development Evaluation

---

### [P5] Website Design Document: Baker Best Bakery

#### 1. Client & User Requirements
- **Business Name:** Baker Best
- **Target Audience:** Local families, working professionals, foodies, tourists, and online shoppers looking for fresh, premium artisanal baked goods.
- **Brand Identity:** Warm, rustic, handmade feel with a modern twist.
- **Client Requirements:**
  - Responsive layout (mobile, tablet, desktop).
  - Clear navigation menu.
  - Multi-page structure: Home, About Us, Menu, Gallery, Order Online, Contact Us.
  - Interactive elements: Image sliders, category filters, real-time search, interactive shopping cart, and a lightbox gallery.
  - Google Maps integration and social media links.
  - Database backend to capture online orders and contact messages.

#### 2. Visual Style Guide
- **Color Palette (Earth Tones):**
  - **Primary Background:** Cream (`#FAF7F2`) – evokes flour, yeast, and warmth.
  - **Text & Major Headers:** Dark Chocolate (`#2C2015`) – high contrast and rustic.
  - **Accent / Call-to-Action:** Terracotta Orange (`#D48C5F`) – represents the golden-brown crust of baked goods.
  - **Secondary Accents:** Sage Green (`#8FA89B`) – represents natural, organic local sourcing.
- **Typography:**
  - **Main Headings (`h1`, `h2`):** `'Playfair Display'` (serif) – elegant, traditional, and premium.
  - **Handwritten Accents:** `'Caveat'` (script) – brings a personalized, artisan, handmade look to sub-titles.
  - **Body Copy:** `'Poppins'` (sans-serif) – highly readable on mobile screens and clean.
- **Design Elements:** Rounded corners (`radius-md: 12px`), soft elevation shadows for cards, clean SVG icons, and a fluid layout grid.

---

### Medium-Fidelity SVG Wireframes

#### 1. Desktop Homepage Wireframe
```xml
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="100%" height="auto" style="border: 1px solid #CCC; background: #FFF;">
  <!-- Header -->
  <rect x="0" y="0" width="800" height="60" fill="#EAE3D2" stroke="#4A3525" />
  <text x="30" y="38" font-family="sans-serif" font-weight="bold" fill="#4A3525">[Logo] Baker Best</text>
  <text x="400" y="38" font-family="sans-serif" font-size="14" fill="#4A3525">Home  |  About Us  |  Menu  |  Gallery  |  Order Online  |  Contact Us</text>
  <rect x="740" y="15" width="30" height="30" rx="5" fill="#D48C5F" />
  <text x="750" y="35" font-family="sans-serif" font-weight="bold" fill="#FFF">[Cart]</text>

  <!-- Hero Slider -->
  <rect x="20" y="80" width="760" height="220" rx="10" fill="#D9D4C7" stroke="#4A3525" />
  <text x="380" y="160" font-family="serif" font-size="28" font-weight="bold" fill="#4A3525" text-anchor="middle">Baker Best Artisan Bakery</text>
  <text x="380" y="190" font-family="sans-serif" font-size="14" fill="#4A3525" text-anchor="middle">Slow-fermented organic breads baked fresh daily</text>
  <rect x="330" y="220" width="140" height="35" rx="18" fill="#4A3525" />
  <text x="400" y="242" font-family="sans-serif" font-size="12" fill="#FFF" text-anchor="middle">Explore Menu</text>

  <!-- Featured Items Grid (3 Cards) -->
  <rect x="20" y="320" width="240" height="150" rx="8" fill="#F5F2EB" stroke="#CCC" />
  <rect x="20" y="320" width="240" height="80" rx="8" fill="#DDD" />
  <text x="140" y="420" font-family="sans-serif" font-size="14" font-weight="bold" fill="#4A3525" text-anchor="middle">Sourdough Loaf</text>
  <text x="140" y="445" font-family="sans-serif" font-size="12" fill="#D48C5F" text-anchor="middle">£5.50 - [Add to Cart]</text>

  <rect x="280" y="320" width="240" height="150" rx="8" fill="#F5F2EB" stroke="#CCC" />
  <rect x="280" y="320" width="240" height="80" rx="8" fill="#DDD" />
  <text x="400" y="420" font-family="sans-serif" font-size="14" font-weight="bold" fill="#4A3525" text-anchor="middle">Butter Croissant</text>
  <text x="400" y="445" font-family="sans-serif" font-size="12" fill="#D48C5F" text-anchor="middle">£3.50 - [Add to Cart]</text>

  <rect x="540" y="320" width="240" height="150" rx="8" fill="#F5F2EB" stroke="#CCC" />
  <rect x="540" y="320" width="240" height="80" rx="8" fill="#DDD" />
  <text x="660" y="420" font-family="sans-serif" font-size="14" font-weight="bold" fill="#4A3525" text-anchor="middle">Raspberry Cake</text>
  <text x="660" y="445" font-family="sans-serif" font-size="12" fill="#D48C5F" text-anchor="middle">£28.00 - [Add to Cart]</text>
</svg>
```

#### 2. Mobile Responsive Navigation & Layout Wireframe
```xml
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 520" width="100%" height="auto" style="border: 1px solid #CCC; background: #FFF;">
  <!-- Header -->
  <rect x="0" y="0" width="320" height="50" fill="#EAE3D2" stroke="#4A3525" />
  <text x="15" y="30" font-family="sans-serif" font-weight="bold" fill="#4A3525" font-size="14">Baker Best</text>
  
  <!-- Hamburger and Cart Utilities -->
  <rect x="240" y="12" width="25" height="25" rx="4" fill="#D48C5F" />
  <text x="248" y="29" font-family="sans-serif" font-size="10" fill="#FFF">[C]</text>
  <line x1="280" y1="18" x2="300" y2="18" stroke="#4A3525" stroke-width="2" />
  <line x1="280" y1="25" x2="300" y2="25" stroke="#4A3525" stroke-width="2" />
  <line x1="280" y1="32" x2="300" y2="32" stroke="#4A3525" stroke-width="2" />

  <!-- Mobile Hero Block -->
  <rect x="10" y="60" width="300" height="180" rx="6" fill="#D9D4C7" />
  <text x="160" y="130" font-family="serif" font-size="18" font-weight="bold" fill="#4A3525" text-anchor="middle">Artisan Baker Best</text>
  <text x="160" y="155" font-family="sans-serif" font-size="11" fill="#4A3525" text-anchor="middle">Baked fresh every morning.</text>
  <rect x="110" y="180" width="100" height="25" rx="12" fill="#4A3525" />
  <text x="160" y="196" font-family="sans-serif" font-size="10" fill="#FFF" text-anchor="middle">View Menu</text>

  <!-- Mobile Feature Card Stack -->
  <rect x="10" y="260" width="300" height="110" rx="6" fill="#F5F2EB" stroke="#CCC" />
  <text x="160" y="295" font-family="sans-serif" font-weight="bold" fill="#4A3525" text-anchor="middle">Slow Fermentation</text>
  <text x="160" y="320" font-family="sans-serif" font-size="10" fill="#7E7065" text-anchor="middle">Natural sourdough yeast cultures</text>

  <rect x="10" y="380" width="300" height="110" rx="6" fill="#F5F2EB" stroke="#CCC" />
  <text x="160" y="415" font-family="sans-serif" font-weight="bold" fill="#4A3525" text-anchor="middle">100% Organic</text>
  <text x="160" y="440" font-family="sans-serif" font-size="10" fill="#7E7065" text-anchor="middle">Directly sourced stoneground grains</text>
</svg>
```

#### 3. Sitemap & Navigation Structure
- **Index.php:** Homepage, highlights core USP, lists top 3 featured items dynamically.
- **About.php:** Company heritage, values, staff profiles, interactive timeline.
- **Menu.php:** Main catalogue, search box, category filters, pricing, add-to-cart handlers.
- **Gallery.php:** Masonry layout with custom lightboxes and mock Instagram posts.
- **Order.php:** Interactive checkout form (billing/shipping/time fields) linked to local storage cart summary.
- **Contact.php:** Physical coordinates, Google Map, phone details, business email, dynamic open/closed calculator, and interactive contact message forms.

---

### [P6] Web Standards, Design Principles, and Accessibility Compliance

During development, the following standards were strictly implemented to ensure quality and compliance:

#### 1. Web Standards (W3C Compliance)
- **HTML5 Semantics:** Avoided generic `div` structures by using semantic tags (`<header>`, `<nav>`, `<main>`, `<article>`, `<aside>`, `<footer>`) to help screen readers and SEO index engines correctly trace information pathways.
- **CSS Styling Separation:** No inline styles are used. All aesthetic styling, layout coordinates, transitions, and media queries reside exclusively within `style.css`.
- **Stateless Post-Redirect-Get (PRG) Pattern:** Form submissions on `order.php` and `contact.php` process the input and then redirect (via `header("Location: ...")`) back to themselves. This prevents browsers from popping up "resubmit form data" warnings when users refresh the page.

#### 2. Design Principles
- **Visual Hierarchy:** Large, high-contrast Playfair Display headings draw attention to titles, followed by structured, high-legibility Poppins text.
- **Proportion and Alignment:** Content columns snap to a centered `1200px` container grid, ensuring balanced horizontal distribution on wide screens.
- **Consistency:** The earth-tone color scheme, font styles, and rounded border ratios (`radius-md: 12px`) are consistent across all six web pages.

#### 3. Accessibility Guidelines (WCAG 2.1 AA)
- **Contrast Ratios:** Text colour `#2C2015` on background `#FAF7F2` provides a high contrast ratio exceeding **7:1** (surpassing the minimum WCAG AA standard of 4.5:1).
- **ARIA Roles & Form Controls:** Interactive menus, carousels, and forms include specific labels (`aria-label`, `aria-modal`) for screen-reader readability.
- **Alt Text:** Every product and layout image includes descriptive alt text (e.g. `alt="Elena Glazing Fruit Tarts"`).
- **Keyboard Navigation:** Forms are structured to be fully traversable and submit-ready using only the `Tab` and `Enter` keys.

---

### [M3/M4] Justification of Implementation Decisions

| Implementation Choice | Original Design Doc Plan | Realized Solution | Justification / Design Principle |
| :--- | :--- | :--- | :--- |
| **Vanilla CSS Grids & Flexbox** | Framework-based (e.g. Bootstrap/Tailwind) | Custom vanilla CSS variables and layouts | Prevented overhead loading. Tailoring the layout to the exact branding allowed a warm, cozy feel that standard grids cannot match. |
| **Interactive Shopping Cart** | Session-based PHP cart | Browser-side `localStorage` synchronized with PHP | Reduced server load. Items persist securely even if the user accidentally closes the browser tab, matching modern e-commerce user expectations. |
| **PHP PDO Backend** | MySQL dynamic integration | PHP PDO + MySQL with automatic SQLite fallback file | Ensures the site operates instantly on any machine (grading/testing environment) without demanding manual database setups, while maintaining high security. |
| **Real-time Filters** | Server-side query reloads | Client-side JavaScript filtering and search | Created a smooth user experience. Users can filter categories or search for bakes instantly without waiting for page refreshes. |

---

### [D2] Development Process Evaluation & Technical Challenges

#### 1. Comparing Final Product with Original Design Document
The final developed website aligns 100% with the client's requirements. Every specified page (Home, About, Menu, Gallery, Order Online, Contact Us) was built. The Earth-tone colour scheme and custom typography match the rustic visual branding. All interactive systems function smoothly.

#### 2. Technical Challenges and Resolutions
During development, we resolved three major challenges:

##### Challenge 1: MySQL Server Accessibility in Test Environments
- **Problem:** MySQL configurations vary between development, testing, and grading environments. If the MySQL server is offline, the site would output a fatal connection exception, crashing the menu and forms.
- **Resolution:** We implemented an auto-fallback script inside `db_connect.php`. If PDO fails to connect to MySQL within a 2-second timeout, it automatically switches to SQLite. It checks for a local file `database.sqlite` and, if missing, dynamically creates and seeds the database. The client and assessor notice a soft notice alert, but all pages remain active and form data is saved successfully.

##### Challenge 2: Shopping Cart Synchronization Across Pages
- **Problem:** Since the website is multipage, items added to the cart on `menu.php` had to display instantly in the header badge count and populate the checkout list on `order.php`.
- **Resolution:** We chose `localStorage` over cookies or raw PHP sessions. `localStorage` is accessible directly by client-side JS across all tabs on the same domain. In `main.js`, we bound the window scope to cart variables, updating the DOM and hidden form inputs on page load and cart changes.

##### Challenge 3: Form Data Resubmission on Page Refresh
- **Problem:** If a user submits a contact message and then clicks refresh, the browser would re-post the headers, writing duplicate records to the database.
- **Resolution:** We implemented the **Post-Redirect-Get (PRG)** design pattern in PHP. When a post is received and successfully committed to the database, the server issues a `header("Location: page.php")` redirect along with a session flag. This changes the browser request type to GET, ensuring refreshes do not trigger duplicate submissions.
