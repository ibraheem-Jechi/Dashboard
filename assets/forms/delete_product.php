<?php
require_once '../includes/config.php'; // adjust path if needed

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: ../../products.php?deleted=1");
        exit;
    } catch (Exception $e) {
        die("Error deleting product: " . $e->getMessage());
    }
} else {
    header("Location: ../../products.php");
    exit;
}
?>
