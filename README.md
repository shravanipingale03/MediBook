# MediBook+ | Doctor Appointment Booking System

MediBook is a full-stack web application that simplifies
the process of finding doctors, booking appointments,
and managing healthcare appointments online.

## Features

### Patient Module
- Patient registration and login
- Browse doctors by specialization
- Book doctor appointments
- Duplicate time-slot booking prevention
- View and manage appointments
- Cancel upcoming appointments
- Contact and feedback form

### Admin Module
- Separate administrator authentication
- Dashboard with live database statistics
- Confirm and cancel appointments
- View registered patients
- Add and edit doctor details
- View contact messages

## Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP
- VS Code

## Installation

1. Install XAMPP.
2. Place the medibook folder inside C:\xampp\htdocs.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin/
5. Create a database named medibook_db.
6. Import medibook_db.sql.
7. Import sample_doctors.sql once into the empty doctors table.
8. Check the database configuration in db.php.
9. Open http://localhost/medibook/

## Admin Panel

http://localhost/medibook/admin_login.php

An administrator account must be created locally using
a password hashed with PHP password_hash().
Admin credentials are not included in this repository.

## Database Tables

- patients
- doctors
- appointments
- admins
- contact_messages

## Project Objective

To develop a user-friendly appointment management
platform demonstrating frontend development,
backend programming, authentication and relational
database management.

## Project Status

Completed academic demonstration project.
Designed for local development using XAMPP.

All sample doctor records are illustrative.
This project is not a production healthcare service.

## Developed By

Shravani Pingale

B.Sc. Computer Science
