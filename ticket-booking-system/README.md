# 🎫 Ticket Booking System — College Project

A comprehensive, full-stack **Ticket Booking System** built with **HTML, CSS, JavaScript, PHP, and MySQL** designed as a college level project submission. It provides end-to-end booking logic, account management, session auth guards, automated capacity deductions, financial analytics, and full CRUD admin portals.

---

## 🎨 Design & Aesthetic Features

- **Glassmorphism Panels & Cards**: Beautiful semi-transparent frosted cards and grids using blur filters.
- **Vibrant Gradient Theme**: Sleek neon-purple and magenta accents tailored for modern dark/light layouts.
- **Micro-Animations**: Animated counters, page entry transitions, hover overlays, and responsive hamburger animations.
- **Universal Responsiveness**: Mobile-first grid layouts supporting phones, tablets, and desktop resolutions.

---

## 📁 Project Architecture & Directories

```
ticket-booking-system/
├── index.php                  # Home/Landing page (featured events, categories, guides)
├── config/
│   ├── database.php           # Database credentials & connection parameters
│   └── session.php            # Session validation guards & roles checks
├── database/
│   └── setup.sql              # Database creation queries & pre-loaded seed data
├── auth/
│   ├── login.php              # Sign-In UI interface card
│   ├── register.php           # Sign-Up user account creation card
│   ├── logout.php             # Session destructions controller
│   └── auth_handler.php       # Sign-in/Sign-up backend POST requests processing
├── user/
│   ├── dashboard.php          # Personal account stats, booking records history
│   ├── events.php             # Search, sort, and categories filter catalog
│   ├── event_detail.php       # Event description detail, pricing & seating meters
│   ├── book_ticket.php        # Ticket quantity selector, simulated payments page
│   ├── booking_confirm.php    # Success e-ticket page with simulated print barcode
│   ├── my_bookings.php        # Booking history list with cancel buttons
│   ├── cancel_booking.php     # Seat capacity restore, cancellation controller
│   ├── profile.php            # Edit profile details & password hashing modifications
│   └── contact.php            # Feedback and inquiries form
├── admin/
│   ├── index.php              # Control dashboard (Chart.js sales line charts, doughnut graphs)
│   ├── manage_events.php      # Scheduled list of events, toggle active, delete events
│   ├── add_event.php          # Event publish form (category & venue selectors)
│   ├── edit_event.php         # Pre-populated event modification wizard
│   ├── delete_event.php       # Delete event cascades controller
│   ├── manage_bookings.php    # List of users bookings, admin overrides cancel actions
│   ├── manage_users.php       # Registered members list, administrative toggle keys
│   ├── manage_venues.php      # Venues CRUD controller mapping locations & capacities
│   ├── manage_categories.php  # Category genre tags CRUD mapping icons
│   ├── reports.php            # Date range financial sales analysis reports
│   └── messages.php           # Student feedback inquiries inbox list
├── includes/
│   ├── header.php             # User pages responsive header dropdown navbar
│   ├── footer.php             # Multicolumn details categories links footer
│   ├── admin_header.php       # Admin sidebar portal navigation panels
│   └── functions.php          # CSRF controls, date filters, currency markers, helpers
├── assets/
│   ├── css/
│   │   ├── style.css          # Core design tokens stylesheet
│   │   ├── admin.css          # Dark mode admin portal layout styles
│   │   └── auth.css           # Dual-pane auth cards layouts styles
│   └── js/
│       ├── main.js            # Counters, sliders, print receipts triggers
│       ├── validation.js      # Password checkers, contact validations rules
│       └── admin.js           # Admin table live filter inputs, alert timers
```

---

## 🛠️ Step-by-Step Installation Guide (XAMPP Setup)

### 1. Download & Launch XAMPP
Ensure you have downloaded and installed **XAMPP** (or WAMP/MAMP) on your system. Open the XAMPP Control Panel and start the **Apache** (Web Server) and **MySQL** (Database Server) modules.

### 2. Place Project Files
Copy the entire `ticket-booking-system/` directory and place it inside your server's root directory:
- **Windows (XAMPP)**: `C:\xampp\htdocs\ticket-booking-system\`
- **Mac (XAMPP)**: `/Applications/XAMPP/xamppfiles/htdocs/ticket-booking-system/`

### 3. Setup the Database
1. Open your browser and navigate to the database manager: `http://localhost/phpmyadmin/`
2. Click on the **SQL** tab.
3. Open the file [setup.sql](file:///C:/Users/SAJIDALI/.gemini/antigravity-ide/scratch/ticket-booking-system/database/setup.sql) located inside `ticket-booking-system/database/setup.sql`.
4. Copy the entire contents of `setup.sql`, paste it into phpMyAdmin's SQL query execution editor block, and click **Go**.
5. This will automatically create the database `ticket_booking_db` and load it with structural tables, foreign keys, indexes, and sample seed data (events, venues, categories, admin keys).

### 4. Verify Database Credentials
If your MySQL user password differs from the default (username: `root`, password: empty `""`), you can adjust it in the database configuration file:
- Open [database.php](file:///C:/Users/SAJIDALI/.gemini/antigravity-ide/scratch/ticket-booking-system/config/database.php) located at `ticket-booking-system/config/database.php`.
- Modify the DB_USER or DB_PASS constants.

### 5. Access the Web Application
Open your browser and navigate to:
- **User Booking Portal**: `http://localhost/ticket-booking-system/`
- **Login Credentials** (loaded from seeds):
  - **Regular User**: `john@example.com` | Password: `admin123`
  - **Administrator**: `admin@ticketbook.com` | Password: `admin123`

---

## 🔒 Security Practices Covered

- **SQL Injection Prevention**: All queries using variables are executed via PHP MySQLi **Prepared Statements** (`$stmt->prepare()`).
- **Encrypted Password Storage**: Passwords are saved as one-way secure hashes using PHP's industry-standard `password_hash()` (bcrypt).
- **CSRF Verification Protection**: Submitting forms triggers randomized transaction tokens validation checking.
- **XSS Sanitization Filters**: Inputs display mapping are passed via `htmlspecialchars()` sanitizers.
- **Session Authentication Guards**: Admin endpoints require administrative flags check verification.

---

## 🎓 College Submission Recommendations

When submitting this project:
1. Export the database schema using phpMyAdmin and place it alongside this project report.
2. Highlight the **Database ER diagram** relationships (Users make Bookings, Venues host Events, Events belong to Categories, Payments belong to Bookings).
3. Showcase the **Chart.js** integrations in the admin dashboard as advanced frontend analytics capability.
