<?php 
include "config.php";

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    die("<div class='container mt-5 alert alert-danger text-center'><h3>⛔ Access Denied</h3>You do not have permission.</div>");
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"] ?? "";
    $desc = $_POST["description"] ?? "";
    $price = $_POST["price"] ?? 0;
    $sale_price = (!empty($_POST["sale_price"])) ? $_POST["sale_price"] : null;
    $cat = $_POST["category_id"] ?? 0;

    $image = time() . "_" . basename($_FILES["image"]["name"]);
    $target = "uploads/" . $image;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
        $stmt = $conn->prepare("INSERT INTO products (title, description, price, sale_price, image, category_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssddsi", $title, $desc, $price, $sale_price, $image, $cat);
        
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Product successfully added!</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-danger'>Failed to upload image.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-white d-flex align-items-center justify-content-center min-vh-100">
<div class="card p-4 shadow" style="width:100%; max-width:600px; background: rgba(30,41,59,0.8); backdrop-filter:blur(20px);">
    <h3 class="text-center text-info mb-4">🚀 Add New Product</h3>
    <?= $message ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label>Product Name</label><input name="title" class="form-control" required></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2" required></textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Regular Price (€)</label><input name="price" type="number" step="0.01" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label>Sale Price (€) <small class="text-muted">(Optional)</small></label><input name="sale_price" type="number" step="0.01" class="form-control"></div>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select">
                <?php $cats = $conn->query("SELECT * FROM categories"); while($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3"><label>Product Image</label><input type="file" name="image" class="form-control" required></div>
        <button class="btn btn-primary w-100 mb-2">Save Product</button>
        <a href="admin_dashboard.php" class="btn btn-outline-light w-100 btn-sm">Back to Dashboard</a>
    </form>
</div>
</body>
</html>