<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Analytics | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-page="analytics">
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
            <li><a href="analytics.php" class="active">Analytics</a></li>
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
    <h1>Productivity analytics</h1>
    <section class="grid">
      <article class="card"><p>Tasks completed</p><span class="stat" id="st-done">0</span></article>
      <article class="card"><p>Current streak</p><span class="stat" id="st-streak">0 days</span></article>
      <article class="card"><p>High-impact tasks done</p><span class="stat" id="st-high">0%</span></article>
      <article class="card"><p>Open tasks</p><span class="stat" id="st-open">0</span></article>
    </section>
    <h2 class="section-title">Completed in the last 7 days</h2>
    <section class="card" id="bars"></section>
  </main>
  <footer><p>&copy; 2026 TaskFlow AI &mdash; CNC111 Web Programming Project</p></footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
