# TaskFlow AI — Phase III Requirements

## 1. Project overview
TaskFlow AI is a responsive productivity web application. It helps a user organize tasks, prioritize work, plan a day, track daily habits, and review productivity analytics.

## 2. Stakeholders
- End user: creates tasks and habits, plans work, and reviews progress.
- Project team: develops, tests, documents, and maintains the application.
- Teaching assistant / evaluator: reviews the implementation and project documentation.

## 3. Functional requirements
1. The system shall display a home dashboard and navigation to all project pages.
2. The system shall allow a user to create, view, edit, and delete tasks.
3. Each task shall contain a title, optional deadline and due time, effort estimate, importance, status, and creation/completion timestamps.
4. The system shall calculate a priority score from urgency, importance, and estimated effort.
5. The system shall organize tasks into To Do, In Progress, and Done columns and allow status changes using buttons or drag and drop.
6. The system shall display an explanation of a task's priority score.
7. The system shall create a daily schedule based on the user's available hours and start time.
8. The system shall classify tasks using the four Eisenhower Matrix quadrants.
9. The system shall allow a user to create and delete daily habits and set an optional reminder time.
10. The system shall record whether each habit is completed on a particular date and calculate the current completion streak.
11. The system shall create and display in-app notifications for due tasks and habit reminders.
12. The system shall display productivity analytics, including completed tasks, open tasks, high-impact completion percentage, and recent daily completion counts.
13. The system shall support dark and light display themes.
14. The browser shall exchange application data with the PHP server asynchronously using AJAX/Fetch and JSON.
15. PHP shall validate and process data and store persistent records in MySQL.

## 4. Non-functional requirements
- Usability: pages and forms should be clear and consistent.
- Responsiveness: layout should adapt to desktop, tablet, and mobile screen sizes.
- Compatibility: use standard HTML5, CSS3, JavaScript, PHP, and MySQL features supported by current browsers and common local server stacks.
- Performance: common create/read/update/delete requests should update the interface without a full page reload.
- Data integrity: use relational tables, constraints, and prepared SQL statements.
- Security: validate input on the server, escape displayed text, and protect state-changing requests with a CSRF token.
- Maintainability: separate page markup, CSS, JavaScript, API logic, database connection, and SQL schema.

## 5. Database design
- `tasks` stores each task and its status, deadline, due time, effort, and importance.
- `habits` stores recurring habit definitions.
- `habit_logs` stores date-specific completion records and references `habits` through a foreign key.
- `notifications` stores notification messages and read state.
- `workspace_id` separates data belonging to different browser sessions in this demo version.

## 6. AJAX / JSON interface
| Action | Method | Purpose |
|---|---|---|
| `tasks` | GET | Return tasks for the current workspace |
| `tasks` | POST | Create or update a task |
| `task-status` | POST | Change task status |
| `task-delete` | POST | Delete a task |
| `habits` | GET | Return habits and completion dates |
| `habits` | POST | Create a habit |
| `habit-toggle` | POST | Mark a habit complete/incomplete for a date |
| `habit-delete` | POST | Delete a habit and its logs |
| `notifications` | GET | Return recent notifications |
| `notification-add` | POST | Add a notification |
| `notifications-read` | POST | Mark notifications as read |
| `notifications-clear` | POST | Clear notifications |

All successful responses contain `success: true`. Error responses contain `success: false` and a user-readable `message`.

## 7. Testing checklist
- Add a task with valid information; confirm it appears in Kanban and list views.
- Submit an empty title, invalid effort, or invalid date/time through the API; confirm the server rejects it.
- Edit a task and refresh the page; confirm the updated values remain.
- Move a task between all three statuses and delete a task.
- Create a habit, mark it complete, refresh, and confirm its completion remains.
- Uncheck a habit and confirm the completion log is removed.
- Add/clear notifications and verify read state.
- Confirm the daily plan and analytics reflect database records.
- Open the site in a second browser session and confirm it has a separate workspace.
- Test the layout at desktop and mobile widths.
