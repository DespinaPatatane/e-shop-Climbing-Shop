<?php
include "config.php";

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 1. ΠΡΟΣΘΗΚΗ ΠΡΟΪΟΝΤΟΣ
if(isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit();
}

// 2. ΜΕΙΩΣΗ ΠΟΣΟΤΗΤΑΣ
if(isset($_GET['decrease'])) {
    $id = (int)$_GET['decrease'];
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]--;
        if($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit();
}

// 3. ΑΜΕΣΗ ΑΦΑΙΡΕΣΗ (REMOVE)
if(isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Climbing Shop - Magical Interactive Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Background Particles */
        .magic-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: -1; pointer-events: none; }
        .particle { position: absolute; background: rgba(56, 189, 248, 0.2); border-radius: 50%; animation: floatUp 12s infinite linear; }
        @keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-10vh) scale(1.5); opacity: 0; } }

        /* Το κεντρικό Glassmorphic box του καλάθιου */
        .cart-wrapper { 
            background: rgba(30, 41, 59, 0.4) !important; 
            backdrop-filter: blur(25px); 
            border: 1px solid rgba(255, 255, 255, 0.15) !important; 
            border-radius: 24px;
            transition: transform 0.6s cubic-bezier(0.64, 0, 0.78, 0), opacity 0.5s ease;
        }
        
        .neon-glow-text { text-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }

        /* --- CHECKOUT DASH ANIMATION (Για όλο το καλάθι) --- */
        .checkout-dash-exit {
            animation: dashToRight 0.65s cubic-bezier(0.6, -0.28, 0.735, 0.045) forwards;
            pointer-events: none;
        }
        @keyframes dashToRight {
            0% { transform: scale(1) translateX(0); opacity: 1; }
            25% { transform: scale(0.95) translateX(-20px); opacity: 0.9; } /* Μικρό τράβηγμα πίσω για "φόρα" */
            100% { transform: scale(0.85) translateX(150vw); opacity: 0; filter: blur(5px); } /* Εκτόξευση δεξιά */
        }

        /* --- CLIMBING REMOVE ANIMATION (Για μεμονωμένα προϊόντα) --- */
        .cart-item-magical {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }
        .climb-up-exit {
            animation: climbAway 0.7s cubic-bezier(0.55, 0.055, 0.675, 0.19) forwards;
            pointer-events: none;
        }
        @keyframes climbAway {
            0% { transform: translateY(0) scale(1); opacity: 1; }
            30% { transform: translateY(15px) scale(0.97); opacity: 0.9; }
            100% { transform: translateY(-150vh) scale(0.8); opacity: 0; filter: blur(4px); }
        }

        /* Quantity Controls UI */
        .qty-btn {
            width: 34px; height: 34px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%; border: 1px solid rgba(255, 255, 255, 0.4);
            color: #ffffff !important; background: rgba(255,255,255,0.1);
            text-decoration: none; font-weight: bold; transition: all 0.2s;
        }
        .qty-btn:hover { background: #38bdf8; border-color: #38bdf8; transform: scale(1.1); color: #020617 !important; }
        .qty-number { font-size: 1.2rem; font-weight: 800; width: 40px; text-align: center; display: inline-block; color: #ffffff !important; }

        .btn-pulse { position: relative; animation: pulseGlow 2s infinite; }
        @keyframes pulseGlow { 0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.5); } 70% { box-shadow: 0 0 0 15px rgba(34, 197, 94, 0); } 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); } }
        
        /* Καθαρά Λευκά και Φωτεινά Fonts */
        .text-white-pure { color: #ffffff !important; }
        .text-white-bright { color: #f8fafc !important; }
        .text-cyan-glow { color: #38bdf8 !important; text-shadow: 0 0 8px rgba(56, 189, 248, 0.3); }
        .text-muted-bright { color: #cbd5e1 !important; }
    </style>
</head>
<body class="text-white" style="position: relative;">

<div class="magic-bg">
    <div class="particle" style="width: 15px; height: 15px; left: 8%; animation-duration: 10s;"></div>
    <div class="particle" style="width: 22px; height: 22px; left: 45%; animation-delay: 2s; animation-duration: 13s;"></div>
</div>

<div class="container mt-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="neon-glow-text text-white-pure mb-1 fw-bold">🛒 Your Pack</h2>
            <p class="text-muted-bright small mb-0">Adjust weights and secure your climbing gear</p>
        </div>
        <a href="index.php" class="btn btn-outline-light btn-sm px-3 fw-bold">← Continue Shopping</a>
    </div>

    <div id="cartWrapper" class="cart-wrapper p-4 shadow-lg">
        <?php 
        $total = 0;
        if (empty($_SESSION['cart'])): 
        ?>
            <div class="text-center py-5">
                <h4 class="text-white-pure fw-bold">Your gear pack is empty... 🧗‍♂️</h4>
                <a href="index.php" class="btn btn-info btn-sm mt-2 text-white-pure fw-bold">Get Equipped</a>
            </div>
        <?php else: ?>
            
            <div class="mb-4">
                <?php 
                foreach($_SESSION['cart'] as $id => $qty):
                    $id = (int)$id;
                    $res = $conn->query("SELECT * FROM products WHERE id=$id");
                    $p = $res->fetch_assoc();
                    
                    $current_price = (!empty($p['sale_price']) && $p['sale_price'] > 0) ? $p['sale_price'] : $p['price'];
                    $subtotal = $current_price * $qty;
                    $total += $subtotal;
                ?>
                <div class="cart-item-magical d-flex justify-content-between align-items-center p-3 mb-3" id="product-row-<?= $id ?>">
                    <div class="d-flex align-items-center">
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="rounded me-3" style="width: 65px; height: 65px; object-fit: cover; border: 1px solid rgba(255,255,255,0.2);">
                        <div>
                            <h5 class="mb-1 text-cyan-glow fw-bold"><?= htmlspecialchars($p['title']) ?></h5>
                            <span class="text-white-bright small">Price: <b>€<?= number_format($current_price, 2) ?></b></span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mx-3">
                        <a href="cart.php?decrease=<?= $id ?>" class="qty-btn">-</a>
                        <span class="qty-number"><?= $qty ?></span>
                        <a href="cart.php?add=<?= $id ?>" class="qty-btn">+</a>
                    </div>

                    <div class="text-end">
                        <div class="fs-4 fw-bold text-white-pure mb-1">€<?= number_format($subtotal, 2) ?></div>
                        <a href="cart.php?remove=<?= $id ?>" class="text-danger fw-bold small text-decoration-none" onclick="animateClimb(event, <?= $id ?>)">Remove 🗑️</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-bright d-block small fw-semibold">Grand Total</span>
                    <span class="fs-1 fw-bold text-white-pure neon-glow-text">€<?= number_format($total, 2) ?></span>
                </div>
                <div>
                    <a href="checkout.php" class="btn btn-success btn-pulse px-5 py-2 fw-bold text-white-pure" onclick="animateCheckout(event)">Proceed to Checkout 🚀</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// 1. Animation για τη διαγραφή ενός προϊόντος (Climb Up)
function animateClimb(event, productId) {
    event.preventDefault();
    const row = document.getElementById('product-row-' + productId);
    if (row) {
        row.classList.add('climb-up-exit');
        setTimeout(() => {
            window.location.href = event.target.href;
        }, 650);
    }
}

// 2. ΝΕΟ: Animation για το κουμπί Checkout (Dash to Right)
function animateCheckout(event) {
    event.preventDefault(); // Σταματάμε το άμεσο redirect
    
    const wrapper = document.getElementById('cartWrapper');
    if (wrapper) {
        wrapper.classList.add('checkout-dash-exit'); // Ενεργοποιούμε το "πέταγμα" στα δεξιά
        
        // Περιμένουμε 600ms να ολοκληρωθεί η κίνηση και μετά πάμε στο checkout.php
        setTimeout(() => {
            window.location.href = event.target.href;
        }, 600);
    }
}
</script>

</body>
</html>