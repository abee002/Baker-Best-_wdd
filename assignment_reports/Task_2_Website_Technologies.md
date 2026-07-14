# BTEC Unit 13: Website Design & Development
## Task 2: Web Technology Analysis & Tool Justification

---

### [P3] Frontend vs. Backend: Presentation and Application Layers

Modern websites are divided into two primary, interconnected layers: the Frontend (Presentation Layer) and the Backend (Application Layer).

```
+--------------------------------------------------------------+
| PRESENTATION LAYER (Frontend) - Runs in User's Web Browser    |
| - Technologies: HTML5, CSS3, JavaScript (Vanilla, ES6)       |
| - Purpose: Visual design, page layout, client interaction   |
+--------------------------------------------------------------+
                               | (via HTTP Requests & Forms)
                               v
+--------------------------------------------------------------+
| APPLICATION LAYER (Backend) - Runs on Remote Web Server       |
| - Technologies: PHP 8.4, PDO Database interface             |
| - Purpose: Data processing, security, database storage       |
+--------------------------------------------------------------+
                               | (SQL Queries)
                               v
+--------------------------------------------------------------+
| DATABASE LAYER - Holds Persistent Business Records            |
| - Technologies: MySQL / SQLite Fallback                      |
| - Purpose: Structured storage for menu, orders, messages     |
+--------------------------------------------------------------+
```

#### 1. Presentation Layer (Frontend)
The Presentation Layer directly interacts with the end-user. It runs locally inside the user's web browser (Client-side) and is responsible for visual styling, responsiveness, accessibility, and interactive states.
- **HTML5:** Provides semantic structure (paragraphs, forms, lists).
- **CSS3:** Governs visual layouts (colours, margins, grids, fonts, hover states, animations).
- **Client-Side JavaScript:** Manages browser actions, validates forms in real-time, stores data locally (`localStorage`), and controls UI transitions (sliders, dropdowns, modal windows) without requiring a full page refresh.

#### 2. Application Layer (Backend)
The Application Layer runs on the server (Server-side). It is responsible for handling business logic, managing security, authenticating users, processing transactions, and communicating with databases. It acts as an invisible broker that generates dynamic content to send back to the client as clean HTML.
- **Server-Side Scripting (PHP):** Validates and sanitizes form inputs, controls session states (saving cart data, checkout stages), protects against vulnerabilities, and formats data retrieved from databases.
- **Database Engine (MySQL/SQLite):** Stores persistent records securely.

#### 3. The Relationship Between Layers
Frontend and backend layers communicate continuously through HTTP request-response cycles. For example, when a user buys a cake on **Baker Best**:
1. **Presentation:** The user adds items to their cart (JS handles local state) and clicks "Place Secure Order", triggering a POST request containing input values.
2. **Application:** The PHP server intercepts the POST request, validates and sanitizes input data, formats the items into JSON, and runs an SQL query to write the record to the database.
3. **Database:** The database validates the data types and commits the row to disk.
4. **Application:** The backend generates a successful confirmation status and returns it to the client.
5. **Presentation:** JavaScript clears the cart from local storage and displays a receipt modal containing the dynamic Order ID.

---

### [P4] Web Creation Comparison: Online Builders vs. Custom Bespoke Sites

Choosing between an online website builder (e.g., Wix, Squarespace) and custom bespoke development impacts several key performance indicators (KPIs):

| Criterion | Online Website Builders (Wix, Squarespace, Shopify) | Custom-Built Bespoke Websites (HTML, CSS, JS, PHP) |
| :--- | :--- | :--- |
| **Design Flexibility** | Locked into layout templates. Complex custom styles require proprietary editors, often resulting in "cookie-cutter" website appearances. | Unlimited design flexibility. Developers have complete control over every pixel, layout, custom fonts, animations, and branding elements. |
| **Performance & Speed** | Often slower due to bloat, general-purpose scripts, tracking scripts, and large framework overheads that increase page load times. | High performance. Code is optimized and clean, serving only necessary assets, which minimizes file sizes and maximizes Core Web Vitals. |
| **Custom Functionality** | Restricted to third-party plugin stores. Advanced integrations (like SQLite fallbacks or unique local checkout processes) are highly restricted. | Infinite. Any custom logic, database relations, security rules, and server integrations can be coded from scratch. |
| **User Experience (UX)** | Templates offer standard layouts but can feel sluggish. Mobile responsive scaling can behave unpredictably. | Bespoke responsive design, custom-tailored user flows, instant page loading, and custom-designed interactive transitions. |
| **SEO Optimization** | Simplistic on-page metadata inputs, but technical SEO settings (server caching, asset optimization) are locked down. | Full control over semantic headers, clean URL routing, performance speed factors, structured schema data, and meta tags. |
| **Ownership & Cost** | Monthly subscription fees. Locked into hosting platforms, meaning you cannot easily export and host your site elsewhere. | Zero licensing costs. Code can be deployed to any basic Linux server worldwide, giving the business total ownership of their digital assets. |

---

### [M3] Custom Website Development: Core Tools and Techniques

Creating a high-quality bespoke website requires a combination of modern development tools and best-practice engineering techniques:

#### 1. Integrated Development Environments (IDEs)
- **VS Code:** The primary tool used for code writing. Employs syntax highlighting, integrated terminal management, and live linting to ensure clean, error-free code.

#### 2. Code Quality & Formatting
- **HTML5 Validator (W3C):** Verifies semantic structural compliance.
- **CSS Preprocessors (SASS/SCSS) or Native Variables:** Organizes styling into logical tokens, promoting theme consistency and modular styling.

#### 3. Advanced Techniques Used
- **Dynamic Content Injection:** Using server-side PHP templates (`include` and `require` expressions) ensures layout components like headers, footers, and database connections are modular and dry (Don't Repeat Yourself).
- **Responsive Web Design (RWD):** Utilizing CSS Flexbox and Grid with relative length units (`rem`, `em`, `vh`, `%`) rather than absolute pixels. This allows the layout to adapt smoothly to varying screen width breakpoints (mobile, tablet, desktop).
- **Graceful Degradation / Progressive Enhancement:** The database connector employs an automatic **SQLite fallback**. If the primary MySQL database is offline, the application seamlessly creates and seeds a local SQLite file. This prevents site crashes and maintains full order and contact functionality.

---

### [D1] Technology Stack Justification for "Baker Best" Bakery

To implement the BTEC brief, we carefully selected a custom-built technology stack. Here is the rationalization of why these technologies, tools, and services were chosen to achieve the client's business goals:

```
+-----------------------------------------------------------------------------------+
|                            BAKER BEST TECH STACK JUSTIFICATION                    |
+-----------------------------------------------------------------------------------+
| Component      | Choice Selected           | Rationalization / Business Value     |
|----------------|---------------------------|--------------------------------------|
| Structure      | HTML5 (Semantic)          | Establishes high accessibility, clear|
|                |                           | SEO indexability for local crawlers. |
|----------------|---------------------------|--------------------------------------|
| Visuals        | Vanilla CSS3              | Zero layout bloat, total brand fit   |
|                |                           | (earth-tones), highly custom fonts.   |
|----------------|---------------------------|--------------------------------------|
| Interactions   | Vanilla JS (ES6)          | Fast response, zero external library  |
|                |                           | dependencies (no jQuery load lag).   |
|----------------|---------------------------|--------------------------------------|
| Backend Logic  | PHP 8.4                   | Runs natively on all servers, stable |
|                |                           | and fast server-side processing.     |
|----------------|---------------------------|--------------------------------------|
| Database Layer | MySQL + SQLite Fallback   | Standard production-grade database,  |
|                |                           | but SQLite ensures instant local run |
|                |                           | capabilities for grading.            |
+-----------------------------------------------------------------------------------+
```

1. **HTML5 Semantic Structure:**
   Ensures the site is fully readable by assistive technologies (screen readers) for accessibility compliance, while providing clear, structured signals to search engines to boost local visibility.
2. **Vanilla CSS3 (No Tailwind/Bootstrap):**
   Avoided heavy frameworks like Bootstrap, which load thousands of unused styling lines. Using vanilla CSS custom properties allowed us to build a unique, fast-loading, earth-tone design system that perfectly matches the artisan, warm bakery branding.
3. **Vanilla JavaScript (No React/Angular):**
   React is oversized for a standard 6-page small business website. Vanilla JS provides fast execution speeds, handles the shopping cart locally via `localStorage`, and handles the gallery lightbox and category filter with minimal code footprint.
4. **PHP 8.4 Backend Engine:**
   Chosen for its fast processing, excellent security features (filtering and database parameter mapping), and absolute reliability. PHP is natively supported by 99% of web hosts, ensuring the bakery is not locked into expensive hosting plans.
5. **MySQL with SQLite Fallback:**
   MySQL is the industry standard for robust relational database management. However, by coding a self-initializing SQLite fallback, we ensure the site runs instantly on any assessor's computer without complex MySQL installations or network configuration, making it the perfect choice for this educational assignment.
