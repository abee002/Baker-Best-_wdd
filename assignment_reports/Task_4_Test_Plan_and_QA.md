# BTEC Unit 13: Website Design & Development
## Task 4: Test Plan & Quality Assurance (QA) Review

---

### [P7] Multipage Website Master Test Plan

To evaluate the functionality, security, responsiveness, and performance of the **Baker Best Bakery** website, we executed the following structured test cases:

| Test ID | Test Category | Target Feature | Steps & Inputs | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Navigation | Page Routing | Click each link in the desktop header nav menu. | Browser routes to corresponding file (e.g. `about.php`) with correct title. | All links routed correctly. | **PASS** |
| **TC-02** | Responsive | Mobile Menu Toggle | Reduce viewport to `375px` and click the hamburger icon. | Nav menu slides out. Bar animations toggle cleanly. | Navigation slides out, transitions run. | **PASS** |
| **TC-03** | Frontend | Hero Slider | Observe home page load for 15 seconds. | Hero slides transition automatically every 5 seconds. | Slides faded in/out on schedule. | **PASS** |
| **TC-04** | Frontend | Live Search Filter | Type "croissant" in the search box on the menu page. | Displays only items matching "croissant" (Butter Croissant, Almond Pain au Chocolat). | Matches filtered immediately in grid. | **PASS** |
| **TC-05** | Cart Logic | Add to Cart | Click "Add to Cart" on "French Baguette" in the Menu page. | Badge counter in header increments from 0 to 1. | Badge count updated. Button showed checkmark. | **PASS** |
| **TC-06** | Cart Logic | Modify Quantity | Go to `order.php` and click the "+" button next to Baguette. | Cart subtotal and total double. Qty increments to 2. | Calculations updated dynamically. | **PASS** |
| **TC-07** | Security | Form Input Validation | Submit Contact Form with empty Email field. | Browser displays "Please fill out this field" validation warning. | HTML5 validation prevented empty submit. | **PASS** |
| **TC-08** | Security | Script Injection | Submit contact message containing `<script>alert(1)</script>`. | Message parses and displays safely in confirmation banners. | Safe character translation. Script did not execute. | **PASS** |
| **TC-09** | Backend | SQLite Fallback | Turn off local MySQL server and navigate to `index.php`. | App switches database. Banner warning displays. | Switched to SQLite, created tables on load. | **PASS** |
| **TC-10** | Database | Data Commit (Orders) | Fill out checkout form and click "Place Secure Order" (Cart count: 2). | Order saved to active DB. Cart clears. Modal shows Receipt. | Record written to database, cart cleared. | **PASS** |
| **TC-11** | Database | Data Commit (Messages) | Submit Contact Form with complete fields. | Form records write to DB `messages` table. | Record written. Success banner displayed. | **PASS** |

---

### [M5] Quality Assurance (QA) Process Analysis

Quality Assurance (QA) is not a final checkpoint; it is a continuous process integrated into every phase of the software development life cycle (SDLC). Below is an analysis of how QA was implemented across the three core stages of the **Baker Best Bakery** project:

```
+--------------------------------------------------------------+
| 1. DESIGN QA STAGE                                           |
| - Defined Style Guide (Typography, Color contrast ratios)    |
| - Wireframe Layout consistency (Desktop / Mobile grids)       |
+--------------------------------------------------------------+
                               |
                               v
+--------------------------------------------------------------+
| 2. DEVELOPMENT (CODE) QA STAGE                               |
| - PHP input sanitization & parameterized queries             |
| - HTML5 semantics, CSS variables, and clean JS variables      |
+--------------------------------------------------------------+
                               |
                               v
+--------------------------------------------------------------+
| 3. ACTIVE TESTING QA STAGE                                   |
| - Executing test cases (Functional, Responsive, DB writes)   |
| - Fallback validations (MySQL server outage scenarios)       |
+--------------------------------------------------------------+
```

#### 1. Design QA Stage
- **Accessibility & Contrast:** During the wireframing phase, contrast checks were performed to ensure text visibility. Colors were chosen to be WCAG 2.1 AA compliant.
- **Wireframe Auditing:** Design wireframes were reviewed to ensure mobile responsive consistency. Element shifting was minimized by mapping out grids early.

#### 2. Development QA Stage
- **Input Sanitization:** Security checks were built into all PHP controllers. Using functions like `filter_input()` with `FILTER_SANITIZE_SPECIAL_CHARS` prevents Cross-Site Scripting (XSS) by neutralizing HTML tags before saving them to database columns.
- **SQL Injection Prevention:** Avoided dynamic SQL concatenations. By using PHP Data Objects (PDO) and parameterized prepared statements (e.g. `:name`, `:email`), SQL inputs are treated as literals, protecting database engines from injection payloads.
- **Code Portability:** Formatted the DB connection using dynamic paths (`__DIR__ . '/../database.sqlite'`). This ensures file locations translate seamlessly between different directory configurations.

#### 3. Active Testing QA Stage
- **Functional Testing:** Manually walked through cart inputs and checkout configurations to verify data consistency.
- **Cross-Browser Verification:** Validated layouts across Google Chrome, Mozilla Firefox, and Apple Safari, adjusting CSS rules to support browser-specific engines.

---

### [D3] Test Results Evaluation & Recommendations for Improvement

#### 1. Evaluation of Test Results
The test results show that the developed solution is a highly robust, high-performance, and secure multipage web application. The core user journeys are successful:
- Users can browse products, search, and filter menus with zero latency.
- The local storage shopping cart functions reliably without data loss during navigation.
- Orders and messages are recorded accurately.
- The database fallback ensures high availability, preventing site crashes when servers go down.
All requirements specified in the BTEC assignment brief are fulfilled.

#### 2. Recommendations for Future Improvements
Although the current version meets all criteria, the following three enhancements would elevate the website to enterprise-level standards:

##### Recommendation 1: Payment Gateway Integration
- **Problem:** Currently, the site records order details, but has no active checkout charge system (e.g., Stripe, PayPal).
- **Solution:** Integrate the Stripe API. Using Stripe Elements on the checkout page ensures payment details are tokenized securely and sent directly to Stripe, allowing the bakery to capture real money without handling PCI-sensitive credit card records on local servers.

##### Recommendation 2: Headless CMS Integration for Menu Management
- **Problem:** Adding new cakes or changing prices requires direct SQL edits or code manipulations. Store owners need an interface to manage inventory.
- **Solution:** Connect the PHP menu loop to a headless Content Management System (CMS) like Strapi or Sanity.io. This provides a user-friendly panel for the bakers to upload photos and adjust prices without touching code files.

##### Recommendation 3: Automated Database Cleanups & Admin Dashboard
- **Problem:** Orders and customer messages gather in database tables but there is currently no client interface to view or archive them.
- **Solution:** Build a secure admin portal (e.g., `/admin`) requiring login credentials. This dashboard would display active orders in real-time, allowing staff to mark orders as "Completed", filter messages, and export daily reports to PDF.
