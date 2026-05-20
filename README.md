# Ali Academy - Academy Management System

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

## Overview

Welcome to the **Ali Academy Management System**. This is a comprehensive, Laravel-based web application designed to streamline the administrative, academic, and operational processes of an educational institution. 

Built with modern PHP and the robust Laravel framework, this system provides specialized modules for administrators, teachers, and students to interact seamlessly.

## Key Features

- **User Authentication & Role Management:** Secure login and distinct portals for Admin, Teacher, and Student roles.
- **Leave Request Module:** Automated workflow for students to apply for leaves and for admins/teachers to approve or reject them.
- **Course & Task Management:** Efficient assignment of courses and tasks with tracking capabilities.
- **Attendance & Grading:** Streamlined attendance logging and student grading system.
- **Dashboard Analytics:** Comprehensive overviews of academy operations for quick decision-making.

## Technology Stack

- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** Blade Templating, Tailwind CSS / Bootstrap, Vanilla JS
- **Version Control:** Git & GitHub

## Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/abrargulzar2004-wq/Ali-academy.git
   cd Ali-academy
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database settings in the `.env` file.*

4. **Run Migrations & Seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Start the local server:**
   ```bash
   php artisan serve
   ```

## Git Workflow & Contribution

This project follows a strict branch-based Git workflow.
1. Create a specific feature branch (e.g., `feature/leave-request-enhancement`).
2. Make targeted changes.
3. Commit using Conventional Commits (e.g., `feat(module): description`).
4. Push and open a Pull Request for review.

---
*Developed by Abrar Gulzar as part of university lab project.*
