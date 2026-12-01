GlobeTrek Adventures - Setup Instructions (WAMP + VS Code)
=============================================================

1. COPY THE FOLDER
   Copy the whole "GlobeTrek" folder into:
       C:\wamp64\www\GlobeTrek

2. START WAMP
   Start WAMP Server and wait until the tray icon turns green
   (means Apache + MySQL are both running).

3. CREATE THE DATABASE
   - Open http://localhost/phpmyadmin in your browser.
   - Log in (username: root, password: usually blank).
   - Click "Import" at the top.
   - Choose the file "database.sql" from this project folder.
   - Click "Go". This creates the "globetrek" database with all
     tables and some sample tour packages, hotels, transport, and guides.

4. FIX THE ADMIN PASSWORD (one time only)
   Because password hashes depend on your PHP version, open this
   in your browser once:
       http://localhost/GlobeTrek/reset-admin-password.php
   It will show a success message. After that you can log in as:
       Email:    admin@globetrek.com
       Password: admin123
   Then you can delete reset-admin-password.php if you want.

5. OPEN THE SITE
       http://localhost/GlobeTrek/index.php

6. FOLDER STRUCTURE
   GlobeTrek/
     css/style.css          -> all styling
     js/script.js           -> nav toggle, form validation, alerts
     includes/db.php        -> MySQL connection (edit if your MySQL
                                username/password is different)
     includes/header.php    -> shared page header + navigation
     includes/footer.php    -> shared page footer
     includes/functions.php -> helper functions (login checks, etc.)
     index.php, about.php, packages.php, package-details.php,
     accommodation.php, transport.php, travel-guides.php,
     contact.php, register.php, login.php, logout.php,
     dashboard.php, book-package.php   -> customer-facing pages
     staff/                 -> staff-only pages (manage packages,
                                confirm bookings, answer queries)
     admin/                 -> admin-only pages (manage staff,
                                view reports)
     database.sql           -> full database schema + sample data

7. THREE USER ROLES
   - customer: registers via register.php, books packages, views
     their bookings on dashboard.php
   - staff: log in with a staff account (create one from the admin
     panel) to manage packages, confirm/cancel bookings, and reply
     to customer queries
   - admin: log in with admin@globetrek.com to manage staff accounts
     and view sales/customer reports

8. IF YOU SEE A DATABASE CONNECTION ERROR
   Open includes/db.php and check that $db_user / $db_pass match
   your WAMP MySQL root credentials (default is user "root" with
   an empty password).
