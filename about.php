<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-page="about">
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
            <li><a href="schedule.php" >Daily Plan</a></li>
            <li><a href="analytics.php" >Analytics</a></li>
            <li><a href="about.php" class="active">About</a></li>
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
    <h1>About TaskFlow AI</h1>
    <p>TaskFlow AI is a responsive task manager that uses the Eisenhower Matrix to remove decision fatigue.</p>
    <h2 class="section-title">Objectives</h2>
    <ul>
      <li>Clean, clutter-free interface with Kanban, list view and quick add.</li>
      <li>Works on desktop, tablet and mobile browsers.</li>
      <li>Guides users on what to work on next with priority scoring.</li>
      <li>Suggests a daily schedule from deadlines and free time.</li>
      <li>Simple to learn, with dark mode support.</li>
    </ul>
    <h2 class="section-title">Built With</h2>
<div class="tech-tags">
    <span class="tech-tag">HTML5 CSS3 JavaScript (ES6+) PHP MySQL AJAX JSON</span>
</div>
<h2 class="section-title">Phase III</h2>
<p>PHP and MySQL backend with AJAX/JSON communication and server-side validation.</p>
<p><a href="docs/requirements.md">Project requirements documentation</a></p>
<h2 class="section-title">Developer</h2>
<div class="dev-card">
  <p class="dev-name">Ahmed Bahaa</p>
  <p class="dev-role">Frontend &amp; Web Developer</p>
  <div class="dev-links">
    <a href="https://github.com/YOUR_USERNAME" target="_blank" class="dev-btn">GitHub</a>
    <a href="https://linkedin.com/in/YOUR_USERNAME" target="_blank" class="dev-btn">LinkedIn</a>
    <a href="mailto:ahmedbahaaldin1@gmail.com" class="dev-btn">Email</a>
  </div>
</div>

</main>
<footer>&copy; 2026 TaskFlow AI &bull; Built by Ahmed Bahaa</footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
