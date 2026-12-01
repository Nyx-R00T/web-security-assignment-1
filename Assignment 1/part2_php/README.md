# Part 2: PHP Scripting & MySQL Setup Guide

## 1. Installing XAMPP (Windows) or LAMP (Linux)

### Windows (XAMPP)
1. Download XAMPP (PHP 8.x) from https://www.apachefriends.org/download.html.
2. Run the installer and keep **Apache**, **MySQL**, and **phpMyAdmin** selected (default path: `C:\xampp`).
3. Open **XAMPP Control Panel** and click **Start** on **Apache** and **MySQL**.
4. Copy or symlink this `Assignment 1` folder into `C:\xampp\htdocs\assignment1` (or configure an Apache Alias).
5. Open `http://localhost/assignment1/part2_php/index.php` in your browser.

### Windows (WAMP Alternative)
1. Download WampServer from https://www.wampserver.com/en/.
2. Install to `C:\wamp64`, start WAMP services, and place the project inside `C:\wamp64\www\assignment1`.

### Linux (Ubuntu / Debian LAMP Stack)
```bash
sudo apt update
sudo apt install -y apache2 mysql-server php libapache2-mod-php php-mysql
sudo systemctl enable --now apache2 mysql
sudo cp -r "/path/to/Assignment 1" /var/www/html/assignment1
```

## 2. Setting Up the MySQL Database
1. Open phpMyAdmin at `http://localhost/phpmyadmin` (or use the MySQL CLI).
2. Import `database.sql` from this folder:
   - In phpMyAdmin: **Import** -> Choose `part2_php/database.sql` -> **Go**.
   - Or via CLI (`C:\xampp\mysql\bin\mysql.exe -u root < database.sql`).
3. This creates the `web_sec_lab` database with:
   - `users` table (pre-seeded with demo account `alice` / `Password123!` and `admin` / `AdminPass123!`)
   - `login_logs` table to record login attempts.
4. Check credentials in `db_connect.php` (defaults to XAMPP `localhost`, user `root`, empty password `""`, database `web_sec_lab`).

## 3. Running the Files
- **10 Basic PHP Scripts:** `01_variables_types.php` through `10_file_form_helpers.php` (also linked from `index.php`).
- **$_GET & $_POST Practice:** `get_post_practice.php`
- **Login + Registration + MySQL Session App:** `login.php`, `register.php`, `dashboard.php`, `logout.php`
