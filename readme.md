# Baker Best Bakery — Multipage Web Application

> **BTEC HN Computing — Unit 13: Website Design & Development**  
> *Artisan Bakery Web Solution & Portfolio Submission*

---

![Baker Best Banner](file:///C:/Users/HP/Downloads/wdd_sys/assets/wdd.png)

## 📖 Project Overview

This repository contains the complete implementation of a responsive, premium multipage website for **Baker Best**, a family-owned artisan bakery. The web application has been designed to reflect a warm, rustic, and handmade branding while utilizing modern layout techniques, dynamic interactivity, and secure backend database processing.

In addition to the production-ready code files, this project includes a comprehensive set of academic reports structured around the grading requirements for Unit 13 of the Pearson BTEC Higher Nationals in Computing.

---

## 🛠️ Technology Stack

- **Frontend (Presentation Layer):**
  - **Structure:** Semantic HTML5 conforming to W3C standards and WCAG 2.1 AA accessibility guidelines.
  - **Styling:** Vanilla CSS3 with root custom properties, custom font pairings (Lora, Poppins, Caveat), and fluid responsive layout structures (Flexbox/Grid).
  - **Interactivity:** Vanilla JavaScript (ES6) for the shopping cart engine, sliders, gallery filters, and lightbox triggers.
- **Backend (Application Layer):**
  - **Language:** PHP 8.4 (OOP-ready, strict type validation, and input sanitization).
  - **Database Interface:** PHP Data Objects (PDO) supporting parameterized prepared statements.
- **Database (Data Persistence Layer):**
  - **Production:** MySQL database server.
  - **Development/Fallback:** Zero-configuration SQLite (`database.sqlite` file) with automatic database creation and table seeding on page load.

---

## 🌟 Key Application Features

1. **Self-Healing Backend (Database Fallback):**
   The application uses a hybrid database connector ([db_connect.php](file:///c:/Users/HP/Downloads/wdd_sys/includes/db_connect.php)). If the primary MySQL database is offline, it automatically creates and seeds a local SQLite file (`database.sqlite`), maintaining 100% of the website's features (such as loading menus and saving orders/messages) without crashing.
2. **Interactive Local Storage Cart:**
   A client-side shopping basket built in vanilla JS that synchronizes across all pages using HTML5 `localStorage`. Users can add items, modify quantities, view subtotals, and checkout without page-refresh delays.
3. **Dynamic Opening Hours Indicator:**
   A real-time status calculator on the Contact Us page that checks the server's local time against the bakery's business hours and displays a green `OPEN NOW` or red `CLOSED` badge.
4. **Interactive Media Gallery:**
   A responsive masonry grid featuring custom item filters, a javascript-powered lightbox zoom viewer, and a mockup Instagram feed displaying post captions, likes, and comments on hover.
5. **Secure Input Processing:**
   Full server-side PHP validation, email structure assertions, and output sanitization to prevent common vulnerabilities (XSS and SQL Injection).

---

## 📂 Project Structure

```text
c:\Users\HP\Downloads\wdd_sys\
├── assets/
│   ├── css/
│   │   └── style.css            # Custom responsive styles, color tokens, and animations
│   ├── js/
│   │   └── main.js             # Core logic: slider, search filter, cart, and lightbox
│   └── wdd.png                 # Main project header banner image
├── includes/
│   ├── db_connect.php          # Dynamic PDO database connector (MySQL + SQLite fallback)
│   ├── header.php              # Sticky navigation layout and dynamic cart counter badge
│   └── footer.php              # Footer including address, opening hours, and socials
├── index.php                   # Homepage containing the sliding hero section
├── about.php                   # About Us containing story, milestones timeline, and staff profiles
├── menu.php                    # Product catalog page with dynamic grid loads and filters
├── gallery.php                 # Image gallery, lightbox elements, and Instagram grid feed
├── order.php                   # Checkout billing form and live order checkout panel
├── contact.php                 # Interactive map coordinates, status indicator, and email forms
├── db.sql                      # SQL setup script to create database and tables (MySQL)
├── schema.sql                  # Standard MySQL schema table dump
├── database_setup.php          # Dynamic browser setup script
└── assignment_reports/         # Academic deliverables folder
    ├── Task_1_DNS_and_Servers.md       # Covers criteria P1, P2, M1, M2 (DNS & Server environments)
    ├── Task_2_Website_Technologies.md  # Covers criteria P3, P4, M3, D1 (Frontend vs Backend)
    ├── Task_3_Design_Document.md       # Covers criteria P5, P6, M3/M4, D2 (Wireframes & Evaluation)
    └── Task_4_Test_Plan_and_QA.md      # Covers criteria P7, M5, D3 (Test Plan & QA review)
```

---

## 🚀 Getting Started (How to Run)

### Option A: Built-in PHP Server (Recommended for Instant Setup)

Since the project features automatic SQLite fallback, you can run the entire site instantly without manual database configurations.

1. Open your terminal or PowerShell and navigate to the project directory:
   ```bash
   cd c:\Users\HP\Downloads\wdd_sys
   ```
2. Start the built-in PHP development web server:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and navigate to:  
   👉 **[http://localhost:8000/](http://localhost:8000/)**

---

### Option B: Production MySQL Setup (via XAMPP / WAMP)

1. Move the `wdd_sys` folder into your server's root folder (e.g. `C:\xampp\htdocs\baker_best`).
2. Make sure your Apache and MySQL modules are started.
3. Open [includes/db_connect.php](file:///c:/Users/HP/Downloads/wdd_sys/includes/db_connect.php) and adjust your credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'baker_best');
   ```
4. Access the database setup utility in your browser to seed your tables automatically:  
   👉 **`http://localhost/baker_best/database_setup.php`**
5. Visit the homepage to run the website:  
   👉 **`http://localhost/baker_best/index.php`**

---

## 📝 BTEC HN Computing Deliverables

The accompanying reports in the `assignment_reports/` directory satisfy the core assessment aims of the Unit 13 syllabus:

1. **[Task 1 Report (DNS & Server Stack)](file:///c:/Users/HP/Downloads/wdd_sys/assignment_reports/Task_1_DNS_and_Servers.md) (P1, P2, M1, M2):**  
   Covers domain name resolution systems, server configuration environments (LAMP/WAMP), HTTP/HTTPS protocol layers, and search engine ranking factors.
2. **[Task 2 Report (Web Technologies)](file:///c:/Users/HP/Downloads/wdd_sys/assignment_reports/Task_2_Website_Technologies.md) (P3, P4, M3, D1):**  
   Details the capabilities of frontend presentation and backend application layers, Wix/builder template models vs custom custom-built code, and tech stack choices.
3. **[Task 3 Report (Design Document)](file:///c:/Users/HP/Downloads/wdd_sys/assignment_reports/Task_3_Design_Document.md) (P5, P6, M3/M4, D2):**  
   Contains client requirements, typography and colour stylesheets, **embedded SVG wireframes** for mobile and desktop screens, sitemaps, and development process evaluations.
4. **[Task 4 Report (Test Plan & QA)](file:///c:/Users/HP/Downloads/wdd_sys/assignment_reports/Task_4_Test_Plan_and_QA.md) (P7, M5, D3):**  
   Consists of a structured master test plan with 11 core functional/database tests, continuous Quality Assurance (QA) logs, and project suggestions.


1.
2.