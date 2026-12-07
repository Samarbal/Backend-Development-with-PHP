# Task Manager

A simple task management application built with PHP and MySQL. You can add, view, edit, and delete tasks, and set each task's status to pending or completed.

## Requirements

- PHP with the `PDO MySQL` extension enabled.
- MySQL or MariaDB. You can use the database included with XAMPP.

## Run Locally

1. Start MySQL from the **XAMPP Control Panel** and leave it running while you use the app.
2. Open PowerShell in the `task_manager` directory.
3. Create the database and table using `schema.sql`:

   ```powershell
   cmd.exe /c '"C:\xampp\mysql\bin\mysql.exe" -u root < schema.sql'
   ```

   This command assumes the default XAMPP setup, where the `root` account has no password. If XAMPP is installed elsewhere, update the path to `mysql.exe`. If your MySQL account has a password, add `-p` after `root`.
4. Make sure the connection settings in `config/Database.php` match your MySQL settings. The defaults are:
   - Host: `localhost`
   - Database: `task_db`
   - Username: `root`
   - Password: blank
5. From the `task_manager` directory, start PHP's built-in development server:

   ```powershell
   php -S 127.0.0.1:8000 -t .
   ```
6. Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser. To stop the PHP server, press `Ctrl+C` in PowerShell.

## Project Structure

- `index.php`: Application entry point.
- `controllers/TaskController.php`: Handles user requests.
- `models/Tasks.php`: Reads, creates, updates, and deletes tasks.
- `config/Database.php`: Creates the PDO database connection.
- `views/tasks.php`: Displays the application interface.
- `schema.sql`: Creates the `task_db` database and `tasks` table.

Task data is stored in the `task_db.tasks` table in MySQL, not in the project files.
