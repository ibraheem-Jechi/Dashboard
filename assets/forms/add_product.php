<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once '../includes/config.php';  // fixed path

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $age = $_POST['age'] ?? 0;
    $salary = $_POST['salary'] ?? 0;

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO products (name, position, age, salary) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $position, $age, $salary]);

        // Redirect back to products page
        header("Location: ../../products.php?success=1");
        exit;
    } catch (Exception $e) {
        die("Error adding product: " . $e->getMessage());
    }
}
?>
