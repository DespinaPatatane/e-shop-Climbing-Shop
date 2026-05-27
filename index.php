<?php 
include "config.php"; 

// Παίρνουμε τα φίλτρα από το URL (αν υπάρχουν)
$search = $_GET['search'] ?? '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$view = $_GET['view'] ?? 'sales'; // Προεπιλογή: δείχνει μόνο τα Sales

// Χτίζουμε το SQL Query δυναμικά
$sql = "SELECT * FROM products WHERE 1=1";

if ($view === 'sales') {
    $sql .= " AND sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price";
}
if (!empty($search)) {
    $sql .= " AND title LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if ($category > 0) {
    $sql .= " AND category_id = $category";
}
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Climbing Shop - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .magic-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: -1; pointer-events: none; }
        .particle { position: absolute; background: rgba(56, 189, 248, 0.2); border-radius: 50%; animation: floatUp 12s infinite linear; }
        @keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-10vh) scale(1.5); opacity: 0; } }
        
        .magical-card { background: rgba(30, 41, 59, 0.4) !important; backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08) !important; border-radius: 24px !important; overflow: hidden; transition: all 0.4s ease; }
        .magical-card:hover { transform: translateY(-10px); border-color: rgba(56, 189, 248, 0.5) !important; box-shadow: 0 15px 35px rgba(56, 189, 248, 0.25); }
        .img-container { overflow: hidden; position: relative; }
        .product-img { transition: transform 0.6s ease; }
        .magical-card:hover .product-img { transform: scale(1.08); }
        
        /* Glassmorphism Φίλτρα */
        .filter-box { background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; }
        .neon-glow-text { text-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }
        
        .badge-sale { position: absolute; top: 15px; left: 15px; background: linear-gradient(45deg, #ef4444, #f43f5e); border-radius: 30px; padding: 5px 15px; font-weight: bold; font-size: 0.8rem; z-index: 5; box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }
        
        /* ΝΕΑ SOS ΣΤΥΛ ΓΙΑ ΤΙΣ ΤΙΜΕΣ */
        .price-section {
            background: rgba(15, 23, 42, 0.4);
            padding: 10px 15px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .old-price-style {
            color: rgba(241, 245, 249, 0.6) !important; /* Ανοιχτό ευανάγνωστο γκρι-λευκό */
            font-size: 0.95rem;
            text-decoration: line-through;
            font-weight: 500;
        }
        .new-price-style {
            color: #ff4b72 !important; /* Φωτεινό neon κόκκινο/ροζ */
            font-size: 1.6rem;
            font-weight: 800;
            text-shadow: 0 0 10px rgba(255, 75, 114, 0.3);
        }
        .normal-price-style {
            color: #38bdf8 !important; /* Το κλασικό γαλάζιο για τα κανονικά προϊόντα */
            font-size: 1.5rem;
            font-weight: 800;
        }
        .discount-pct {
            background: rgba(239, 68, 68, 0.15);
            color: #f43f5e;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            display: inline-block;
            margin-top: 2px;
        }
    </style>
</head>
<body style="position: relative;" class="text-white">

<div class="magic-bg">
    <div class="particle" style="width: 12px; height: 12px; left: 10%; animation-duration: 9s;"></div>
    <div class="particle" style="width: 25px; height: 25px; left: 40%; animation-duration: 14s;"></div>
    <div class="particle" style="width: 15px; height: 15px; left: 75%; animation-duration: 11s;"></div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold fs-4 neon-glow-text" href="index.php">🧗 CLIMBING SHOP</a>
        <div class="d-flex align-items-center">
            <a href="cart.php" class="btn btn-outline-light btn-sm me-2 position-relative">
                Cart 🛒
                <?php if(!empty($_SESSION['cart'])): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= array_sum($_SESSION['cart']) ?></span>
                <?php endif; ?>
            </a>
            <?php if(isset($_SESSION["user_id"])): ?>
                <?php if(isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] == 1): ?>
                    <a href="admin_dashboard.php" class="btn btn-outline-info btn-sm me-3">⚡ Admin Panel</a>
                <?php endif; ?>
                <span class="text-white ms-2 me-2 fw-semibold">Hi, <?= htmlspecialchars($_SESSION["username"]) ?></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-sm">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="filter-box p-4 mb-5 shadow">
        <form method="GET" action="index.php" class="row g-3 align-items-center">
            <input type="hidden" name="view" value="<?= htmlspecialchars($view) ?>">
            
            <div class="col-md-4">
                <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search gear by name..." value="<?= htmlspecialchars($search) ?>">
            </div>
            
            <div class="col-md-3">
                <select name="category" class="form-select bg-dark text-white border-secondary">
                    <option value="0">All Categories</option>
                    <?php 
                    $cats = $conn->query("SELECT * FROM categories");
                    while($c = $cats->fetch_assoc()):
                    ?>
                        <option value="<?= $c['id'] ?>" <?= $category == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="col-md-2">
                <button type="submit" class="btn btn-info w-100 text-white fw-bold">Filter 🔍</button>
            </div>
            
            <div class="col-md-3 text-end">
                <?php if($view === 'sales'): ?>
                    <a href="index.php?view=all" class="btn btn-outline-warning w-100 fw-bold">🔥 Show All Products</a>
                <?php else: ?>
                    <a href="index.php?view=sales" class="btn btn-outline-danger w-100 fw-bold">💥 Show Only Sales</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="text-center mb-4">
        <h2 class="display-5 fw-bold neon-glow-text text-white"><?= $view === 'sales' ? 'Current Special Offers 📢' : 'Complete Gear Catalog 🧗' ?></h2>
    </div>

    <div class="row">
        <?php if($res->num_rows == 0): ?>
            <div class="text-center text-muted my-5">No products found matching those criteria.</div>
        <?php else: ?>
            <?php while($p = $res->fetch_assoc()): 
                $is_sale = (!empty($p['sale_price']) && $p['sale_price'] > 0 && $p['sale_price'] < $p['price']);
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card magical-card h-100 shadow-sm position-relative">
                    <?php if($is_sale): ?>
                        <div class="badge-sale">SALE 🔥</div>
                    <?php endif; ?>
                    
                    <div class="img-container">
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="card-img-top product-img" style="height:260px; object-fit:cover;">
                    </div>
                    
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="mb-3">
                            <h4 class="h5 fw-bold mb-2 text-info"><?= htmlspecialchars($p['title']) ?></h4>
                            <p class="text-white-50 small mb-0"><?= htmlspecialchars($p['description']) ?></p>
                        </div>
                        
                        <div class="mt-2">
                            <div class="price-section d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <?php if($is_sale): 
                                        // Υπολογισμός ποσοστού έκπτωσης live στην οθόνη
                                        $discount_percentage = round((($p['price'] - $p['sale_price']) / $p['price']) * 100);
                                    ?>
                                        <span class="old-price-style d-block"><small>Reg:</small> €<?= number_format($p['price'], 2) ?></span>
                                        <span class="new-price-style d-block">€<?= number_format($p['sale_price'], 2) ?></span>
                                        <span class="discount-pct">-<?= $discount_percentage ?>% OFF</span>
                                    <?php else: ?>
                                        <span class="text-white-50 small d-block">Price:</span>
                                        <span class="normal-price-style d-block">€<?= number_format($p['price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <a href="cart.php?add=<?= $p['id'] ?>" class="btn btn-success btn-sm px-3 py-2">Add ⚡</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>