<?php
include "config.php";

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    die("<div class='container mt-5 alert alert-danger text-center'><h3>⛔ Access Denied</h3></div>");
}

$message = "";
if (isset($_GET['delete'])) {
    $id_to_delete = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) { $message = "<div class='alert alert-success p-2 text-center'>Product deleted!</div>"; }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-white bg-dark">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>⚡ Admin Control Panel</h2>
        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2">← View Shop</a>
            <a href="add_product.php" class="btn btn-primary btn-sm">+ Add Product</a>
        </div>
    </div>
    <?= $message ?>
    <div class="p-4 rounded shadow" style="background: rgba(30,41,59,0.5);">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>Image</th><th>Name</th><th>Regular Price</th><th>Sale Price</th><th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $res = $conn->query("SELECT * FROM products");
                while($p = $res->fetch_assoc()): 
                ?>
                <tr>
                    <td><img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="rounded" style="width:50px; height:50px; object-fit:cover;"></td>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td>€<?= number_format($p['price'], 2) ?></td>
                    <td class="text-warning"><?= $p['sale_price'] ? '€'.number_format($p['sale_price'], 2) : '-' ?></td>
                    <td class="text-center">
                        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm me-1 py-1">Edit ✏️</a>
                        <a href="admin_dashboard.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm py-1" onclick="return confirm('Delete this product?');">Delete 🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>