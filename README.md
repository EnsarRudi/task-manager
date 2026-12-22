# Task Manager

A simple web app where users create an account, log in and manage their own tasks.

![Task Manager screenshot](screenshot.png)

## Features

- Register, log in and log out
- Add and delete tasks
- Mark tasks as done or pending
- Each user sees only their own tasks

## Built with

- PHP 8 (PDO)
- MySQL / MariaDB
- HTML and CSS

## Security

- Passwords are hashed with `password_hash`
- Database queries use prepared statements to prevent SQL injection
- Output is escaped with `htmlspecialchars` to prevent XSS
- Every task query checks the logged-in user's ID

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org) and start Apache and MySQL.
2. Clone this repository into `C:\xampp\htdocs\task-manager`.
3. Open phpMyAdmin and import `database.sql`.
4. Check the port in `db.php`. It is set to `3307`; the XAMPP default is `3306`.
5. Open `http://localhost/task-manager/` and create an account.

## Next steps

- Edit existing tasks
- Add due dates
- Add CSRF protection to the forms

## Author

Ensar Rudi: [Portfolio](https://ensarrudi.github.io) | [LinkedIn](https://www.linkedin.com/in/ensar-rudi/)
