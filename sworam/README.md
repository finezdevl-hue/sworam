# SWORAM Website - Setup Guide

## Southwest Washington and Oregon Association of Malayalies

---

## 🚀 Quick Setup

### 1. Requirements
- PHP 7.4+ (PDO + PDO_MySQL extension)
- MySQL 5.7+ / MariaDB 10.3+
- Apache with mod_rewrite enabled
- Shared hosting or local server (XAMPP, WAMP, MAMP, Laragon)

---

### 2. Database Setup

1. Create a MySQL database (e.g., `sworam_db`)
2. Import the SQL file:
   ```
   mysql -u root -p sworam_db < config/schema.sql
   ```
   Or import via phpMyAdmin.

---

### 3. Configure Database Connection

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sworam_db');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

---

### 4. File Permissions

Set write permissions on the uploads folder:
```bash
chmod -R 755 uploads/
```

---

### 5. Upload to Server

Upload all files to your hosting `public_html` or subdirectory.

If in a subdirectory (e.g., `/sworam/`), update `admin/includes/auth.php`:
```php
function getAdminBase() {
    return '/sworam/admin/';
}
```

---

### 6. Admin Panel Access

- URL: `http://yourdomain.com/admin/`
- Default credentials:
  - **Username:** `admin`
  - **Password:** `password` *(change immediately after login!)*

> **Important:** Change the admin password after first login via Admin → Profile.

---

## 📁 Folder Structure

```
sworam/
├── admin/                 # Admin panel
│   ├── includes/          # Admin header/footer/auth
│   ├── dashboard.php
│   ├── events.php
│   ├── news.php
│   ├── activities.php
│   ├── members.php
│   ├── gallery.php
│   ├── products.php
│   ├── messages.php
│   ├── pages.php
│   ├── settings.php
│   ├── profile.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/style.css      # Main site CSS
│   ├── css/admin.css      # Admin panel CSS
│   ├── js/main.js         # Main site JS
│   └── js/admin.js        # Admin JS
├── config/
│   ├── database.php       # DB connection
│   ├── functions.php      # Helper functions
│   └── schema.sql         # Database schema
├── includes/
│   ├── header.php         # Site header/nav
│   └── footer.php         # Site footer
├── pages/
│   ├── about.php
│   ├── events.php
│   ├── news.php
│   ├── activities.php
│   ├── members.php
│   ├── gallery.php
│   ├── shop.php
│   ├── contact.php
│   ├── privacy.php
│   └── terms.php
├── uploads/               # User-uploaded images
│   ├── events/
│   ├── news/
│   ├── activities/
│   ├── members/
│   ├── gallery/
│   ├── products/
│   └── logo/
├── index.php              # Home page
└── .htaccess              # Apache config
```

---

## 🎨 Design

- **Primary Color:** Kerala Green (#1a6b4a)
- **Accent:** Warm Orange/Saffron (#c8702d)
- **Typography:** Playfair Display (headings) + DM Sans (body)
- **Theme:** Light, elegant, community-focused

---

## ✅ Features

**Public Website:**
- Home page with hero, events, news, activities, gallery, members
- Events with upcoming/past filter and ticket button
- News with article detail view
- Photo gallery with album filter and lightbox
- Community shop with external buy links
- Contact form with message storage
- About, Mission, History pages
- Privacy Statement & Terms of Use

**Admin Panel:**
- Secure login system
- Dashboard with statistics
- Full CRUD for Events, News, Activities, Members, Gallery, Products
- Contact message inbox with read/unread status
- Page content editor (About, Privacy, Terms, etc.)
- Site settings (logo, contact info, social links, SEO, hero text)
- Admin password change

---

## 🔒 Security

- PDO prepared statements (SQL injection protection)
- Password hashing with bcrypt
- Session-based authentication
- Directory listing disabled
- Sensitive files blocked via .htaccess
- File upload validation (type & size)

---

## 📱 Responsive

Fully responsive — tested on mobile, tablet, and desktop.

---

*Built with Core PHP, MySQL, Bootstrap 5, and ❤️ for the SWORAM community.*
