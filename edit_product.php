<?php
include "config.php";

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    die("<div class='container mt-5 alert alert-danger text-center'><h3>⛔ Access Denied</h3></div>");
}

$id = (int)($_GET['id'] ?? 0);
$res = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $res->fetch_assoc();

if (!$product) {
    die("<div class='container mt-5 alert alert-danger text-center'>Product not found!</div>");
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"] ?? "";
    $desc = $_POST["description"] ?? "";
    $price = $_POST["price"] ?? 0;
    $sale_price = (!empty($_POST["sale_price"])) ? $_POST["sale_price"] : null;
    $cat = $_POST["category_id"] ?? 0;
    $image = $product['image']; // Προεπιλογή: Κράτα την παλιά εικόνα

    // Αν ο χρήστης ανέβασε καινούρια εικόνα
    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }

    $stmt = $conn->prepare("UPDATE products SET title=?, description=?, price=?, sale_price=?, image=?, category_id=? WHERE id=?");
    $stmt->bind_param("ssddsii", $title, $desc, $price, $sale_price, $image, $cat, $id);
    
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Update failed.</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-white d-flex align-items-center justify-content-center min-vh-100">
<div class="card p-4 shadow" style="width:100%; max-width:600px; background: rgba(30,41,59,0.8); backdrop-filter:blur(20px);">
    <h3 class="text-center text-warning mb-4">✏️ Edit Product</h3>
    <?= $message ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label>Product Name</label><input name="title" class="form-control" value="<?= htmlspecialchars($product['title']) ?>" required></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2" required><?= htmlspecialchars($product['description']) ?></textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Regular Price (€)</label><input name="price" type="number" step="0.01" class="form-control" value="<?= $product['price'] ?>" required></div>
            <div class="col-md-6 mb-3"><label>Sale Price (€)</label><input name="sale_price" type="number" step="0.01" class="form-control" value="<?= $product['sale_price'] ?>"></div>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select">
                <?php $cats = $conn->query("SELECT * FROM categories"); while($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Product Image <small class="text-muted">(Leave empty to keep current image)</small></label>
            <input type="file" name="image" class="form-control">
            <div class="mt-2">Current: <small class="text-info"><?= $product['image'] ?></small></div>
        </div>
        <button class="btn btn-warning w-100 mb-2 fw-bold text-dark">Update Product</button>
        <a href="admin_dashboard.php" class="btn btn-outline-light w-100 btn-sm">Cancel</a>
    </form>
</div>
</body>
</html>