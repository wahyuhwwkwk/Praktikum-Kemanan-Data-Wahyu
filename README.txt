Security Lab Portal - ZIP package
===================================

How to run (XAMPP - Windows)
1. Extract the ZIP into your XAMPP htdocs folder, e.g. C:\xampp\htdocs\security-portal
2. Start Apache (and MySQL if you want to import SQL)
3. Open browser: http://localhost/security-portal/
4. Initialize SQLite DB (quick) -- in browser run:
   http://localhost/security-portal/lib/init_db.php
   This will create data/db.sqlite and demo users/items.

Optional: Import MySQL dump (if you want to run using MySQL/MariaDB)
1. Open command prompt and run:
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS security_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
   mysql -u root -p security_lab < path\to\security-portal\sql\security_lab.sql

2. If you want PHP to use MySQL instead of SQLite, update lib/db.php accordingly:
   - Replace PDO('sqlite:...') with PDO('mysql:host=localhost;dbname=security_lab;charset=utf8mb4', 'root', 'your_password');

Demo users (both SQLite init and SQL dump):
 - admin / admin123  (role: admin)
 - alice / alice123  (role: user)
 - bob / bob123      (role: user)

Notes:
 - The 'vuln' folders intentionally contain insecure code for educational purposes. Run only on local environment.
 - Ensure PHP has write permission to data/ and file_upload uploads folders.
