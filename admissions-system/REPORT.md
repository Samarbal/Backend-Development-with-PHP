# Student Admissions Inquiry System — Technical Report

**Course:** Web Programming II  
**University:** Al-Aqsa University – Gaza, Faculty of Computer  
**Instructor:** Eng. Khaled M. Almunirawi  
**Student:** Samar Mohammed Balousha  
**Student ID:** 2320222601 
**Date:** December 19, 2026  

---

## 1. Project Overview

The **Student Admissions Inquiry System** is an object-oriented PHP and MySQL web application that allows students to submit inquiries to the Admissions Department, follow responses in a single threaded conversation, and track each ticket's status from opening to closure. Only Admissions administrators can view all tickets, filter them, and close resolved inquiries.

**Technology Stack:** PHP 8.3+ (OOP with PDO), MySQL, Apache (XAMPP), HTML, and CSS.

---

## 2. Directory Structure

```text
admissions-system/
├── index.php                 # Redirects to public/login.php
├── classes/
│   ├── Database.php          # PDO MySQL connection manager
│   ├── User.php              # Registration, login, logout, profile & password update
│   ├── Ticket.php            # Ticket creation, queries, filtering, status & closure
│   ├── TicketReply.php       # Threaded reply creation and chronological retrieval
│   └── Logger.php            # Append-only activity log writer
├── includes/
│   ├── auth.php              # Session login check & role-based access helper
│   └── navbar.php            # Shared role-based navigation bar
├── public/
│   ├── login.php             # Sign-in page (routes student/admin to their dashboard)
│   ├── register.php          # Student registration page
│   ├── logout.php            # Session logout handler
│   ├── profile.php           # Account info & password change page
│   ├── student_dashboard.php # Lists only the signed-in student's tickets
│   ├── new_ticket.php        # Form to open a new inquiry ticket
│   ├── admin_dashboard.php   # Lists all tickets with status & category filters (Bonus)
│   └── ticket_view.php       # Ticket thread, replies, and admin-only closure
├── css/
│   └── style.css             # Unified RTL stylesheet
├── assets/
│   └── alaqsa-logo.png       # University logo
├── logs/
│   └── ticket_activity.log   # Append-only activity log file
└── database/
    └── schema.sql            # Database schema and sample accounts
```

---

## 3. Local Setup

1. Install **XAMPP** with PHP 8.3+, Apache, and MySQL.
2. Copy the `admissions-system` folder into your XAMPP web root (`C:\xampp\htdocs\admissions-system`).
3. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
4. Import the database (Section 4 below).
5. Open the application in your browser at:  
   `http://localhost/admissions-system/`

Database connection settings are configured in `classes/Database.php` (default XAMPP values: host `localhost`, database `admissions_db`, user `root`, empty password).

---

## 4. Database Import

1. Open **phpMyAdmin** at `http://localhost/phpmyadmin/`.
2. Click the **Import** tab at the top.
3. Choose the file `database/schema.sql` from the project folder and click **Go**.
4. The script creates the `admissions_db` database, builds the three related tables (`users`, `tickets`, `ticket_replies`) with primary and foreign keys, and inserts the preconfigured demo admin and student accounts.

---

## 5. Demo Account Access

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admissions Admin** | `admin1@alaqsa.ps` | `123456` |
| **Student** | `samar@std.alaqsa.ps` | `123456` |

*(New student accounts can also be created at any time from the Registration page; the `student` role is assigned automatically.)*

---

## 6. Class Responsibilities (OOP Architecture)

| Class | File | Responsibilities |
| :--- | :--- | :--- |
| **Database** | `classes/Database.php` | Manages the MySQL connection through PDO with exception mode enabled (`getConnection()`). |
| **User** | `classes/User.php` | Handles student registration (`register()`), credential verification and session creation (`login()`), session teardown (`logout()`), profile lookup (`getUserById()`), and password updates (`verifyPassword()`, `changePassword()`). |
| **Ticket** | `classes/Ticket.php` | Opens new tickets with default `open` status and logs `OPENED` (`open()`), retrieves a student's own tickets (`getByStudent()`), fetches one ticket with student name (`getById()`), lists/filters all tickets for admin (`getAll()`, `getFiltered()`), updates status (`updateStatus()`), and closes tickets (`close()`). |
| **TicketReply** | `classes/TicketReply.php` | Inserts replies into `ticket_replies` (`create()`) and retrieves all replies for a ticket in chronological order with author name and role (`getByTicket()`). |
| **Logger** | `classes/Logger.php` | Appends timestamped audit lines to `logs/ticket_activity.log` using `FILE_APPEND` (`log()`). |

---

## 7. Security Implementation

- **SQL Injection Protection:** All database queries with dynamic values use PDO prepared statements with bound parameters.
- **Password Security:** Passwords are stored using `password_hash(..., PASSWORD_DEFAULT)` and checked using `password_verify()`.
- **Authentication & Authorization:** `includes/auth.php` enforces active PHP sessions and provides `requireRole()` to separate student and admin dashboards.
- **Ownership & Server-Side Rules:** `public/ticket_view.php` verifies that students can only view or reply to their own tickets, restricts ticket closure to `admin` on the server, and rejects any POST reply to a `closed` ticket.
- **XSS Protection:** All user-supplied output is escaped with `htmlspecialchars()`.

---

## 8. Activity Log File

- **Location:** `logs/ticket_activity.log`
- **Behavior:** Written by `classes/Logger.php` using `file_put_contents(..., FILE_APPEND)` so earlier records are never overwritten.
- **Recorded Fields:** Timestamp, action (`OPENED` or `CLOSED`), ticket ID, and acting user ID. Question text, reply text, and passwords are never written to the log.

---

## 9. Demonstration Guide (Opening to Closure)

1. **Student Opens a Ticket:**  
   Log in as the student (`samar@std.alaqsa.ps`), click **+ تذكرة جديدة (New Ticket)**, enter a subject, choose a category, write the question, and submit. The system displays the assigned Ticket ID (`#...`), sets the status to `open`, and appends an `OPENED` line to `logs/ticket_activity.log`.
2. **Admin Replies (Status → In Progress):**  
   Log out and log in as the admin (`admin1@alaqsa.ps`). View all tickets on the Admin Dashboard (optionally test the **Status** and **Category** bonus filters). Click **عرض (View)** on the student's ticket and submit the first reply. The ticket status automatically changes from `open` to `in_progress`.
3. **Student Replies in the Thread:**  
   Log back in as the student, open the ticket from **تذاكري (My Tickets)**, confirm the admin's reply appears in chronological order with author name and timestamp, and post a follow-up reply.
4. **Admin Closes the Ticket:**  
   Log in as the admin, open the ticket, and click **إغلاق التذكرة (Close Ticket)**. The status changes to `closed`, a `CLOSED` entry is appended to `logs/ticket_activity.log`, the reply form is hidden, and any further replies are rejected on the server while both sides can still read the full thread.
