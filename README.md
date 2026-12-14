# Smart Training Institute

A PHP and MySQL web application for managing courses, instructors, schedules, student accounts, and course enrollments for the Smart Training Institute.

## Features

- Course catalog with categories and pricing
- Student registration and login
- Course enrollment and student dashboard
- Instructor profiles
- Weekly training schedule
- Training package and pricing information
- Admin dashboard
- Admin course, instructor, and schedule management
- Responsive interface built with Bootstrap

## Technologies

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Font Awesome

## Database

The database schema and sample data are located at:

```text
database/smart_training.sql
```

The application uses the `smart_training` database.

## Installation

1. Install XAMPP or another PHP/MySQL environment.
2. Copy the project folder into the XAMPP `htdocs` directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import `database/smart_training.sql`.
6. Open the project in your browser:

```text
http://localhost/SmartTraining-WebApp
```

The default database configuration is:

```php
Host: localhost
Database: smart_training
Username: root
Password: [empty]
```

Update `config/db.php` if your MySQL credentials differ.

## Project Structure

```text
admin/              Admin management pages
assets/             CSS and JavaScript files
config/             Database configuration
database/           SQL database schema and sample data
includes/           Shared header, footer, and authentication
index.php           Homepage
courses.php         Course catalog and enrollment
instructors.php     Instructor profiles
schedule.php        Weekly schedule
dashboard.php       Student dashboard
login.php           User login
register.php        Account registration
```

## License

No license has been specified for this project.
