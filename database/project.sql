-- Simple Task & Event Manager (SQLite syntax)
CREATE DATABASE IF NOT EXISTS task_event_manager;
USE task_event_manager;

-- 1. Categories (Work, School, Personal, etc.)
CREATE TABLE categories (
    id    INTEGER PRIMARY KEY AUTO_INCREMENT,
    name  TEXT NOT NULL UNIQUE
);

-- 2. Tasks and events in one table
CREATE TABLE tasks (
    id           INTEGER PRIMARY KEY AUTO_INCREMENT,
    title        TEXT NOT NULL,
    description  TEXT,
    type         TEXT NOT NULL DEFAULT 'task'
                 CHECK (type IN ('task', 'event')),
    date         DATE NOT NULL,            -- due date or event date (YYYY-MM-DD)
    start_time   TIME,                     -- e.g. '09:00'
    end_time     TIME,                     -- mostly for events
    status       TEXT NOT NULL DEFAULT 'not_started'
                 CHECK (status IN ('not_started', 'in_progress', 'done')),
    priority     TEXT NOT NULL DEFAULT 'medium'
                 CHECK (priority IN ('low', 'medium', 'high')),
    category_id  INTEGER,
    location     TEXT,                     -- place or meeting link
    reminder_min INTEGER,                  -- minutes before (e.g. 10, 60, 1440)
    repeat_rule  TEXT NOT NULL DEFAULT 'none'
                 CHECK (repeat_rule IN ('none', 'daily', 'weekly', 'monthly')),
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Sample data
INSERT INTO categories (name) VALUES ('Work'), ('School'), ('Personal'), ('Health');

INSERT INTO tasks (title, description, type, date, start_time, priority, category_id, reminder_min)
VALUES
('Submit report', 'Send final report to manager', 'task', '2026-12-10', NULL, 'high', 1, 1440),
('Team meeting', 'Weekly sync', 'event', '2026-12-11', '09:00', 'medium', 1, 10),
('Buy groceries', NULL, 'task', '2026-12-08', NULL, 'low', 3, NULL);

-- Useful queries

-- All tasks, soonest first
SELECT * FROM tasks ORDER BY date, start_time;

-- Tasks not yet finished
SELECT title, date, priority FROM tasks WHERE status != 'done' ORDER BY date;

-- High priority items
SELECT title, date FROM tasks WHERE priority = 'high';

-- Tasks with their category name
SELECT t.title, t.date, c.name AS category
FROM tasks t
LEFT JOIN categories c ON t.category_id = c.id;

-- Mark a task as done
UPDATE tasks SET status = 'done' WHERE id = 1;

-- Delete a task
DELETE FROM tasks WHERE id = 3;
