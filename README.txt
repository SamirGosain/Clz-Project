COLLEGE EVENT HUB - PHP + MYSQL BACKEND

REQUIREMENTS
- XAMPP for Linux (Apache and MySQL)
- PHP with PDO MySQL enabled
- A web browser

INSTALLATION ON XAMPP / LINUX
1. Extract this folder.
2. Copy the complete college_event_hub_backend folder into:
   /opt/lampp/htdocs/
3. Start XAMPP:
   sudo /opt/lampp/lampp start
4. Open phpMyAdmin:
   http://localhost/phpmyadmin
5. Import database.sql using the Import tab.
   This creates the college_event_hub database and sample events.
6. Check includes/db.php. The default XAMPP settings are:
   username: root
   password: (blank)
   If your MySQL password is different, update that file.
7. Open:
   http://localhost/college_event_hub_backend/setup_admin.php
   Create an admin username and a strong password (at least 10 characters).
8. IMPORTANT: Delete setup_admin.php after creating the admin account.
9. Open the website:
   http://localhost/college_event_hub_backend/
10. Admin dashboard:
   http://localhost/college_event_hub_backend/admin/login.php

FEATURES
- Homepage reads events from MySQL.
- Students can register for events.
- Duplicate registration for the same event/email is prevented.
- Contact form stores messages.
- Admin can sign in, add/delete events, view/delete registrations and view/delete messages.
- Passwords are stored using PHP password_hash().
- Database actions use prepared statements.

IMPORTANT
- GitHub Pages cannot run PHP. This PHP project must run on a PHP-compatible web host or locally through XAMPP.
- This is a learning project. Before public deployment, add HTTPS, CSRF protection, rate limiting, email verification and stronger production configuration.
- Sample event dates in database.sql are examples; update them in the admin dashboard or database.
