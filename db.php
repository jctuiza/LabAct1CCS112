
<?php

// DATABASE CONFIGURATION
$host = "127.0.0.1";
$port = "3306";
$dbname = "task_event_manager"; // Your database name
$username = "root";
$password = ""; // Put your actual MySQL password here

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Database connection failed. Check your MySQL username, password, database name, and port.");

}

?>
