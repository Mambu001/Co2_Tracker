# EcoTrack - Personal Carbon Footprint Management System

A comprehensive web-based environmental awareness and personal sustainability management system designed to help individuals monitor, understand, and reduce their daily carbon emissions.

## 🚀 Quick Start

1. **Prerequisites**: XAMPP (Apache + PHP 7.4+ + MySQL 8.0+)
2. **Installation**: Place project in `htdocs/webtech_final_project/`
3. **Database Setup**: Import `database/database.sql` via phpMyAdmin
4. **Access**: Navigate to `http://localhost/webtech_final_project`
5. **Login**: Username: `admin` | Password: `admin123`

## 📁 Project Structure

```
webtech_final_project/
├── admin/                      # Administrator pages (7 files)
├── api/                        # API endpoints (1 file)
├── assets/                     # Static resources
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── images/                # Image assets
├── auth/                       # Authentication pages
│   ├── login.php              # Login page
│   ├── register.php           # Registration page
│   └── logout.php             # Logout handler
├── coach/                      # Peer Coach pages (1 file)
├── config/                     # Configuration files (2 files)
├── database/                   # Database schema (1 file)
├── docs/                       # Documentation (4 files)
├── includes/                   # Reusable components (4 files)
├── officer/                    # Environmental Officer pages (3 files)
├── pages/                      # Public static pages
│   ├── about.php              # About page
│   ├── services.php           # Services page
│   ├── contact.php            # Contact form
│   ├── privacy-policy.php     # Privacy policy
│   └── terms-of-service.php   # Terms of service
├── user/                       # Regular User pages (6 files)
│
└── Root Files                  # Entry points
    ├── index.php              # Landing page (entry point)
    ├── dashboard.php          # Main dashboard
    ├── .htaccess              # Apache configuration
    └── README.md              # This file
```

**Note**: Authentication files are in `auth/`, public pages in `pages/`, and role-specific pages in their respective folders.

## 👥 User Roles

- **Regular User**: Activity logging, personal analytics, educational content
- **Peer Coach**: User mentoring, progress monitoring, messaging
- **Environmental Officer**: Content management, emission factors, system analytics
- **Administrator**: Full system access, user management, role assignments

## 🛠️ Technologies

- **Frontend**: HTML5, CSS3, Bootstrap 5.3, JavaScript, Chart.js
- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0+
- **Server**: Apache 2.4+ (XAMPP)

## 📚 Documentation

Detailed documentation is available in the `docs/` folder:
- **Installation Guide**: `docs/INSTALLATION.md`
- **Project Report**: `docs/PROJECT_REPORT.md`
- **UML Diagrams**: `docs/UML_DIAGRAM_GUIDE.md`

## 🔐 Security Features

- Password hashing with bcrypt
- SQL injection prevention (prepared statements)
- XSS protection (output sanitization)
- Role-based access control
- Secure session management

## 📊 Key Features

✅ Multi-category carbon footprint tracking (Transport, Energy, Food, Waste)  
✅ Automated emission calculations with 26+ activity types  
✅ Interactive analytics dashboards with Chart.js  
✅ Educational content management system  
✅ Peer coaching and messaging system  
✅ Role-based access control (4 user types)  
✅ System-wide analytics and reporting  
✅ Responsive design (mobile-friendly)  

## 🌱 Making the world greener, one footprint at a time.

---

**Version**: 1.0  
**Date**: December 2025  
**License**: Educational Project
