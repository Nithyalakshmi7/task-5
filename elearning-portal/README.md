# 🎓 EduLearn Portal — Capstone Project

**ApexPlanet Software Pvt. Ltd. | Task 5 | Days 49–60**

A fully-featured E-Learning Portal built with PHP, MySQL, HTML, CSS, and JavaScript.

---

## 📋 Features

- ✅ **Authentication** — Register, Login, Email OTP Verification
- ✅ **Course Listing** — Browse, Filter by Category, Search (AJAX real-time)
- ✅ **Course Detail** — Lesson list, progress tracking, enrollment
- ✅ **Student Dashboard** — Enrolled courses, progress charts (Chart.js)
- ✅ **Admin Panel** — User management, course CRUD, enrollment overview
- ✅ **Analytics Dashboard** — Line charts, doughnut charts (Chart.js)
- ✅ **AJAX** — Real-time search, category filtering, lesson progress
- ✅ **Responsive** — Mobile-friendly design
- ✅ **Profile Management** — Update name & password

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10+
- Apache / Nginx (or XAMPP / WAMP)

### 2. Database Setup
```sql
-- Run the SQL file in phpMyAdmin or MySQL CLI:
source database.sql
```

Or import `database.sql` via phpMyAdmin.

### 3. Configure the Project
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // your MySQL user
define('DB_PASS', '');            // your MySQL password
define('DB_NAME', 'elearning_portal');
define('SITE_URL', 'http://localhost/elearning-portal');
```

### 4. Place in Web Root
- Copy the project folder to `htdocs/` (XAMPP) or `www/` (WAMP)
- Access at: `http://localhost/elearning-portal`

---

## 🔑 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@elearning.com | password |
| Instructor | instructor@elearning.com | password |
| Student | student@elearning.com | password |

> **Note:** The password hash in the DB uses `password` as plaintext. You can generate a new hash with `password_hash('yourpassword', PASSWORD_BCRYPT)`.

---

## 📁 Project Structure

```
elearning-portal/
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration
├── verify-otp.php         # OTP verification
├── courses.php            # All courses listing
├── course-detail.php      # Course + enrollment
├── dashboard.php          # Student dashboard
├── my-courses.php         # Enrolled courses
├── profile.php            # User profile
├── database.sql           # DB schema + seed data
│
├── includes/
│   ├── config.php         # DB config + helpers
│   ├── header.php         # Nav bar
│   └── footer.php         # Footer
│
├── css/
│   └── style.css          # Main stylesheet
│
├── js/
│   └── main.js            # AJAX search, filters, OTP
│
├── php/
│   ├── search.php         # AJAX search API
│   ├── get_courses.php    # AJAX course filter API
│   ├── enroll.php         # Enrollment handler
│   ├── progress.php       # Lesson progress handler
│   └── logout.php         # Logout
│
└── admin/
    ├── index.php          # Admin dashboard
    ├── users.php          # Manage users
    ├── courses.php        # Manage courses
    └── enrollments.php    # View enrollments
```

---

## 🛠️ Technologies Used

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3 (Custom), JavaScript (ES6+) |
| Backend | PHP 7.4+ |
| Database | MySQL / MariaDB |
| Charts | Chart.js |
| Icons | Font Awesome 6 |
| AJAX | Fetch API |

---

## 🌐 Deployment

### Free Hosting (InfinityFree / 000webhost)
1. Create a free account at [infinityfree.com](https://infinityfree.com)
2. Create a new hosting account
3. Upload files via File Manager or FTP
4. Import `database.sql` via phpMyAdmin
5. Update `SITE_URL` and DB credentials in `config.php`
6. Link your GitHub repo for live updates

### GitHub Setup
```bash
git init
git add .
git commit -m "Initial capstone project commit"
git remote add origin https://github.com/yourusername/elearning-portal.git
git push -u origin main
```

---

## 📊 ER Diagram (Summary)

```
users ──< enrollments >── courses ──< lessons
                                        │
users ──< lesson_progress >─────────────┘
courses ──> categories
users ──< otp_logs
```

---

## 📄 License

Built for educational purposes — ApexPlanet Software Pvt. Ltd. Capstone Project.
