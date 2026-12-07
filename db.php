<?php
session_start();

$pdo = new PDO(
    'mysql:host=localhost;dbname=task_event_manager;charset=utf8mb4',
    'root', '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
// TODO (Member A): wrap in try/catch and show a friendly message if the connection fails

function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }