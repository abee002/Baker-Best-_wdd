# BTEC Unit 13: Website Design & Development
## Task 1: Server Technologies and Search Engine Influence

---

### [P1] Domain Name System (DNS): Purpose, Types, and Management

#### 1. Purpose of the Domain Name System (DNS)
The Domain Name System (DNS) is the internet’s equivalent of a phone book. It translates human-readable domain names (e.g., `www.bakerbestbakery.co.uk`) into machine-readable IP addresses (such as `192.0.2.1` or `2001:db8::1`) which computers, routers, and web servers require to route traffic and establish TCP/IP connections. Without DNS, users would have to memorize long strings of numbers to access websites.

#### 2. Hierarchical Structure of DNS
DNS operates in a decentralized, hierarchical tree structure, organized as follows:

```
                  . (Root Zone / Root Servers)
                 /          |        \
               .uk         .com      .org  (Top-Level Domains - TLDs)
               /            |
           .co.uk       bakerbest (Second-Level Domains - SLDs)
             /
         www (Subdomains / Hosts)
```

1. **Root Name Servers (Root Zone):** Represented by a trailing dot (implicitly added to the end of all queries). There are 13 logical root server IP addresses worldwide (managed by organizations like ICANN, NASA, and Verisign) that guide queries to the correct Top-Level Domain (TLD) servers.
2. **Top-Level Domains (TLD):** The last segment of the domain name.
   - **Generic TLDs (gTLDs):** e.g., `.com`, `.org`, `.net`, `.edu`.
   - **Country-Code TLDs (ccTLDs):** e.g., `.uk`, `.de`, `.ca`, `.us`.
3. **Second-Level Domains (SLD):** Located directly below the TLD (e.g., `bakerbest` in `bakerbest.com` or `co` in `co.uk`). This is the portion purchased by individuals or businesses.
4. **Subdomains / Hostnames:** Custom prefixes added to Second-Level Domains to organize different sections of a site (e.g., `www`, `blog`, `order`).

#### 3. Core Types of DNS Servers in Resolution
When a user requests a website, four distinct servers collaborate in a query path:
- **DNS Recursive Resolver (Recurser):** The client's first point of contact (usually provided by an ISP or a public resolver like Google `8.8.8.8`). It acts as a middleman, fetching the information from the name servers on behalf of the client.
- **Root Name Server:** Directs the resolver to the appropriate TLD server based on the suffix of the domain query.
- **TLD Name Server:** Directs the resolver to the Authoritative Name Server that maintains the DNS records for the specific domain name.
- **Authoritative Name Server:** The final stop. This server holds the actual mapping records (Zone files). It returns the IP address associated with the domain back to the recursive resolver, which caches it and delivers it to the user's web browser.

#### 4. Primary vs. Secondary DNS Servers
- **Primary DNS Server (Master):** Hosts the original read/write copy of the zone database. Any changes to DNS records (IP address changes, mail server adjustments) are made directly here.
- **Secondary DNS Server (Slave):** Holds a read-only copy of the zone records. It synchronizes with the Primary DNS server using a process called **Zone Transfer** (AXFR/IXFR). Secondary servers provide redundancy, load-balancing, and ensure high availability in case the primary server fails.

---

### [P2] Collaborative Web Environment: Protocols, Hardware, OS, and Web Server Software

Establishing, hosting, and accessing a website relies on the seamless, collaborative integration of four distinct technology layers:

```
+-------------------------------------------------------------+
| 1. Communication Protocols (HTTP/HTTPS, TCP/IP, SSL/TLS)    |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
| 2. Web Server Software (Apache, Nginx, IIS)                 |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
| 3. Operating System (Linux, Windows Server)                 |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
| 4. Server Hardware (CPU, RAM, Storage SSD/NVMe, NIC)        |
+-------------------------------------------------------------+
```

#### 1. Communication Protocols
- **HTTP (Hypertext Transfer Protocol):** A stateless application-layer protocol running over TCP/IP port 80. It manages requests (GET, POST) and responses (200 OK, 404 Not Found) between the browser and web server.
- **HTTPS (HTTP Secure):** The secure version of HTTP running over port 443. It encrypts communication using **TLS (Transport Layer Security)**. This ensures confidentiality (data cannot be eavesdropped), integrity (data cannot be altered in transit), and authentication (proves the website is authentic).
- **TCP/IP:** The transport layer protocol that breaks data packets down, routes them across routers, and reassembles them accurately.

#### 2. Web Server Software
Web server software intercepts HTTP/HTTPS requests from clients, processes scripts (e.g., executing PHP), interacts with databases (e.g., MySQL), and serves static files (HTML, CSS, images).
- **Apache HTTP Server:** The industry veteran. Highly modular, runs using `.htaccess` configurations, and uses MPM (Multi-Processing Modules) to handle connections. Excellent for compatibility.
- **Nginx:** Built for concurrency. It uses an **event-driven, asynchronous architecture** which allows it to handle thousands of concurrent requests using very little memory. Frequently used as a reverse proxy and load balancer.
- **Microsoft IIS (Internet Information Services):** Proprietary server software running exclusively on Windows Server, tightly integrated with ASP.NET frameworks.

#### 3. Operating Systems (OS)
- **Linux (e.g., Ubuntu, CentOS, RedHat):** The most popular server OS. Open-source, highly stable, secure, resource-efficient, and supports the standard LAMP (Linux, Apache, MySQL, PHP) stack.
- **Windows Server:** Used in corporate environments requiring integration with Microsoft databases (SQL Server), Active Directory, or ASP.NET applications.

#### 4. Server Hardware
The physical or virtualized computer that stays powered on 24/7 in a data centre:
- **CPU (Central Processing Unit):** Processes instructions, runs PHP scripts, and calculates dynamic database queries.
- **RAM (Random Access Memory):** Temporarily caches active processes (e.g., active database connections, user sessions). More RAM prevents page delays under high traffic volumes.
- **Storage (SSD / NVMe):** Holds the source code files, media files, and databases. Solid State Drives (SSDs) ensure fast read/write speeds, accelerating page load speeds.
- **Network Interface Card (NIC):** Hardware connecting the server to the high-speed backbone of the internet, handling incoming and outgoing bandwidth.

---

### [M1] Web Development Technologies & Frameworks: Impact Analysis

Choosing the right development tools and frameworks impacts visual design, performance, maintenance, scalability, and code structure.

| Technology / Framework | Impact on Design | Impact on Functionality | Impact on Management & Scalability |
| :--- | :--- | :--- | :--- |
| **HTML5 & CSS3** | Enables structural layout and visual responsive design via Flexbox and Grid. CSS custom properties allow global adjustments. | Limited to structure and presentation; provides minor interactions like CSS transitions. | Clean, static codebase that loads instantly. Highly maintainable but difficult to update dynamically across 100+ pages without a templating engine. |
| **Vanilla JavaScript** | Enables animations, scroll effects, carousel transitions, and interactive visual feedback. | Enables dynamic DOM manipulation, real-time client validation, and browser storage (`localStorage` shopping cart). | Easy to manage for small-to-medium sites; can become disorganized if written as unstructured scripts across multiple files. |
| **React / Vue (SPA Frameworks)** | Restructures layout into isolated, atomic UI components. Enables virtual DOM renders, creating smooth SPA experiences. | Client-side routing, modular state management, and real-time interactive dashboards. | High scalability and reusability of code. However, increases bundle sizes, creates complex build tools (Webpack, Vite), and demands specialized developer skills. |
| **PHP (Server-Side Scripting)** | Allows templating (using `header.php` and `footer.php` to inject reusable components dynamically). | Connects to databases (via PDO), manages sessions, processes order logic, sanitizes user forms, and handles state securely. | Separates concerns (views vs business logic). Scales well for content-heavy sites and runs natively on almost all web hosting servers. |

---

### [M2] Search Engine Algorithms and Evidence-Based SEO Optimization

#### 1. How Search Engines Work
Search engines (like Google) map the web through three distinct phases:
1. **Crawling:** Automated bots (crawlers or spiders) follow links across web servers to discover new pages.
2. **Indexing:** The search engine analyzes the crawled page content, headers, meta-tags, image alt attributes, and structure, and stores them in a vast database index.
3. **Ranking:** When a user enters a query, the search engine runs algorithms evaluating over 200 signals to order pages by relevance and quality.

#### 2. Key Ranking Factors
- **Content Quality & Relevancy (E-E-A-T):** Experience, Expertise, Authoritativeness, and Trustworthiness. Content must satisfy user intent and contain relevant keywords without "keyword stuffing".
- **Mobile-Friendliness:** Google utilizes **mobile-first indexing**, meaning it ranks pages based on how easily a user can read and navigate the website on a mobile device.
- **Page Experience & Speed (Core Web Vitals):**
  - **LCP (Largest Contentful Paint):** Measures loading performance. The main page content should load within **2.5 seconds**.
  - **INP (Interaction to Next Paint):** Measures responsiveness. The page must respond to user clicks quickly.
  - **CLS (Cumulative Layout Shift):** Measures visual stability. Elements should not shift position while loading.
- **HTTPS Security:** Sites using HTTPS are given ranking preference over insecure HTTP sites.
- **Domain Authority & Backlinks:** High-quality incoming links from reputable websites tell search engine algorithms that the content is trusted.

#### 3. Evidence-Based SEO Enhancements
To improve the indexing value of a website, developers apply on-page and technical optimizations. Here is the evidence-based practice implemented for the **Baker Best Bakery** project:

1. **Semantic HTML5:** Using `<header>`, `<main>`, `<section>`, and sequential headings (`<h1>`, `<h2>`, `<h3>`) establishes a clear structure, helping web crawlers understand the hierarchy of page information.
2. **SEO Metadata:** Title and description meta tags are dynamically set on every page to increase organic click-through rates (CTR) on search engine results pages (SERPs):
   ```html
   <title>Our Fresh Menu | Baker Best</title>
   <meta name="description" content="Baker Best is a family-owned artisan bakery specializing in fresh, organic sourdough bread, traditional pastries, and custom cakes. Visit us today!">
   ```
3. **Schema Markup (Structured Data):** Adding JSON-LD local business metadata helps search engines display rich snippets (like contact details, hours, and pricing) directly in search results.
4. **Responsive Images and Alt Tags:** Specifying `alt="Freshly Baked Butter Croissants"` provides context to visually impaired users (accessibility) and allows search engine crawlers to index images in Google Image search.
