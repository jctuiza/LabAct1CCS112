=====================================================================
  TASK & EVENT MANAGER
  CCS112 - Application Development and Emerging Technologies
  Prelim Laboratory 1 (CREATE and READ)
=====================================================================

1. PROJECT INFORMATION
---------------------------------------------------------------------
Title            : Task & Event Manager
Domain           : Task or Event Manager
Database Name    : task_event_manager
Table Name       : tasks_events
Technologies     : PHP (PDO), MySQL, HTML5, Bootstrap 5, CSS3

GitHub Repo      : [paste repository link]
GitHub Live Link : [paste live link]


2. TEAM MEMBERS
---------------------------------------------------------------------
Member A (CREATE)           : [Full Name]
Member B (READ)             : [Full Name]
Member C (UI and Feedback)  : [Full Name]

Section   : [Section]
Professor : [Professor Name]


3. FEATURES
---------------------------------------------------------------------
CREATE
  - Add a new task or event through a labeled form
  - Server-side validation for required fields, date, time, and dropdown values
  - Records saved using PDO prepared statements
  - Success message shown after saving

READ
  - Displays all saved records in a responsive table
  - Shows "No records found." when the table is empty
  - All output is escaped with htmlspecialchars() to prevent XSS

UI AND FEEDBACK
  - Bootstrap layout that works on desktop and mobile
  - Navigation between the records page and the add-record form
  - Clear success and error alerts

Scope: Only CREATE and READ are included. UPDATE and DELETE are
reserved for the next laboratory exercise.


4. DATABASE STRUCTURE
---------------------------------------------------------------------
Table: tasks_events

  Field         Type                                  Notes
  -----------   -----------------------------------   ------------------
  id            INT UNSIGNED                          Primary key, auto-increment
  title         VARCHAR(100)                          Required
  category      ENUM(Task, Event, Meeting, Deadline)  Required
  event_date    DATE                                  Required
  event_time    TIME                                  Optional
  location      VARCHAR(100)                          Optional
  priority      ENUM(Low, Medium, High)               Required
  description   TEXT                                  Optional
  status        ENUM(Pending, In Progress, Completed) Required
  created_at    TIMESTAMP                             Default: current time


5. PROJECT STRUCTURE
-------------------------------------------
