<?php
$host = 'localhost';
$dbname = 'financial_portal';
$username = 'root'; // default XAMPP user
$password = ''; // default XAMPP pass

try {
    // Try connecting to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Database might not exist yet. setup.php will handle creation.
    // For general connections, we can leave $pdo unset or set to null
    $pdo = null;
}
?>
