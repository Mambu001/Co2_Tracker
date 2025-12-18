# CO2 Tracker - Documentation

## 📋 Table of Contents

1. [Project Overview](#project-overview)
2. [Features](#features)
3. [System Requirements](#system-requirements)
4. [Installation Guide](#installation-guide)
5. [User Roles & Permissions](#user-roles--permissions)
6. [Project Structure](#project-structure)
7. [Database Schema](#database-schema)
8. [API Reference](#api-reference)
9. [Configuration](#configuration)
10. [Troubleshooting](#troubleshooting)

---

## 🌍 Project Overview

**CO2 Tracker** is a comprehensive web-based environmental awareness and personal sustainability management system. It helps individuals monitor, understand, and reduce their daily carbon emissions through activity tracking, analytics, and educational content.

### Live Demo
- **URL:** http://169.239.251.102:341/~mabinty.mambu
- **Admin Login:** `admin` / `admin123`

---

## ✨ Features

### For Regular Users
- ✅ Track daily carbon-emitting activities (transport, energy, food, waste)
- ✅ View personal analytics and emission trends
- ✅ Access educational content on sustainability
- ✅ Message peer coaches for guidance
- ✅ Request role upgrades

### For Peer Coaches
- ✅ Monitor assigned users' progress
- ✅ Send motivational messages
- ✅ View coaching analytics

### For Environmental Officers
- ✅ Manage educational content
- ✅ Update emission factors
- ✅ View system-wide analytics

### For Administrators
- ✅ Full user management (create, edit, delete, suspend)
- ✅ Role assignment and approval
- ✅ Coach-user assignments
- ✅ Contact message management
- ✅ System settings configuration

---

## 💻 System Requirements

| Component | Requirement |
|-----------|-------------|
| Web Server | Apache 2.4+ with mod_rewrite |
| PHP | 7.4 or higher |
| Database | MySQL 8.0+ |
| Browser | Chrome, Firefox, Safari, Edge (modern versions) |

---

## 🚀 Installation Guide

### Step 1: Clone/Upload Files
Upload all project files to your web server's document root.

### Step 2: Database Setup
1. Create a new MySQL database
2. Import the schema:
   ```sql
   mysql -u username -p database_name < database/database.sql
   ```

### Step 3: Configure Application
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'your_database');
```

Edit `config/config.php`:
```php
define('SITE_URL', 'http://your-domain.com/path');
```

### Step 4: Set Permissions
```bash
chmod -R 755 /path/to/project
```

### Step 5: Access Application
Navigate to your configured URL and login with:
- **Username:** `admin`
- **Password:** `admin123`

---

## 👥 User Roles & Permissions

| Role | Permissions |
|------|-------------|
| **User** | Track activities, view personal analytics, access education, message coaches |
| **Peer Coach** | All user permissions + manage assigned users, send guidance |
| **Environmental Officer** | All user permissions + manage content, update emission factors |
| **Admin** | Full system access, user management, role assignments |

---

## 📁 Project Structure

```
co2-tracker/
├── admin/                  # Admin panel pages
│   ├── analytics.php       # System analytics
│   ├── coaches.php         # Coach management
│   ├── contact-messages.php# Contact messages
│   ├── index.php           # Admin dashboard
│   ├── role-requests.php   # Role upgrade requests
│   ├── settings.php        # System settings
│   └── users.php           # User management
│
├── api/                    # API endpoints
│   └── get-activity-types.php
│
├── assets/                 # Static resources
│   ├── css/style.css       # Main stylesheet
│   ├── js/bootstrap-fix.js # JavaScript utilities
│   └── images/             # Image assets
│
├── auth/                   # Authentication
│   ├── login.php           # User login
│   ├── logout.php          # User logout
│   └── register.php        # User registration
│
├── coach/                  # Peer coach pages
│   └── my-users.php        # Manage assigned users
│
├── config/                 # Configuration
│   ├── config.php          # Site configuration
│   └── database.php        # Database connection
│
├── database/               # Database files
│   └── database.sql        # Schema and seed data
│
├── docs/                   # Documentation
│   └── README.md           # This file
│
├── includes/               # Shared components
│   ├── footer.php          # Page footer
│   ├── functions.php       # Helper functions
│   ├── header.php          # Logged-in header
│   └── public-header.php   # Public header
│
├── officer/                # Environmental officer pages
│   ├── analytics.php       # Officer analytics
│   ├── content.php         # Content management
│   └── emission-factors.php# Emission factor management
│
├── pages/                  # Public pages
│   ├── about.php           # About us
│   ├── contact.php         # Contact form
│   ├── privacy-policy.php  # Privacy policy
│   ├── services.php        # Our services
│   └── terms-of-service.php# Terms of service
│
├── user/                   # User pages
│   ├── activities.php      # Activity logging
│   ├── analytics.php       # Personal analytics
│   ├── education.php       # Educational content
│   ├── messages.php        # Coach messages
│   ├── profile.php         # User profile
│   └── request-role-upgrade.php
│
├── index.php               # Landing page
├── dashboard.php           # Main dashboard
└── README.md               # Project readme
```

---

## 🗄️ Database Schema

### Tables Overview

| Table | Description |
|-------|-------------|
| `users` | User accounts and profiles |
| `activity_logs` | Carbon emission activity records |
| `emission_factors` | CO2 emission multipliers by activity |
| `educational_content` | Articles and resources |
| `coach_messages` | Messages from coaches to users |
| `user_message_replies` | User replies to coach messages |
| `contact_messages` | Contact form submissions |
| `role_upgrade_requests` | Role change requests |
| `system_settings` | Application settings |

### Key Relationships
- Users → Activity Logs (one-to-many)
- Users → Coach Messages (one-to-many)
- Coaches → Users (one-to-many assignment)
- Activity Types → Emission Factors (one-to-one)

---

## 🔌 API Reference

### GET /api/get-activity-types.php
Returns available activity types for logging.

**Response:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "category": "transport", "name": "Car - Petrol", "unit": "km"},
    {"id": 2, "category": "transport", "name": "Car - Diesel", "unit": "km"}
  ]
}
```

---

## ⚙️ Configuration

### Site Configuration (`config/config.php`)
```php
define('SITE_NAME', 'CO2 Tracker');      // Application name
define('SITE_URL', 'http://...');        // Base URL
define('TIMEZONE', 'UTC');               // Default timezone
```

### Database Configuration (`config/database.php`)
```php
define('DB_HOST', 'localhost');          // Database host
define('DB_USER', 'username');           // Database user
define('DB_PASS', 'password');           // Database password
define('DB_NAME', 'database');           // Database name
```

---

## 🔧 Troubleshooting

### Common Issues

**1. "Access Denied" Database Error**
- Verify database credentials in `config/database.php`
- Ensure MySQL user has proper permissions

**2. Page Not Found (404)**
- Check if `.htaccess` is properly uploaded
- Verify `SITE_URL` in `config/config.php`

**3. Blank White Page**
- Enable error reporting temporarily:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

**4. Session Issues**
- Ensure `session_start()` is called before any output
- Check PHP session configuration

---

## 👩‍💻 Authors

**Mabinty Mambu**  
Web Technologies Final Project  
December 2025

---

## 📄 License

This project is created for educational purposes as part of the Web Technologies course.

---

*🌱 Making the world greener, one footprint at a time.*
