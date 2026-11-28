# SEU FoodLink 🍱

> **University Food Ordering and Delivery Management System**  
> Specially designed for **South Eastern University of Sri Lanka (SEUSL)** students and surrounding restaurants.  
> *Beginner-friendly full-stack web application built with vanilla PHP, MySQL, HTML5, CSS3, and JavaScript.*

---

## 📌 Project Overview

Students at South Eastern University of Sri Lanka frequently order meals from hotels and eateries surrounding the campus. Traditionally, this is handled through phone calls, causing misheard orders, lack of centralized menus, repeated calls about food availability, and order status uncertainty.

**SEU FoodLink** solves these problems with a centralized, lightweight platform:
- **Zero Registration for Students**: Students can browse, add to cart, and place orders without creating an account.
- **Cash on Delivery Only**: Transparent pricing with **Rs. 0.00** delivery fees.
- **One Hotel per Order Rule**: Simplifies kitchen dispatch and prevents multi-restaurant delivery mix-ups.
- **Unique Trackable Order Numbers**: Generates identifiable reference codes (`SEU-YYYYMMDD-XXXXX`).
- **Real-Time Food Availability Control**: Hotels can mark items **Available** or **Sold Out** with one click.
- **Order Taking Toggle**: Hotels can switch between **Open** and **Paused/Closed** for incoming orders.
- **Direct Telephone Links**: Click-to-call `tel:` links for immediate communication between hotel and customer.
- **Dedicated Delivery Management**: Kanban-style status workflow: Pending → Accepted → Preparing → Ready → Out for Delivery → Delivered.

---

## 🛠️ Technology Stack

| Technology | Purpose |
| :--- | :--- |
| **HTML5** | Semantic structure of web pages |
| **CSS3** | Modern responsive design system (Mobile-First, Flexbox & CSS Grid) |
| **JavaScript** | Client-side validation, live search, cart interactions & conflict modals |
| **PHP (8.x)** | Server-side business logic, session auth, validation & MVC structure |
| **MySQL (8.0)** | Relational database (InnoDB, Foreign Keys, Transactions) |
| **SQLite (Fallback)**| Embedded zero-config database (`seu_foodlink.sqlite`) with auto-seeding |
| **Docker** | Containerized development environment (MySQL 8, PHP 8.2 Apache, phpMyAdmin) |
| **XAMPP** | Standard local deployment environment (Apache + MySQL + phpMyAdmin) |

---

## 🚀 Running the Project

The application is engineered with **dual-environment compatibility**: it runs out-of-the-box in **Docker** and in standard **XAMPP / PHP** setups.

### Option 1: Running with Docker (Recommended)

Make sure Docker Desktop is running, then run:

```bash
docker compose up -d
```

| Service | URL | Credentials |
|---------|-----|-------------|
| **SEU FoodLink (App)** | http://localhost:8080 | Students: Guest access<br>Hotels: `abc@restaurant.com` / `Test@1234` |
| **phpMyAdmin** | http://localhost:8081 | Server: `db`, User: `root`, Pass: `root` |
| **MySQL Database** | `127.0.0.1:3307` | Database: `seu_foodlink`, User: `seu_user`, Pass: `seu_pass` |

### Option 2: Running with PHP Built-in Server (Zero-Config SQLite)

Thanks to the integrated **SQLite auto-fallback**, the PHP backend can also run immediately without Docker:

```bash
php -S localhost:8000
```
Open `http://localhost:8000/`. `config/database.php` will automatically detect MySQL status and seamlessly connect to `database/seu_foodlink.sqlite` populated with all 3 hotels, 25 menu items, demo orders, and authentic food photography.
| :--- | :--- | :--- |
| **Web Application** | `http://localhost:8080` | Guest / Hotel accounts below |
| **phpMyAdmin** | `http://localhost:8081` | Server: `db`, User: `root`, Password: `root` |
| **MySQL Host Port** | `127.0.0.1:3307` | User: `seu_user`, Password: `seu_pass`, DB: `seu_foodlink` |

---

### Option B: Handover & Deployment on XAMPP (Client Setup)

When delivering this project to your client or lecturer for testing on XAMPP:

1. **Copy Project Folder**:
   Copy the `SEU-FoodLink` folder into your XAMPP web root:
   ```
   C:\xampp\htdocs\SEU-FoodLink\
   ```
2. **Start Services**:
   Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Open phpMyAdmin**:
   Navigate to `http://localhost/phpmyadmin/` in your web browser.
4. **Create Database**:
   Create a new database named `seu_foodlink` with collation `utf8mb4_unicode_ci`.
5. **Import Schema & Seed Data**:
   - Click the **Import** tab in phpMyAdmin.
   - Choose `database/seu_foodlink.sql` and click **Import**.
   - Choose `database/seed_data.sql` and click **Import**.
6. **Access the Website**:
   Open your browser to:
   ```
   http://localhost/SEU-FoodLink/
   ```

> 💡 **Smart Auto-Detection**: `config/database.php` automatically detects whether it is running inside Docker or XAMPP and adjusts hostnames, ports, and base URLs dynamically. No configuration edits are necessary!

---

## 🔑 Demo & Evaluation Accounts

Pre-seeded hotel partner accounts for testing:

| Hotel Name | Email Address | Password | Order Taking Status |
| :--- | :--- | :--- | :--- |
| **ABC Restaurant** | `abc@restaurant.com` | `Test@1234` | **Open** (Accepting Orders) |
| **City Food Corner** | `cityfood@gmail.com` | `Test@1234` | **Open** (Accepting Orders) |
| **Campus Bites** | `campusbites@gmail.com` | `Test@1234` | **Closed** (Testing order block) |

---

## 🌿 Git Branching Strategy

This project follows professional Git branching best practices:

- **`main`**: Production-ready, fully tested deliverable branch for the client.
- **`develop`**: Integration branch for active feature consolidation.
- **Feature Branches**:
  - `feature/database-and-architecture`: Database schema, seed data, Docker & XAMPP config, MVC models.
  - `feature/auth-and-hotel-management`: Hotel registration, login, session auth, menu CRUD, order toggle.
  - `feature/student-ordering-system`: Public exploration, cart logic, one-hotel-per-order rule, checkout.
  - `feature/order-delivery-tracking`: Hotel order management, delivery dispatch board, student order tracking.
  - `feature/ui-ux-design-system`: Mobile-first CSS design system, Inter typography, warm marketplace styling.

---

## 📁 Source Code Organization

```
SEU-FoodLink/
│
├── config/
│   └── database.php             # Dynamic PDO connection (Docker + XAMPP auto-detect)
│
├── models/
│   ├── Hotel.php                # Hotel entity operations & dashboard KPI statistics
│   ├── Category.php             # Food categories queries
│   ├── MenuItem.php             # Menu CRUD, availability toggle, search & filter
│   └── Order.php                # Order creation, transaction handling, tracking & status
│
├── controllers/
│   ├── AuthController.php       # Hotel registration, login, logout
│   ├── HotelController.php      # Profile updates, order-taking toggle switch
│   ├── MenuController.php       # Food item add, edit, delete, image upload
│   └── OrderController.php      # Checkout processing, tracking lookup, status transitions
│
├── views/
│   └── layouts/
│       ├── header.php           # Student desktop navigation & header
│       ├── footer.php           # Student mobile 4-tab bottom navigation & footer
│       ├── hotel-header.php     # Hotel dashboard top navigation & order status toggle
│       ├── hotel-sidebar.php    # Hotel desktop management sidebar
│       └── hotel-footer.php     # Hotel mobile 5-tab bottom navigation & scripts
│
├── includes/
│   ├── auth-check.php           # Session guard for hotel management routes
│   ├── functions.php            # Dynamic URL resolver, CSRF helpers, price formatting
│   └── validation.php           # Input sanitization, phone (Sri Lankan format) & password rules
│
├── assets/
│   ├── css/
│   │   ├── style.css            # Core design system tokens (colors, typography, components)
│   │   ├── student.css          # Food discovery, cards, cart table, checkout, tracking timeline
│   │   └── dashboard.css        # Stats KPI cards, order cards, delivery columns
│   ├── js/
│   │   ├── main.js              # Toast notifications, copy-to-clipboard, auto-dismiss alerts
│   │   ├── cart.js              # AJAX add-to-cart, quantity adjusters, one-hotel conflict modal
│   │   ├── search.js            # Instant live filtering on food explore page
│   │   └── validation.js        # Form validation rules (10-digit mobile, passwords)
│   └── images/
│       ├── logo.svg             # Official pin & cutlery brand logo
│       ├── tea.jpg              # Authentic Ceylon milk tea photography
│       ├── faluda.jpg           # Authentic rose syrup Faluda & ice cream
│       ├── milo.jpg             # Authentic chilled Milo beverage
│       ├── lime-juice.jpg       # Authentic fresh iced lime juice
│       ├── chicken-rice.jpg     # Authentic Sri Lankan rice & curry dish
│       ├── chicken-kottu.jpg    # Authentic shredded godamba chicken kottu
│       ├── chicken-biryani.jpg  # Authentic fragrant chicken biryani
│       ├── egg-roti.jpg         # Authentic pan-roasted egg roti
│       ├── string-hoppers.jpg   # Authentic steamed string hoppers & curry
│       ├── short-eats.jpg       # Authentic golden Sri Lankan short eats
│       ├── hotel-abc.jpg        # ABC Restaurant warm dining interior
│       ├── hotel-city.jpg       # City Food Corner outdoor patio dining
│       └── hotel-campus.jpg     # Campus Bites restaurant dining area
│
├── database/
│   ├── seu_foodlink.sql         # Database schema (5 tables, indexes, constraints)
│   └── seed_data.sql            # Initial categories, sample hotels, food dishes, orders
│
├── index.php                    # Public homepage with search, categories & popular dishes
├── hotels.php                   # All hotels directory with open/closed filter
├── hotel.php                    # Hotel menu page with category & meal period filters
├── menu.php                     # Global food search & multi-attribute filter page
├── cart.php                     # Student shopping cart with quantity controls
├── cart-action.php              # Cart action handler (Add, Update, Remove, Clear)
├── checkout.php                 # Customer details & Cash on Delivery confirmation
├── order-success.php            # Generated order number receipt & copy button
├── track-order.php              # Real-time order progress timeline tracking
├── login.php                    # Hotel partner login
├── register-hotel.php           # Hotel partner registration
├── logout.php                   # Session termination
├── docker-compose.yml           # Docker development orchestration
└── README.md                    # Complete project documentation
```

---

## 📊 Database Design (ER Diagram Summary)

1. **`hotels`**: `hotel_id` (PK), `hotel_name`, `owner_name`, `email` (UNIQUE), `phone`, `address`, `password_hash`, `is_accepting_orders`, `created_at`.
2. **`categories`**: `category_id` (PK), `category_name` (UNIQUE), `icon`.
3. **`menu_items`**: `item_id` (PK), `hotel_id` (FK), `category_id` (FK), `item_name`, `description`, `price`, `meal_period` (`breakfast`, `lunch`, `dinner`, `all_day`), `is_available`, `image_path`.
4. **`orders`**: `order_id` (PK), `order_number` (UNIQUE), `hotel_id` (FK), `customer_name`, `customer_phone`, `delivery_location`, `total_amount`, `order_status` (`pending`, `accepted`, `preparing`, `ready`, `out_for_delivery`, `delivered`, `rejected`, `cancelled`).
5. **`order_items`**: `order_item_id` (PK), `order_id` (FK), `item_id` (FK, nullable), `item_name`, `unit_price`, `quantity`, `subtotal`.

> **Data Integrity Rule**: Item names and unit prices are snapshot into `order_items` at purchase time so future menu edits never alter historical receipts. Orders and order items are wrapped in atomic database transactions (`beginTransaction` / `commit` / `rollBack`).

---

## 🔒 Security Practices

- **SQL Injection Prevention**: 100% PDO prepared statements across all models and queries.
- **Password Security**: Bcrypt password hashing using PHP's native `password_hash()` and `password_verify()`.
- **Cross-Site Scripting (XSS)**: All user inputs escaped using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **CSRF Protection**: Cryptographic CSRF tokens generated per session and validated on sensitive POST requests.
- **Authorization & Ownership**: Hotel pages verify session authenticity and ensure hotels can only modify their own items and orders (`hotel_id = :hotel_id`).
- **Privacy Protection**: Order tracking requires both the unique order reference code AND the customer's mobile number.

---

## 🎓 University Assessment Alignment

Developed according to fundamental software engineering, web development, and UI/UX principles for university evaluation:
- Clean 3-layer architecture without bulky third-party dependencies.
- Demonstrates HTML5 semantic elements, CSS3 design tokens and responsive media queries, JavaScript event-driven DOM manipulation, and PHP/MySQL data transactions.
