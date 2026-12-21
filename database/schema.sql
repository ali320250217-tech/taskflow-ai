CREATE DATABASE IF NOT EXISTS taskflow_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taskflow_ai;

CREATE TABLE IF NOT EXISTS tasks (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id CHAR(64) NOT NULL,
  title VARCHAR(120) NOT NULL,
  deadline DATE NULL,
  due_time TIME NULL,
  effort DECIMAL(6,2) NOT NULL DEFAULT 1.00,
  importance ENUM('High','Medium','Low') NOT NULL DEFAULT 'Medium',
  status ENUM('todo','doing','done') NOT NULL DEFAULT 'todo',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  done_at DATETIME NULL,
  INDEX idx_tasks_workspace (workspace_id),
  INDEX idx_tasks_deadline (deadline)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habits (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id CHAR(64) NOT NULL,
  title VARCHAR(80) NOT NULL,
  reminder_time TIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_habits_workspace (workspace_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id CHAR(64) NOT NULL,
  habit_id INT UNSIGNED NOT NULL,
  log_date DATE NOT NULL,
  UNIQUE KEY uq_habit_day (habit_id, log_date),
  INDEX idx_habit_logs_workspace (workspace_id),
  CONSTRAINT fk_habit_logs_habit FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id CHAR(64) NOT NULL,
  title VARCHAR(80) NOT NULL,
  body VARCHAR(255) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notifications_workspace (workspace_id)
) ENGINE=InnoDB;
