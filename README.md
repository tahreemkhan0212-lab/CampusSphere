# CampusSphere Pro — Campus Management System

## Direct admin login
- Username: `admin`
- Password: `admin123`

## Quick setup (XAMPP)
1. Extract the `CampusSphere_Pro_Final` folder directly into `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. Select **Import**, choose this folder's `database.sql`, and click **Import**. This creates the database and default admin account.
5. Open `config.php` and check `DB_PORT`. It is set to `3307`; change to `3306` only if your XAMPP MySQL uses 3306.
6. Open `http://localhost/CampusSphere_Pro_Final/login.php`.
7. Sign in using the username and password above.

## Features
- Admin sign-in and sign-out
- Dashboard totals
- Student management: add, list, edit, delete and search
- Course management: add, list, edit and delete
- Notice management: publish, edit and delete
- Password hashing, session protection, CSRF tokens and prepared SQL statements
- Responsive light-colour interface

## Important security note
These are starter credentials for a local school/demo project. Change the password before deploying the project publicly or using it with real student information. Do not publish real credentials or private database settings on GitHub.

## Troubleshooting
- **Not Found:** confirm the folder is directly inside `C:\\xampp\\htdocs\\` and the URL folder name matches `CampusSphere_Pro_Final`.
- **Database connection error:** ensure MySQL is running and `DB_PORT` matches the XAMPP Control Panel.
- **Unknown database/tables:** import `database.sql` using phpMyAdmin.
