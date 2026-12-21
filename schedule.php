<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daily Plan | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-page="schedule">
  <!-- Site header and navigation -->
  <header id="site-header">
    <div class="bar">
      <a class="logo" href="index.php">TaskFlow <span>AI</span></a>
      <div class="header-tools">
        <nav aria-label="Main navigation">
          <ul>
            <li><a href="index.php" >Home</a></li>
            <li><a href="tasks.php" >Tasks</a></li>
            <li><a href="habits.php">Habits</a></li>
            <li><a href="schedule.php" class="active">Daily Plan</a></li>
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
    <h1>Daily focus plan</h1>
    <p>Tasks are ordered by priority score and fitted into the hours you have today.</p>
    <section class="card ai" id="ai-card">
      <h2>AI advisor</h2>
      <p>Let the AI choose the order of your day and explain why.</p>
      <button class="btn" id="ai-run" type="button">Plan my day with AI</button>
      <div id="ai-out" aria-live="polite"></div>
    </section>
    <div class="grid">
      <section class="card">
        <h2>Today's schedule</h2>
        <form id="plan-form" action="#" class="form-row">
          <div class="field"><label for="hours">Available hours</label><input type="number" id="hours" min="0.5" max="16" step="0.5" value="4"></div>
          <div class="field"><label for="start">Start time</label><input type="time" id="start" value="09:00"></div>
        </form>
        <ol class="timeline" id="schedule-out" aria-live="polite"></ol>
        <div id="not-fitted"></div>
      </section>
      <section class="card">
        <h2>Eisenhower matrix</h2>
        <div class="matrix">
          <div class="quad" id="q-do"><h3>Do now</h3><p>Urgent and important</p><ul class="mini-list" id="list-do"></ul></div>
          <div class="quad" id="q-plan"><h3>Schedule</h3><p>Important, not urgent</p><ul class="mini-list" id="list-plan"></ul></div>
          <div class="quad" id="q-delegate"><h3>Delegate</h3><p>Urgent, not important</p><ul class="mini-list" id="list-delegate"></ul></div>
          <div class="quad" id="q-drop"><h3>Drop</h3><p>Neither</p><ul class="mini-list" id="list-drop"></ul></div>
        </div>
      </section>
    </div>
  </main>
  <footer><p>&copy; 2026 TaskFlow AI &mdash; CNC111 Web Programming Project</p></footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
