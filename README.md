# College Bus Tracking System

A beginner-friendly PHP and MySQL web app for a college bus system. Admins manually save Google Maps live location sharing links, and students search their bus and open the saved link in Google Maps.

This project does not use GPS hardware, Google Maps API, driver login, or realtime sockets.

## Tech Stack

- Frontend: HTML5, CSS3, JavaScript, Bootstrap 5
- Backend: PHP 8
- Database: MySQL
- Server: Apache/XAMPP

## Folder Structure

```text
college-bus-tracking/
├── admin/
│   ├── buses.php
│   ├── dashboard.php
│   ├── drivers.php
│   ├── login.php
│   ├── logout.php
│   └── routes.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── database/
│   └── schema.sql
├── includes/
│   ├── admin_footer.php
│   ├── admin_header.php
│   ├── auth.php
│   ├── config.php
│   ├── db.php
│   ├── functions.php
│   ├── public_footer.php
│   └── public_header.php
├── screenshots/
├── student/
│   └── index.php
├── index.php
└── README.md
```

## Setup With XAMPP

1. Copy this project folder into:

```text
C:\xampp\htdocs\college-bus-tracking
```

2. Start Apache and MySQL from the XAMPP Control Panel.

3. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Import the database:

- Click Import
- Select `database/schema.sql`
- Click Go

5. Check database settings in `includes/config.php`.

Default XAMPP settings are already used:

```php
DB_HOST = 127.0.0.1
DB_PORT = 3307
DB_USER = root
DB_PASS = empty
DB_NAME = college_bus_tracking
```

6. Open the app:

```text
http://localhost/college-bus-tracking
```

## Admin Login

```text
URL: http://localhost/college-bus-tracking/admin/login.php
Username: admin
Password: admin123
```

## Student Page

```text
http://localhost/college-bus-tracking/student/index.php
```

Students do not need login. They can search by bus number, route name, or driver name, then click **Track Bus**.

## Main Workflow

1. Admin logs in.
2. Admin creates drivers.
3. Admin creates routes.
4. Admin creates buses.
5. Admin selects driver and route for each bus.
6. Admin pastes the Google Maps live location sharing link.
7. Student searches for a bus.
8. Student clicks **Track Bus**.
9. The saved Google Maps link opens in a new browser tab.

## Security Notes

- Admin passwords are hashed with PHP `password_hash`.
- Login uses PHP sessions and regenerates session ID after login.
- Admin pages are protected from unauthorized access.
- Database queries use prepared statements.
- Output is escaped with `htmlspecialchars`.
- Google Maps links are validated as URLs before saving.

## Sample Data

The SQL file includes:

- Default admin user
- 3 sample drivers
- 3 sample routes
- 3 sample buses

The sample Google Maps URLs are placeholder links. Replace them with real Google Maps live location sharing links from drivers.

## Screenshots

Run the project locally and capture these suggested screens:

- `screenshots/admin-login.png`
- `screenshots/dashboard.png`
- `screenshots/manage-buses.png`
- `screenshots/student-view.png`

## Important

This system only stores and opens Google Maps shared live-location links entered by the admin. It does not track buses by itself.
