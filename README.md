# SkillBridge — Skill Exchange Platform

A responsive peer-to-peer skill exchange web application built with HTML5, CSS3, JavaScript, PHP 8+, and MySQL. Users can list skills they can teach or want to learn, discover other members, propose an exchange, and manage requests.

## Main features
- Account registration and login with securely hashed passwords.
- Session-based authentication and role-based admin access.
- Member profiles with location and biography.
- Create, edit, browse, filter, and delete skill listings.
- Exchange requests with pending, accepted, declined, and cancelled states.
- Dashboard statistics and request management.
- Admin overview, promote/demote members, and moderate (delete) any listing.
- Login throttling (5 failed attempts = 5 minute lock).
- Responsive layout for desktop and mobile.
- PDO prepared statements, output escaping, and CSRF protection.

## Requirements
- XAMPP (Apache + MySQL/MariaDB) or equivalent.
- PHP 8.0+ with PDO MySQL enabled.
- MySQL 5.7+ / MariaDB 10.4+.
- Modern browser.

## Installation (XAMPP on Windows)
1. Install and open XAMPP Control Panel.
2. Start **Apache** and **MySQL**.
3. Extract the `skillbridge` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `skillbridge/database/skillbridge.sql`, and run it. The script creates the `skillbridge` database and tables.
6. If your MySQL credentials differ from the XAMPP defaults, edit `config/config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
7. Visit `http://localhost/skillbridge/`.
8. Register an account, log in, and add skills from your dashboard.

## Make your account an administrator
After registering, open phpMyAdmin, select the `skillbridge` database, open the SQL tab, and run this query with your registered email:

```sql
UPDATE users SET role='admin' WHERE email='thakuratulchauhan0021@gmail.com';
```

Log out and log in again. The Admin link will appear in the navigation.

## Suggested demo flow
1. Register two different accounts in two browsers (or use a private window).
2. On account A, add a skill with type **I can teach this**.
3. On account B, open Explore skills, select the listing, and send a proposal describing the skill B can offer in return.
4. Log back into account A and open My exchanges; accept the request.
5. Show both dashboards and the accepted status.

## Project structure

```text
skillbridge/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/config.php
├── database/skillbridge.sql
├── includes/header.php
├── includes/footer.php
├── admin.php
├── browse.php
├── dashboard.php
├── delete_skill.php
├── edit_skill.php
├── index.php
├── login.php
├── logout.php
├── profile.php
├── register.php
├── requests.php
├── skill.php
└── README.md
```

## Notes / production hardening
- This is a complete local college-project implementation, not a hosted production service.
- For public deployment, use HTTPS, set secure cookie options, configure secrets via environment variables, add email verification and password reset, add rate limiting, and review privacy/data-retention requirements.
- The project intentionally does not include payment processing: the core concept is barter-based skill exchange.
- Use real, non-sensitive demo data when presenting.
