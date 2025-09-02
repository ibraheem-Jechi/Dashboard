<!DOCTYPE html>
<?php require_once 'assets/includes/config.php'; ?>
<html lang="en">
<?php include 'head.php'; ?>
<body class="sb-nav-fixed">
    <?php include 'header.php'; ?>
    <div id="layoutSidenav">
        <?php include 'sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4">
                <h1 class="mt-4">Products</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Products</li>
                </ol>

                <!-- Add Product Button -->
                <div class="mb-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus"></i> Add Product
                    </button>
                </div>

                <!-- Products Table -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-box me-1"></i> Products List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Position</th>
            <th>Age</th>
            <th>Salary ($)</th>
            <th>Actions</th> <!-- New column -->
        </tr>
    </thead>
    <tbody>
        <?php
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->query("SELECT id, name, position, age, salary FROM products");
            
            while ($row = $stmt->fetch()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['position']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['salary']}</td>
                        <td>
                            <a href='assets/forms/edit_product.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='assets/forms/delete_product.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this product?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='6'>Error fetching products: " . $e->getMessage() . "</td></tr>";
        }
        ?>
    </tbody>
</table>

                    </div>
                </div>
            </main>

            <?php include 'footer.php'; ?>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="assets/forms/add_product.php">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Position</label>
                            <input type="text" name="position" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Salary ($)</label>
                            <input type="number" step="0.01" name="salary" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Product</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php include 'script.php'; ?>
</body>
</html>
