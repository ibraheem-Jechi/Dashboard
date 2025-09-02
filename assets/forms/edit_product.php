<?php
require_once '../includes/config.php'; // adjust path

if (!isset($_GET['id'])) {
    header("Location: ../../products.php");
    exit;
}

$id = (int)$_GET['id'];

// Fetch current product data
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $age = $_POST['age'] ?? 0;
    $salary = $_POST['salary'] ?? 0;

    try {
        $stmt = $pdo->prepare("UPDATE products SET name=?, position=?, age=?, salary=? WHERE id=?");
        $stmt->execute([$name, $position, $age, $salary, $id]);

        header("Location: ../../products.php?updated=1");
        exit;
    } catch (Exception $e) {
        die("Error updating product: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../head.php'; ?>
<body class="sb-nav-fixed">
<?php include '../../header.php'; ?>
<div id="layoutSidenav">
<?php include '../../sidebar.php'; ?>
<div id="layoutSidenav_content">
    <main class="container-fluid px-4">
        <h1 class="mt-4">Edit Product</h1>
        <form method="POST" action="">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Position</label>
                <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($product['position']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" value="<?= $product['age']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Salary ($)</label>
                <input type="number" step="0.01" name="salary" class="form-control" value="<?= $product['salary']; ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Update Product</button>
            <a href="../../products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
<?php include '../../footer.php'; ?>
</div></div>
<?php include '../../script.php'; ?>
</body>
</html>
