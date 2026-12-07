CREATE DATABASE IF NOT EXISTS task_event_manager
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE task_event_manager;

CREATE TABLE IF NOT EXISTS tasks_events (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(100) NOT NULL,
  category    ENUM('Task','Event','Meeting','Deadline') NOT NULL DEFAULT 'Task',
  event_date  DATE NOT NULL,
  event_time  TIME NULL,
  location    VARCHAR(100) NULL,
  priority    ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  description TEXT NULL,
  status      ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO tasks_events
(title, category, event_date, event_time, location, priority, description, status)
VALUES
('Submit laboratory activity', 'Task', '2026-12-10', NULL, 'School', 'High',
 'Finish and submit the CCS112 laboratory activity.', 'Pending'),
('Group presentation', 'Event', '2026-12-15', '09:00:00', 'Classroom', 'Medium',
 'Present the Task and Event Manager project.', 'In Progress');
