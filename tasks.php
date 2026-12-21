<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tasks | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-page="tasks">
  <!-- Site header and navigation -->
  <header id="site-header">
    <div class="bar">
      <a class="logo" href="index.php">TaskFlow <span>AI</span></a>
      <div class="header-tools">
        <nav aria-label="Main navigation">
          <ul>
            <li><a href="index.php" >Home</a></li>
            <li><a href="tasks.php" class="active">Tasks</a></li>
            <li><a href="habits.php">Habits</a></li>
            <li><a href="schedule.php" >Daily Plan</a></li>
            <li><a href="analytics.php" >Analytics</a></li>
            <li><a href="about.php" >About</a></li>
          </ul>
        </nav>
        <button id="bell" class="btn-icon bell" type="button" aria-label="Notifications">&#128276;<span class="badge" id="bell-count" hidden>0</span></button>
        <button id="theme-toggle" class="btn-icon" type="button" aria-label="Toggle dark mode">&#9680;</button>
      </div>
    </div>
  </header>
  <div id="notif-panel" class="notif" hidden>
    <div class="notif-head"><strong>Notifications</strong><span><button class="btn-sm" id="notif-enable" type="button">Enable alerts</button> <button class="btn-sm" id="notif-clear" type="button">Clear</button></span></div>
    <p class="empty" id="notif-status"></p>
    <ul id="notif-list"></ul>
  </div>
  <div id="toast" class="toast" hidden role="status"></div>
  <main>
    <h1>Tasks</h1>
    <!-- Quick-add / edit form -->
    <section class="card" id="quick-add">
      <h2>Quick add</h2>
      <form id="task-form" action="#" novalidate>
        <input type="hidden" id="task-id">
        <div class="field">
          <label for="title">Task title</label>
          <input type="text" id="title" name="title" placeholder="e.g. Finish lab report" maxlength="120" required>
        </div>
        <div class="form-row">
          <div class="field"><label for="deadline">Deadline (optional)</label><input type="date" id="deadline" name="deadline"></div>
          <div class="field"><label for="dueTime">Due time (optional)</label><input type="time" id="dueTime" name="dueTime"></div>
          <div class="field"><label for="effort">Effort (hours)</label><input type="number" id="effort" name="effort" min="0.25" step="0.25" value="1"></div>
          <div class="field"><label for="importance">Importance</label>
            <select id="importance" name="importance"><option>High</option><option selected>Medium</option><option>Low</option></select></div>
        </div>
        <p class="form-msg" id="form-msg" role="alert"></p>
        <div class="form-actions">
          <button class="btn" id="submit-btn" type="submit">Add task</button>
          <button class="btn btn-outline" id="cancel-edit" type="button" hidden>Cancel</button>
        </div>
      </form>
    </section>
    <h2 class="section-title">Kanban board</h2>
    <p>Drag a task to another column, or use the Back and Next buttons.</p>
    <section class="kanban" id="kanban" aria-live="polite"></section>
    <h2 class="section-title">List view</h2>
    <ul class="task-list" id="task-list"></ul>
  </main>
  <footer><p>&copy; 2026 TaskFlow AI &mdash; CNC111 Web Programming Project</p></footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
