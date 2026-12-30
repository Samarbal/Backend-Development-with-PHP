# Student Admissions Inquiry System — Technical Report

**Student Name:** Samar Mohammed Balousha  
**Student ID:** 2320222601  
**Course:** Web Programming II  
**University:** Al-Aqsa University – Gaza, Faculty of Computer  
**Instructor:** Eng. Khaled M. Almunirawi  
**Date:** December 30, 2026  

---

## 1. Project Overview

The **Student Admissions Inquiry System** is an object-oriented PHP and MySQL web application that allows students to submit inquiries to the Admissions Department, follow responses in a single threaded conversation, and track each ticket's status from opening to closure. Only Admissions administrators can view all tickets, filter them, and close resolved inquiries.

**Summary of Completed Work:** The completed project provides account registration and login, a shared right-to-left interface, separate dashboards for students and administrators, ticket creation, threaded replies, status tracking, ticket closure, and password changes. All inquiry data is stored in a relational MySQL database, and ticket opening and closure events are recorded in an activity log. Section 10 presents the user interface screens.

**Technology Stack:** PHP 8.3+ (OOP with PDO), MySQL, Apache (XAMPP), HTML, and CSS.

---

## 2. Directory Structure

```text
admissions-system/
├── index.php                 # Redirects to public/login.php
├── REPORT.md                 # Technical report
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
├── database/
│   └── schema.sql            # Database schema and sample accounts
└── screenshots/
    ├── 01_login.png
    ├── 02_register.png
    ├── 03_student_dashboard.png
    ├── 04_new_ticket.png
    ├── 05_ticket_student_view.png
    ├── 06_admin_dashboard.png
    ├── 07_ticket_admin_view.png
    ├── 08_ticket_closed.png
    └── 09_profile.png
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

The same database script is also included as `admissions_db_schema.sql` at the root of the submission ZIP; either copy can be imported.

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

---

## 10. User Interface Screens

The following screenshots show the student and administrator interfaces of the completed system.

### 10.1 Login Page (public/login.php)

![Figure 1: Login Page](screenshots/01_login.png)

Students and Admissions administrators sign in with their email address and password. The system redirects each user to the dashboard for their role and provides a link for students who need to create an account.

### 10.2 Student Registration Page (public/register.php)

![Figure 2: Student Registration Page](screenshots/02_register.png)

A new student creates an account by entering a first name, family name, email address, and password. The account is automatically assigned the student role, and the page links back to the login page for existing users.

### 10.3 Student Dashboard (public/student_dashboard.php)

![Figure 3: Student Dashboard](screenshots/03_student_dashboard.png)

The signed-in student sees only their own tickets, including the ticket number, subject, category, creation date, and current status. From this page, the student can open a new ticket or view an existing one.

### 10.4 Open New Ticket (public/new_ticket.php)

![Figure 4: Open New Ticket](screenshots/04_new_ticket.png)

The student submits a new inquiry by entering a subject, selecting a category, and writing the question. The navigation bar and the Back to My Tickets button allow the student to return to the dashboard.

### 10.5 Ticket Conversation — Student View (public/ticket_view.php?id=4)

![Figure 5: Ticket Conversation — Student View](screenshots/05_ticket_student_view.png)

The student reads the original question and the full conversation with the Admissions Department. Each reply shows its author, role, and timestamp, and the student can add a follow-up reply while the ticket remains active.

### 10.6 Admin Dashboard with Bonus Filters (public/admin_dashboard.php)

![Figure 6: Admin Dashboard with Bonus Filters](screenshots/06_admin_dashboard.png)

The administrator views all student tickets with each student's name and ticket status. Bonus filters allow the list to be narrowed by status or category, and a reset button restores the full list.

### 10.7 Ticket Conversation — Admin View (public/ticket_view.php?id=7)

![Figure 7: Ticket Conversation — Admin View](screenshots/07_ticket_admin_view.png)

The administrator reviews the student's question and replies within the same conversation. Only the administrator sees the Close Ticket button, which is used after the inquiry has been resolved.

### 10.8 Closed Ticket View (public/ticket_view.php?id=5)

![Figure 8: Closed Ticket View](screenshots/08_ticket_closed.png)

A closed ticket remains available for reading, including the original question and all replies. A notice states that no new replies can be added, and the reply form is no longer displayed.

### 10.9 Profile and Password Change (public/profile.php)

![Figure 9: Profile and Password Change](screenshots/09_profile.png)

This page displays the signed-in user's name, email address, and role. To change the password, the user enters the current password, enters a new password, and confirms it. The screenshot shows the administrator's profile.
