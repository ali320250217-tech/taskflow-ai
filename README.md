# TaskFlow AI

A small task manager built with PHP and MySQL. It scores every task by urgency, importance and effort, builds a daily plan around the hours you actually have, and tracks daily habits and progress.

Course project for **CNC111 Web Programming** at E-JUST (Egypt-Japan University of Science and Technology). Phase III of the project moves the application's data from browser `localStorage` to a MySQL database, read and written through PHP JSON endpoints with Fetch/AJAX. The pages and visual design carry over from the earlier phases.

## Features

**Tasks**
- Create, edit and delete tasks with a title, optional deadline and due time, effort in hours, and importance (High / Medium / Low).
- Priority score from 0 to 100, combining urgency from the deadline (45%), importance (45%) and a quick-win bonus for short tasks (10%).
- Kanban board with To Do / In Progress / Done columns; move a task by dragging it or with the Back / Next buttons.
- Priority-sorted list of open tasks with a "Why?" button that explains the score in plain language.

**Daily plan**
- Enter your available hours and start time and get an ordered time-blocked plan, plus a list of tasks that did not fit.
- Eisenhower matrix (Do now / Schedule / Delegate / Drop) built from urgency and importance.
- A short "AI advisor" that explains which task to start with and why. It is rule-based (deterministic scoring, no external service), not a language model.

**Habits**
- Create and delete daily habits with an optional reminder time.
- Check or uncheck each habit per day; completion is stored per date and shown as a current streak.

**Notifications**
- In-app notification panel with an unread count, backed by a MySQL table.
- Reminders for tasks due within 30 minutes, tasks due today and overdue tasks, and for habit times. The page checks every 30 seconds while it is open.
- Optional browser notifications (with permission) while the site is open in a tab.

**Analytics and theme**
- Completed tasks, open tasks, high-impact completion percentage, current daily streak, and a bar chart of the last seven days.
- Dark / light theme toggle, remembered in `localStorage`.

## Tech stack

| Layer | What is used |
|---|---|
| Frontend | HTML5, CSS3 (hand-written, no framework), vanilla JavaScript (ES5-style, no build step) |
| Backend | PHP 8.0+ with PDO |
| Database | MySQL 5.7+ or MariaDB 10.3+ |
| Data exchange | Fetch/AJAX with JSON requests and responses |
| Server | Apache (XAMPP / WAMP / LAMP) or any PHP-capable web server |

## Requirements

- PHP 8.0 or newer with the `pdo_mysql` extension enabled (the code uses `str_contains`, so PHP 7 will not work)
- MySQL 5.7+ or MariaDB 10.3+
- Apache or another PHP web server
- A modern browser with JavaScript enabled

## Setup with XAMPP

1. Copy the project folder into the web root, for example `C:\xampp\htdocs\taskflow-ai`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Import the database (see the next section).
4. Open `includes/db.php` and set `$DB_USER` and `$DB_PASS` to your local MySQL credentials. The XAMPP defaults are already there: user `root`, empty password.
5. Open <http://localhost/taskflow-ai/index.php>.

> The PHP files have to be served by Apache/PHP. Opening them by double-clicking will not work.

## Database

Import `database/schema.sql` with phpMyAdmin (choose **Import**, select the file, click **Import**) or from the command line:

```bash
mysql -u root -p < database/schema.sql
```

The script creates the `taskflow_ai` database and four tables:

| Table | Purpose |
|---|---|
| `tasks` | Task title, deadline, due time, effort, importance, status, created and completed timestamps |
| `habits` | Habit name, optional reminder time |
| `habit_logs` | One completion row per habit per date (unique on habit + date, cascades on habit delete) |
| `notifications` | Notification title, body, read flag |

Every row also carries a `workspace_id`: a SHA-256 hash of the PHP session id. Each browser session therefore gets its own private workspace, so no registration or login is needed for the course demo. This is a lightweight separation for the assignment, not a real account system.

## API

All data goes through `api/index.php?action=<action>`. Requests and responses are JSON; every successful response contains `success: true`, errors contain `success: false` and a readable `message`.

| Action | Method | Purpose |
|---|---|---|
| `tasks` | GET | List tasks in the current workspace |
| `tasks` | POST | Create a task, or update one when `id` is sent |
| `task-status` | POST | Change a task's status (`todo`, `doing`, `done`) |
| `task-delete` | POST | Delete a task |
| `habits` | GET | List habits with their completion dates |
| `habits` | POST | Create a habit |
| `habit-toggle` | POST | Mark a habit complete or incomplete for a date |
| `habit-delete` | POST | Delete a habit and its logs |
| `notifications` | GET | List the 30 most recent notifications |
| `notification-add` | POST | Add a notification |
| `notifications-read` | POST | Mark all notifications as read |
| `notifications-clear` | POST | Delete all notifications |

Non-GET requests must send the session's CSRF token in an `X-CSRF-Token` header; the token is rendered into each page as `<meta name="csrf-token">`.

Example:

```bash
curl -b cookies.txt -c cookies.txt "http://localhost/taskflow-ai/api/index.php?action=tasks"
```

## Project structure

```
taskflow-ai/
  index.php            Home dashboard: next task, habit summary
  tasks.php            Task form, Kanban board, priority list
  habits.php           Daily habits and streaks
  schedule.php         Daily plan, Eisenhower matrix, advisor
  analytics.php        Progress statistics and 7-day chart
  about.php            Project information
  api/index.php        JSON API: routing, validation, CSRF, PDO queries
  includes/db.php      PDO connection, session workspace id, CSRF token
  database/schema.sql  Database and table definitions
  css/style.css        All styles, light and dark themes
  js/app.js            Tasks, scheduling, analytics, shared helpers
  js/extra.js          Habits, advisor, notifications
  docs/requirements.md Requirements and testing checklist
```

## Notes and limitations

- There are no user accounts. Data is separated per browser session, so clearing cookies starts a fresh, empty workspace.
- Reminders only run while a TaskFlow AI page is open in the browser.
- The advisor is a set of scoring rules, not a trained model.
- `includes/db.php` holds only local defaults (`root`, empty password). If you set a real password there, keep that change out of version control.

## Requirements document

The functional and non-functional requirements, database design, API table and testing checklist are in [`docs/requirements.md`](docs/requirements.md).
