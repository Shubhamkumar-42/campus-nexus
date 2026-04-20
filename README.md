# CampusNexus

CampusNexus is a role-based campus portal built for the 23CSE404 Web Technologies capstone project. It covers the full stack required by the rubric: HTML, CSS, JavaScript, PHP, and MySQL.

## Features

- Multi-page site with consistent navigation and styling
- Three login roles: Student, Faculty, and Admin
- PHP session management across protected pages
- Cookie-based "remember me" persistence
- JavaScript form validation and tab switching
- PHP file upload support for assignments and issue attachments
- MySQL-backed CRUD operations for assignments, issues, and users
- Responsive layout using the CSS box model, positioning, floats, and media queries

## Pages

- Home
- About
- Features
- Contact
- Login
- Student Dashboard
- Faculty Dashboard
- Admin Dashboard
- Assignment and issue management pages

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL / MySQLi

## Default Login Accounts

After importing the database seed file, use these credentials:

- Student: `student` / `student123`
- Faculty: `faculty` / `faculty123`
- Admin: `admin` / `admin123`

## Setup Instructions

1. Copy the project folder into your XAMPP `htdocs` directory.
2. Start Apache and MySQL from XAMPP.
3. Create the `campus_nexus` database by importing `database/schema.sql` in phpMyAdmin.
4. Open the app at `http://localhost/project3`.
5. Login using one of the default role accounts.

## Database Notes

- The schema includes `users`, `assignments`, and `issues` tables.
- Faculty can create assignments.
- Students can read assignments and report issues.
- Admin can manage users and assignment records.

## Deployment Notes

- Static assets can be hosted on GitHub Pages for presentation.
- PHP pages must be hosted on a PHP-enabled server such as XAMPP, InfinityFree, 000webhost, or equivalent live hosting.
- Keep the repository public and commit changes incrementally with meaningful messages.

## Project Goal

The project is designed to demonstrate:

- Responsive UI design
- Dynamic client-side interaction
- Server-side form handling
- Session and cookie management
- CRUD-based database integration
- Clear information architecture for viva demonstration
