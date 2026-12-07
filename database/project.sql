CREATE DATABASE IF NOT EXISTS task_event_manager;
USE task_event_manager;

CREATE TABLE task (
    taskID INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    type TEXT NOT NULL DEFAULT 'task' CHECK (type IN ('task', 'event', )),
    date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    status TEXT NOT NULL DEFAULT 'not_started' CHECK (status IN ('not_started', 'in_progress', 'done')),
    priority TEXT NOT NULL DEFAULT 'medium' CHECK (priority IN ('low', 'medium', 'high')),
    category_id INTEGER,
    location TEXT,
    reminder_min INTEGER,
    repeat_rule TEXT NOT NULL DEFAULT 'none' CHECK (repeat_rule IN ('none', 'daily', 'weekly', 'monthly')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(categoryID)
)

-- TODO (Member B): add 3-5 sample INSERT records
