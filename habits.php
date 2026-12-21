<html lang="en">
  <?php require_once __DIR__ . '/includes/db.php'; ?>
<head>
  <!DOCTYPE html>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Habits | TaskFlow AI</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-page="habits">
  <!-- Site header and navigation -->
  <header id="site-header">
    <div class="bar">
      <a class="logo" href="index.php">TaskFlow <span>AI</span></a>
      <div class="header-tools">
        <nav aria-label="Main navigation">
          <ul>
            <li><a href="index.php" >Home</a></li>
            <li><a href="tasks.php" >Tasks</a></li>
            <li><a href="habits.php" class="active">Habits</a></li>
            <li><a href="schedule.php" >Daily Plan</a></li>
            <li><a href="analytics.php">Analytics</a></li>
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
    <h1>Daily habits</h1>
    <p>Habits repeat every day. They reopen at midnight whether you finished them or not, and your streak counts the days in a row.</p>
    <section class="card">
      <h2>New habit</h2>
      <form id="habit-form" action="#" novalidate>
        <div class="form-row">
          <div class="field"><label for="h-title">Habit</label><input type="text" id="h-title" maxlength="80" placeholder="e.g. Review notes for 20 minutes"></div>
          <div class="field"><label for="h-time">Daily reminder (optional)</label><input type="time" id="h-time"></div>
        </div>
        <p class="form-msg" id="h-msg" role="alert"></p>
        <button class="btn" type="submit">Add habit</button>
      </form>
    </section>
    <h2 class="section-title">Today</h2>
    <p id="habit-progress"></p>
    <ul class="task-list" id="habit-list"></ul>
  </main>
  <footer><p>&copy; 2026 TaskFlow AI &mdash; CNC111 Web Programming Project</p></footer>
  <script src="js/app.js"></script>
  <script src="js/extra.js"></script>
</body>
</html>
