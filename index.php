<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body data-page="home">
  <!-- Site header and navigation -->
  <header id="site-header">
    <div class="bar">
      <a class="logo" href="index.php">TaskFlow <span>AI</span></a>
      <div class="header-tools">
        <nav aria-label="Main navigation">
          <ul>
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="tasks.php" >Tasks</a></li>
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
    <!-- Hero section -->
    <section class="hero">
      <div>
        <h1>Know what to work on next.</h1>
        <p class="lead">TaskFlow AI scores every task by urgency and importance, then builds your day for you.</p>
        <p class="lead" id="habit-summary"></p>
        <a class="btn" href="tasks.php">Add a task</a>
        <a class="btn btn-outline" href="schedule.php">See today's plan</a>
      </div>
      <aside class="next-task" id="next-task" aria-live="polite"></aside>
    </section>
    <h2 class="section-title">What you get</h2>
    <section class="grid">
      <article class="card"><span class="icon" aria-hidden="true">🎯</span><h3>Smart priority score</h3><p>Deadline, effort and importance become one score from 0 to 100.</p></article>
      <article class="card"><span class="icon" aria-hidden="true">🗂️</span><h3>Kanban and list views</h3><p>Drag tasks between To Do, In Progress and Done, or use the list.</p></article>
      <article class="card"><span class="icon" aria-hidden="true">🗓️</span><h3>Daily focus schedule</h3><p>Get an ordered plan with time slots that fit your free hours.</p></article>
      <article class="card"><span class="icon" aria-hidden="true">📈</span><h3>Progress analytics</h3><p>Track completed tasks and your daily streak.</p></article>
    </section>
  </main>
  <footer><p>&copy; 2026 TaskFlow AI &mdash; CNC111 Web Programming Project</p></footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
