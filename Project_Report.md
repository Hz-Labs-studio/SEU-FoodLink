# South Eastern University of Sri Lanka
## Faculty of Management and Commerce
### Department of Management and Information Technology

**Course Code**: MIT 22043 — Web Application Development  
**Academic Year**: 2023/2024, 2026 (Semester – II)  
**Assignment**: Assignment # 04 — Individual Web Application Development Project  
**Project Title**: **SEU FoodLink — University Food Ordering & Delivery Management System**  
**Lecturer / Supervisor**: Mr. G.A. Sumanesekara, Technical Officer (DMIT Lab)  

---

## Student Declaration
* **Student Name**: [Your Full Name Here]
* **Registration Number**: [Your Registration No, e.g. SEU/IS/XXXX/XXX]
* **Index Number**: [Your Index Number Here]
* **Submission Date**: 21.11.2026

---

## Executive Summary
**SEU FoodLink** is a bespoke, full-stack web application conceived, designed, and developed to address the meal procurement and delivery logistics challenges experienced by students at the South Eastern University of Sri Lanka (SEUSL) and nearby dining establishments in Oluvil and Sammanthurai. 

Built exclusively with the core technologies taught in **MIT 22043**—**HTML5, CSS3, JavaScript, PHP 8, and MySQL**, with **Visual Studio Code**—the application achieves a clean separation of concerns through a modular Model-View-Controller (MVC) architecture, PDO database abstraction with prepared statements, robust session authentication, CSRF token validation, and a mobile-first responsive user interface.

---

## Step 1: Client Profile & System Requirements

### 1.1 Client Profile

The web application serves two distinct stakeholder groups operating within the ecosystem of South Eastern University of Sri Lanka:

#### Client Group A: SEUSL University Students (Consumers)
* **Demographics**: Undergraduate and postgraduate students residing in on-campus and off-campus student accommodation (Villa 1 to 5, Boys' Hostels, Girls' Hostels) and students attending lectures across the six academic faculties:
  1. Faculty of Applied Sciences (FAS)
  2. Faculty of Arts and Culture (FAC)
  3. Faculty of Engineering (FE)
  4. Faculty of Technology (FT)
  5. Faculty of Management and Commerce (FMC)
  6. Faculty of Islamic Studies & Arabic Language (FIA)
* **Operational Challenges**: Traditional ordering via direct phone calls results in long wait times, miscommunication of order details, lack of pricing visibility, uncertainty about meal availability, and delivery dispatch ambiguity.
* **Key Needs**: A frictionless, mobile-optimized ordering interface requiring **zero account registration**, transparent Cash on Delivery pricing with **Rs. 0.00 delivery fees**, accurate food categorization, and live order tracking.

#### Client Group B: Local Restaurant & Hotel Operators (Merchants)
* **Demographics**: Owners and kitchen managers of eateries located around the university perimeter (e.g., *ABC Restaurant*, *City Food Corner*, *Campus Bites*).
* **Operational Challenges**: High peak-hour order surges during lecture lunch breaks and evening study periods lead to lost orders, kitchen bottlenecks, and inability to signal when specific food items run out.
* **Key Needs**: A secure hotel administrative portal, real-time order acceptance toggle, 1-click food item availability switcher, live order fulfillment pipeline (Pending → Accepted → Preparing → Ready → Out for Delivery → Delivered), menu management with photo uploads, and direct click-to-call student contact links.

---

### 1.2 Functional Requirements

| ID | Requirement Name | Description | Stakeholder |
| :--- | :--- | :--- | :--- |
| **FR-01** | **Frictionless Menu Exploration** | Filter dishes by meal period (Breakfast, Lunch, Dinner, All-Day) and category (Rice & Curry, Kottu, Biryani, Short Eats, Beverages) with real-time search. | Student |
| **FR-02** | **Zero-Registration Checkout** | Place orders without creating or remembering an account, providing only full name, phone number, and campus delivery location. | Student |
| **FR-03** | **Single-Hotel Cart Enforcement** | Restrict each cart to a single restaurant to prevent multi-kitchen delivery conflicts. Warn user and request confirmation before switching hotels. | Student / System |
| **FR-04** | **Unique Order Identifier** | Auto-generate unique, trackable identifiers formatted as `SEU-YYYYMMDD-XXXXX`. | System |
| **FR-05** | **Live Order Status Tracking** | Provide a public tracking page requiring Order Number and Phone Number to inspect status updates in real time. | Student |
| **FR-06** | **Hotel Secure Authentication** | Email and password authentication using `password_verify` and BCRYPT password hashing with active session governance. | Hotel Manager |
| **FR-07** | **Storefront Status Toggle** | Switch restaurant status between **Open** and **Paused/Closed** to control order intake dynamically. | Hotel Manager |
| **FR-08** | **Food Availability Toggle** | Mark dishes as **Available** or **Sold Out** instantly without deleting menu records. | Hotel Manager |
| **FR-09** | **Menu & Image Management** | Add, edit, and upload dish photographs and restaurant profile images (JPG, PNG, WebP up to 5MB). | Hotel Manager |
| **FR-10** | **Order Fulfillment Workflow** | Progress order states through: Pending → Accepted/Rejected → Preparing → Ready → Out for Delivery → Delivered. | Hotel Manager |

---

### 1.3 Non-Functional Requirements

1. **Security**: Complete immunization against SQL Injection via PDO parameterized statements; complete defense against Cross-Site Scripting (XSS) via `htmlspecialchars()` sanitization; and Cross-Site Request Forgery (CSRF) defense using cryptographic tokens stored in `$_SESSION`.
2. **Performance**: Vanilla codebase with zero compilation or heavy node modules; initial page loads under 1 second on mobile 3G/4G university networks.
3. **Usability & Accessibility**: Mobile-first responsive layout (320px to 1920px), accessible color contrast ratios, clear interactive feedback, touch-friendly navigation bars, and instant preview states for uploads.
4. **Reliability & Portability**: Dual-database abstraction supporting standard MySQL 8.0/MariaDB in XAMPP on port 3306 alongside an embedded, zero-configuration SQLite backup database (`seu_foodlink.sqlite`).

---

## Step 2: UI, UX, and Site Map Architecture

### 2.1 User Experience (UX) Philosophy
* **Low Friction Onboarding**: Students are hungry and in a hurry between lectures. Forcing an email verification or student registration flow introduces abandonment. SEU FoodLink provides a 2-step checkout flow from cart to confirmed order.
* **Error Prevention**: The cart immediately flags if a student attempts to mix items from two different restaurants, showing a clear, friendly confirmation modal before clearing the cart.
* **Campus Context Awareness**: The delivery location dropdown directly enumerates SEUSL landmarks (Villa 1–5, Boys' Hostels, Girls' Hostels, FAS, FAC, FE, FT, FMC, FIA) to prevent ambiguous delivery addresses.
* **Kitchen Operational Clarity**: The hotel dashboard features high-contrast status cards, audio-visual badges, and click-to-call links (`tel:+94...`) for fast contact with delivery couriers and students.

---

### 2.2 Site Map

```
SEU-FoodLink (Public / Student Site Map)
├── Home Page (index.php)
├── Explore Menu & Search (menu.php)
├── Restaurant Directory (hotels.php)
├── Restaurant Storefront Menu (hotel.php?id=...)
├── Shopping Cart (cart.php)
├── Checkout & Campus Location (checkout.php)
├── Order Confirmation (order-success.php)
├── Real-Time Order Tracking (track-order.php)
├── About System (about.php)
└── Contact & Emergency Lines (contact.php)

Hotel Partner Management Portal Site Map
├── Hotel Login (login.php)
├── Hotel Registration (register-hotel.php)
├── Management Dashboard (hotel/dashboard.php)
├── Dish Management (hotel/menu.php)
│   ├── Add New Menu Dish (hotel/add-menu.php)
│   └── Edit Menu Dish (hotel/edit-menu.php)
├── Live Incoming Orders (hotel/orders.php)
│   └── Order Invoice & Receipt (hotel/order-details.php)
├── Delivery Dispatch Kanban (hotel/deliveries.php)
├── Hotel Profile & Cover Photo (hotel/settings.php)
└── Secure Logout (logout.php)
```

---

## Step 3: Justification for Technology & Tools Selection

The technologies selected for SEU FoodLink directly align with the learning outcomes of the **MIT 22043** syllabus while fulfilling real-world engineering standards:

### 3.1 HTML5 & Semantic Elements
* **Why Selected**: Native HTML5 elements (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<footer>`, `<figure>`) provide optimal document hierarchy, enhance accessibility (ARIA standards), and eliminate div-soup.
* **Evaluation**: Eliminates client-side template engines, enabling search engines and assistive technologies to index and parse pages without overhead.

### 3.2 Vanilla CSS3 with Custom Design System
* **Why Selected**: Frameworks like Bootstrap or Tailwind add megabytes of unused utility classes, slow down initial render times, and enforce generic template aesthetics.
* **Evaluation**: Modern CSS3 features—including CSS Custom Properties (`--color-primary`, `--radius-md`), Flexbox, CSS Grid, and media queries—enable a high-performance, mobile-first responsive layout with zero external dependencies.

### 3.3 Vanilla JavaScript (ES6+)
* **Why Selected**: Using native DOM APIs (`fetch`, `FormData`, `addEventListener`, `FileReader`) avoids heavy external libraries (like jQuery) that add legacy weight.
* **Evaluation**: Enables asynchronous cart operations, real-time form validation with custom regex patterns, client-side photo previews, and responsive mobile drawer navigation at native browser execution speeds.

### 3.4 PHP 8.x (Server-Side Architecture)
* **Why Selected**: PHP is the foundational server-side language of the web, natively supported by all Apache web servers (such as XAMPP) without specialized build steps or runtimes.
* **Evaluation**:
  * **OOP Models & PDO**: `models/Hotel.php`, `models/Order.php`, and `models/MenuItem.php` encapsulate database queries using PHP Data Objects (PDO) with prepared statements.
  * **Session Security**: Session tokens, user roles, flash notifications, and CSRF token generation are cleanly governed in core PHP without framework magic.

### 3.5 MySQL 8.0 (Relational Database Management System)
* **Why Selected**: The order fulfillment workflow requires strict data consistency, ACID transaction guarantees, and foreign key constraints (`ON DELETE CASCADE`, `ON DELETE RESTRICT`).
* **Evaluation**: Configured with `InnoDB` storage engine and `utf8mb4` character set, ensuring support for Sinhala, Tamil, English, and modern emojis (`🍚`, `🥘`, `🍛`) across all columns.
* **Dual-Engine SQLite Backup**: In addition to MySQL, `config/database.php` incorporates an automatic fallback to `seu_foodlink.sqlite`. If an evaluator opens the project without a running MySQL instance, the application operates seamlessly.

### 3.6 Visual Studio Code
* **Why Selected**: The recommended IDE for MIT 22043. VS Code provides integrated terminal debugging, PHP Intelephense linting, Git version control integration, and Markdown documentation rendering.

---

## Step 4: Database Design & Schema Specification

The relational schema consists of 5 normalized tables in Third Normal Form (3NF):

```
+-------------------------------------------------------------+
|                         seu_foodlink                        |
+-------------------------------------------------------------+
         |
         +---> hotels (hotel_id, hotel_name, email, phone, ...)
         |        |
         |        +---> menu_items (item_id, hotel_id, category_id, price, ...)
         |        |        ^
         |        |        |
         |        |     categories (category_id, category_name, icon)
         |        |
         |        +---> orders (order_id, hotel_id, order_number, total, ...)
         |                 |
         |                 +---> order_items (order_item_id, order_id, item_id, ...)
```

---

## Step 5: Testing, Security & Verification Matrix

| Test Category | Test Case Description | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- |
| **Security** | SQL Injection attempt in login email field (`' OR '1'='1`) | Query blocked by PDO prepared statement; login rejected. | Safely rejected; zero vulnerability. | **PASS** |
| **Security** | XSS payload entered into delivery location input (`<script>alert(1)</script>`) | Script tags sanitized by `htmlspecialchars()` before rendering. | Safely encoded as plain text; no script execution. | **PASS** |
| **Security** | CSRF attack on order-taking toggle form | Request fails CSRF validation due to missing or mismatched token. | Rejected with HTTP 403 / flash error. | **PASS** |
| **Business Logic** | Attempting to add dishes from two different hotels to cart | Modal popup alerts user and requests confirmation to clear previous cart. | Previous hotel items preserved unless user confirms switch. | **PASS** |
| **Business Logic** | Ordering from a hotel marked "Closed/Paused" | Checkout blocked; informative warning displayed to student. | Order prevented; clear user message shown. | **PASS** |
| **Data Integrity** | Placing order with multiple line items | Database transaction ensures `orders` and `order_items` succeed together or roll back. | Atomicity maintained; zero orphan records. | **PASS** |
| **Media Upload** | Hotel updates restaurant photo via Settings | Image validated for type (JPG/PNG/WebP) and size (<5MB); saved to uploads directory. | Profile photo updated immediately on frontend. | **PASS** |
| **Encoding** | Category emojis displayed in browser chips | Icons rendered as 🍚, 🥘, 🍛, 🥟, 🥤, 🍳 without `????` character corruptions. | Clean, full-color emojis rendered across all clients. | **PASS** |

---

## Step 6: Submission Packaging Instructions (WinRAR)

As specified in the assignment guidelines:
1. Ensure the root directory contains the complete source code, database dumps (`database/reload_all.sql`, `database/seu_foodlink.sql`), and the `Readme.txt` file.
2. In Windows File Explorer, right-click the root project folder `SEU-FoodLink`.
3. Select **WinRAR** → **Add to archive...**.
4. Set the archive format to **RAR** (or **ZIP**).
5. Name the archive strictly according to your University Registration Number and Index Number:
   ```
   [Registration_No]_[Index_No].rar
   ```
   *Example*: `SEU_IS_2020_045_12345.rar`
6. Hand over the WinRAR package together with this printed/compiled report to **Mr. G.A. Sumanesekara, TO** at the **DMIT Lab** on or before the due date.

---
*Report Compiled for South Eastern University of Sri Lanka — Department of Management and Information Technology.*
