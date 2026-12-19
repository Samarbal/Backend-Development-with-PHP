# Student Admissions Inquiry System

Web Programming II final project (Al-Aqsa University).
Students open tickets to ask Admissions a question, both sides reply in one thread, and only Admissions can close the ticket.

**Stack:** PHP 8.3+ (OOP), MySQL, Apache, HTML + CSS

---

## Progress

| Batch | Goal | Status |
|---|---|---|
| 0 | Setup | ⬜ |
| 1 | Database | ⬜ |
| 2 | Database class + Logger | ⬜ |
| 3 | Register, login, logout | ⬜ |
| 4 | Student dashboard + new ticket | ⬜ |
| 5 | Ticket page + replies | ⬜ |
| 6 | Admin dashboard + close ticket | ⬜ |
| 7 | Security check | ⬜ |
| 8 | UI, Navigation & Bonus filter | ✅ |
| 9 | Deliverables | ⬜ |

Change ⬜ towhen a batch is done.

---

## Batch 0: Setup
- [/] Install XAMPP (or similar) with PHP 8.3+, MySQL, and Apache
- [/] Create the GitHub repo and clone it into `htdocs`
- [/] Create the folders:
```
admissions-system/
├── config/        # database settings
├── classes/       # Database, User, Ticket, TicketReply, Logger
├── includes/      # header, footer, auth check
├── public/        # the pages (login, dashboard, ticket...)
├── css/
├── logs/          # ticket_activity.log
└── database/      # schema.sql
```
- [/] Add an empty `index.php` and make sure it opens in the browser

## Batch 1: Database
- [/] Create the database `admissions_db`
- [/] Table `users`
  - `id` (auto increment, PK)
  - `first_name`, `last_name`
  - `email` (unique)
  - `password` (hashed, never plain text)
  - `role` (`student` or `admin`, default `student`)
  - `created_at`
- [/] Table `tickets`
  - `id` (auto increment, PK)
  - `student_id` (FK → users.id), which shows who opened the ticket
  - `subject`
  - `category` (`registration`, `documents`, `general`)
  - `question`
  - `status` (`open`, `in_progress`, `closed`, default `open`)
  - `created_at`
- [/] Table `ticket_replies`
  - `id` (auto increment, PK)
  - `ticket_id` (FK → tickets.id)
  - `user_id` (FK → users.id), which shows who wrote the reply (student or admin)
  - `message`
  - `created_at`
- [/] Insert 1 admin with a hashed password (use `password_hash()` once to make the hash)
- [/] Insert 1 student for testing
- [/] Export everything to `database/schema.sql`

## Batch 2: Database class + Logger
- [/] `classes/Database.php` connects with PDO and has one method that returns the connection
- [/] Test it by connecting and printing "connected"
- [/] `classes/Logger.php` has a `log($action, $ticketId, $userId)` method
  - appends one line to `logs/ticket_activity.log`
  - format: `2026-12-02 09:10 | OPENED | ticket=27 | user=14`
  - uses `FILE_APPEND` so old lines are never deleted
  - never writes question text, reply text, or passwords

## Batch 3: Register, login, logout
- [/] `classes/User.php` with properties and a constructor
- [/] `register()`: first name, last name, email, and password, hashed with `password_hash()`; role is always `student`
- [/] `login()`: find the user by email, check with `password_verify()`, save `user_id` and `role` in `$_SESSION`
- [/] `logout()`: destroy the session
- [/] `changePassword()`: edit  password
- [/] `includes/auth.php`: if there's no login, redirect to the login page
- [/] After login, send students to the student dashboard and admins to the admin dashboard

## Batch 4: Student dashboard + new ticket
- [/] `classes/Ticket.php` with properties and a constructor
- [/] `Ticket::open()` saves the ticket with status `open` and returns the new ID
- [/] New ticket form with subject, category, and question
- [/] After submitting, show "Your ticket ID is #..."
- [/] Write `OPENED` to the log
- [/] Student dashboard: a table of **only this student's** tickets (subject, date, status)

## Batch 5: Ticket page + replies
- [/] `classes/TicketReply.php` with `create()` and `getByTicket()`
- [/] Ticket page shows the original question at the top, then the replies from oldest to newest, with the author's name and the time
- [/] Reply form under the thread
- [/] When the **first admin reply** is added, the status changes to `in_progress`
- [/] A student can only open **their own** tickets (check `student_id` against the session)

## Batch 6: Admin dashboard + close ticket
- [/] Admin dashboard: **all** tickets with student name, subject, date, and status
- [/] `Ticket::close()` sets the status to `closed`
- [/] Show the "Close ticket" button to admins only
- [/] On the server, refuse to close unless the role is `admin`
- [/] Write `CLOSED` to the log
- [/] On a closed ticket, hide the reply form **and** reject replies on the server
- [/] Both sides can still read a closed ticket

## Batch 7: Security check
- [/] Every query with user input uses prepared statements
- [/] All passwords are hashed
- [/] Every page checks the login
- [/] Admin pages check `role == admin`
- [/] A student can't open another student's ticket by changing the ID in the URL
- [/] Output is escaped with `htmlspecialchars()`

## Batch 8: UI, Navigation & Bonus filter
- [/] Redirect root `index.php` to `public/login.php`
- [/] Create `public/profile.php` (view user info + change password)
- [/] Create shared `includes/navbar.php` (role-based links for student & admin)
- [/] Create shared `css/style.css` and unify UI across all pages
- [/] Bonus: Filter the admin dashboard by status
- [/] Bonus: Filter the admin dashboard by category

## Batch 9: Deliverables
- [ ] Final `database/schema.sql` export with sample data
- [ ] ZIP of the project
- [ ] Short report that covers:
  - local setup
  - how to import the database
  - demo accounts (admin + student)
  - what each class does
  - where the log file is
  - demo steps: student opens a ticket → admin replies → student replies → admin closes it

---

## Demo accounts
| Role | Email | Password |
|---|---|---|
| Admin | (add later) | (add later) |
| Student | (add later) | (add later) |
