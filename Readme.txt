================================================================================
SOUTH EASTERN UNIVERSITY OF SRI LANKA
FACULTY OF MANAGEMENT AND COMMERCE
DEPARTMENT OF MANAGEMENT AND INFORMATION TECHNOLOGY

COURSE CODE: MIT 22043 - Web Application Development
ACADEMIC YEAR: 2023/2024, 2026 (Semester - II)
ASSIGNMENT: #04 Individual Web Application Development Project
PROJECT TITLE: SEU FoodLink - University Food Ordering & Delivery Management System
SUBMISSION TO: Mr. G.A. Sumanesekara, TO (DMIT Lab)
================================================================================

STUDENT INFORMATION:
--------------------------------------------------------------------------------
Student Name: [Your Full Name Here]
Registration No: [Your Registration Number Here, e.g., SEU/IS/XXXX/XXX]
Index No: [Your Index Number Here]
Submission Date: 21.11.2026

================================================================================
1. PROJECT OVERVIEW
================================================================================
SEU FoodLink is a web-based food ordering and delivery management system 
specifically customized for South Eastern University of Sri Lanka (SEUSL) students 
and local restaurants operating in Oluvil and surrounding areas.

Key Capabilities:
- Zero-Registration for Students: Quick guest ordering without account barriers.
- Real-Time Food Availability Control: Hotels can mark items available/sold out.
- Order Taking Toggle: Hotels can switch their restaurant status between Open and Paused.
- Single-Hotel Cart Rule: Prevents logistical delivery mix-ups between kitchens.
- Campus Delivery Locations: Pre-configured hostels (Villa 1-5, Boys/Girls Hostels) 
  and academic faculties (FAS, FAC, FE, FT, FMC, FIA).
- Live Order Tracking: Students track their order status via unique Order Number and Phone.
- Kanban Order Fulfillment: Hotel dashboard for Pending -> Accepted -> Preparing -> Ready -> Out for Delivery -> Delivered.

================================================================================
2. TECHNOLOGIES USED
================================================================================
- Frontend: HTML5 (Semantic), CSS3 (Custom Responsive Design System), JavaScript (ES6+)
- Backend: PHP 8.x (Modular MVC Architecture, OOP Models, Secure Session Auth)
- Database: MySQL 8.0 (InnoDB, Foreign Keys, Transactions, utf8mb4 character set)
  + SQLite Fallback (Zero-configuration backup database: seu_foodlink.sqlite)
- Development Tool: Visual Studio Code

================================================================================
3. SYSTEM REQUIREMENTS & RUNNING INSTRUCTIONS (XAMPP)
================================================================================
Prerequisites:
- Windows PC with XAMPP (Apache + MySQL with PHP 8.x installed)

STEP 1: PLACE PROJECT IN HTDOCS
Copy the entire "SEU-FoodLink" folder into:
C:\xampp\htdocs\SEU-FoodLink

STEP 2: START XAMPP SERVICES
Open XAMPP Control Panel and start:
- Apache
- MySQL

STEP 3: CREATE DATABASE IN PHPMYADMIN
1. Open web browser and visit: http://localhost/phpmyadmin/
2. Click "New" on the left menu.
3. Database Name: seu_foodlink
4. Collation: utf8mb4_unicode_ci
5. Click "Create".

STEP 4: IMPORT DATABASE DATA
1. Select the "seu_foodlink" database.
2. Click the "Import" tab at the top.
3. Click "Choose File" and select:
   C:\xampp\htdocs\SEU-FoodLink\database\reload_all.sql
4. Click "Import" / "Go" at the bottom.
(All categories with emojis, 3 hotels, and 25 food items will be imported).

STEP 5: OPEN THE APPLICATION
Open your browser and navigate to:
http://localhost/SEU-FoodLink/

*NOTE ON ZERO-CONFIG BACKUP:
If MySQL is not started or not configured, the system automatically detects this 
and connects seamlessly to the included SQLite database (database/seu_foodlink.sqlite). 
It works immediately out-of-the-box!

================================================================================
4. DEFAULT LOGIN CREDENTIALS (HOTEL PARTNER PORTAL)
================================================================================
Login Page URL: http://localhost/SEU-FoodLink/login.php

Hotel 1: ABC Restaurant
- Email: abc@restaurant.com
- Password: Test@1234

Hotel 2: City Food Corner
- Email: cityfood@gmail.com
- Password: Test@1234

Hotel 3: Campus Bites
- Email: campusbites@gmail.com
- Password: Test@1234

* Students do NOT need to log in. They can browse and order immediately.

================================================================================
5. SUBMISSION PACKAGING (WINRAR)
================================================================================
As instructed by the assignment sheet:
1. Compress this entire project folder into a WinRAR (.rar) archive.
2. Name the archive file with your Registration No. and Index No.:
   Example: [Reg_No]_[Index_No].rar
3. Submit the file along with the written project report at the DMIT Lab.
================================================================================
