<?php
include "config.php";

// 1. ΑΔΕΙΑΣΜΑ ΚΑΛΑΘΙΟΥ: Αν έρθει σήμα από το redirect, καθαρίζουμε το session
if (isset($_GET['clear_cart']) && $_GET['clear_cart'] == 1) {
    $_SESSION['cart'] = [];
    header("Location: index.php"); 
    exit();
}

// Αν το καλάθι είναι άδειο (και δεν είμαστε στη φάση του redirect), επιστροφή στο index
if (empty($_SESSION['cart']) && !isset($_GET['success'])) {
    header("Location: index.php");
    exit();
}

// Υπολογισμός συνολικού ποσού για την προβολή
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $id = (int)$id;
        $res = $conn->query("SELECT price, sale_price FROM products WHERE id=$id");
        if ($p = $res->fetch_assoc()) {
            $current_price = (!empty($p['sale_price']) && $p['sale_price'] > 0) ? $p['sale_price'] : $p['price'];
            $total += $current_price * $qty;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Climbing Shop - Cinematic Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Background Particles */
        .magic-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: -1; pointer-events: none; }
        .particle { position: absolute; background: rgba(56, 189, 248, 0.2); border-radius: 50%; animation: floatUp 12s infinite linear; }
        @keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-10vh) scale(1.5); opacity: 0; } }

        .checkout-card { background: rgba(30, 41, 59, 0.5) !important; backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.15) !important; border-radius: 24px; }
        .neon-text { text-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }
        .form-control { background-color: rgba(15, 23, 42, 0.6) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: white !important; }
        .form-control:focus { border-color: #38bdf8 !important; box-shadow: 0 0 10px rgba(56, 189, 248, 0.3) !important; }

        /* --- FULL SCREEN CLIMBING LOADING OVERLAY --- */
        #climb-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, #0f172a, #020617); z-index: 9999;
            display: none; align-items: center; justify-content: center; flex-direction: column;
        }

        .rope { width: 4px; height: 280px; background: rgba(255,255,255,0.2); position: relative; border-radius: 2px; }
        .climber { font-size: 3.5rem; position: absolute; left: -24px; bottom: 0; animation: climbRope 2.5s ease-in-out forwards; }

        @keyframes climbRope {
            0% { bottom: 0; transform: translateX(0) rotate(0deg); }
            20% { transform: translateX(8px) rotate(15deg); }
            40% { transform: translateX(-8px) rotate(-15deg); }
            60% { transform: translateX(6px) rotate(10deg); }
            80% { transform: translateX(-6px) rotate(-10deg); }
            100% { bottom: 100%; transform: translateX(0) rotate(0deg); filter: drop-shadow(0 0 15px #38bdf8); }
        }

        /* --- CINEMATIC MAGIC POP-UP CARD --- */
        .cinematic-popup-card {
            background: rgba(15, 23, 42, 0.75) !important;
            backdrop-filter: blur(30px);
            border: 3px solid transparent;
            border-image: linear-gradient(45deg, #38bdf8, #22c55e, #ec4899) 1;
            border-radius: 32px;
            padding: 40px;
            max-width: 550px;
            width: 90%;
            text-align: center;
            box-shadow: 0 0 50px rgba(56, 189, 248, 0.4), inset 0 0 20px rgba(255,255,255,0.05);
            
            /* Το μαγικό 3D εφέ εμφάνισης */
            animation: cinematicIn 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        @keyframes cinematicIn {
            0% { transform: scale(0.2) rotateY(-90deg) rotateX(45deg); opacity: 0; filter: brightness(3); }
            70% { transform: scale(1.05) rotateY(10deg) rotateX(-5deg); opacity: 0.9; }
            100% { transform: scale(1) rotateY(0) rotateX(0); opacity: 1; filter: brightness(1); }
        }

        /* Glowing Checkmark Badge */
        .victory-badge {
            font-size: 4rem;
            background: linear-gradient(135deg, #22c55e, #4ade80);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: floatBadge 3s ease-in-out infinite;
            display: inline-block;
        }
        @keyframes floatBadge {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-10px) scale(1.1); filter: drop-shadow(0 0 15px rgba(34,197,94,0.6)); }
        }

        /* Φωτεινό χρονόμετρο αντίστροφης μέτρησης */
        .countdown-timer {
            font-weight: 900;
            color: #ff4b72;
            font-size: 1.4rem;
            text-shadow: 0 0 12px rgba(255, 75, 114, 0.6);
            display: inline-block;
            animation: pulseTime 1s infinite;
        }
        @keyframes pulseTime { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }
    </style>
</head>
<body class="text-white" style="position: relative;">

<div class="magic-bg">
    <div class="particle" style="width: 15px; height: 15px; left: 10%;"></div>
    <div class="particle" style="width: 25px; height: 25px; left: 70%;"></div>
</div>

<div id="climb-overlay">
    <div id="loading-stage" class="text-center">
        <h3 class="mb-4 fw-bold neon-text" style="color: #38bdf8; letter-spacing: 1px;">🧗‍♂️ CLIMBING TO THE SUMMIT...</h3>
        <div class="rope mx-auto">
            <div class="climber">doc🧗</div>
        </div>
        <p class="text-white-50 mt-3 small">Securing carabiners and knots</p>
    </div>
    
    <div id="success-stage" class="cinematic-popup-card d-none">
        <div class="victory-badge mb-2">👑</div>
        <h2 class="fw-black text-white neon-text mb-1" style="font-size: 2.2rem; letter-spacing: 1px;">SUMMIT REACHED! 🏔️</h2>
        <p class="text-success fw-bold mb-4" style="text-shadow: 0 0 10px rgba(34,197,94,0.3);">✨ Loot Unlocked: Victory Pack Secure ✨</p>
        
        <div class="p-3 my-3 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
            <span class="text-white-50 d-block small text-uppercase">Tracking Code</span>
            <span class="text-info fs-3 fw-bold tracking-wide" style="text-shadow: 0 0 15px rgba(56,189,248,0.5);">#<?= rand(100000, 999999) ?></span>
        </div>
        
        <p class="text-white-bright mt-4 mb-3">
            Returning to Basecamp in <span id="timer" class="countdown-timer">10</span> seconds...
        </p>
        
        <div class="progress bg-dark mb-4" style="height: 6px; border-radius: 10px;">
            <div id="progressBar" class="progress-bar bg-info" style="width: 100%; transition: width 1s linear;"></div>
        </div>
        
        <a href="checkout.php?clear_cart=1" class="btn btn-outline-light btn-sm px-4 rounded-pill fw-bold" style="opacity: 0.7; transition: opacity 0.2s;">Skip Timer & Claim 🚀</a>
    </div>
</div>

<div class="container mt-5" style="max-width: 750px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="neon-text text-white mb-1 fw-bold">🔒 Secure Checkout</h2>
            <p class="text-white-50 small mb-0">Complete your details to deploy your climbing gear</p>
        </div>
        <a href="cart.php" class="btn btn-outline-light btn-sm px-3 fw-bold">← Back to Pack</a>
    </div>

    <div class="checkout-card p-4 shadow-lg">
        <h4 class="mb-4 text-info fw-bold border-bottom border-secondary pb-2">Order Summary: <span class="text-white float-end">Total: €<?= number_format($total, 2) ?></span></h4>
        
        <form id="checkoutForm" onsubmit="triggerClimbAnimation(event)">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input class="form-control" placeholder="John Doe" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input class="form-control" placeholder="+30 697..." required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Shipping Address</label>
                <input class="form-control" placeholder="Street, City, Postal Code" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Payment Method</label>
                <select class="form-select bg-dark text-white">
                    <option>Cash on Delivery (Αντικαταβολή) 📦</option>
                    <option disabled>Credit/Debit Card (🔒 Encrypted - Coming Soon)</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-5 shadow" style="background: linear-gradient(45deg, #22c55e, #16a34a);">Securely Place Order 🚀</button>
        </form>
    </div>
</div>

<script>
function triggerClimbAnimation(event) {
    event.preventDefault(); // Μπλοκάρουμε τη φόρμα
    
    // Εμφανίζουμε το full-screen overlay
    document.getElementById('climb-overlay').style.display = 'flex';
    
    // Όταν ο cute ορειβάτης φτάσει στην κορυφή (2.5 δευτερόλεπτα)
    setTimeout(() => {
        // Εξαφανίζουμε το σκαρφάλωμα
        document.getElementById('loading-stage').classList.add('d-none');
        
        // Σκάει το Magic Pop-up Card με 3D flip animation!
        const successStage = document.getElementById('success-stage');
        successStage.classList.remove('d-none');
        
        // Εκκίνηση αντίστροφης μέτρησης και progress bar
        startCountdown();
    }, 2500);
}

function startCountdown() {
    let timeLeft = 10;
    const timerElement = document.getElementById('timer');
    const progressBar = document.getElementById('progressBar');
    
    const countdownInterval = setInterval(() => {
        timeLeft--;
        timerElement.textContent = timeLeft; // Αλλαγή αριθμού στην κάρτα
        
        // Μειώνουμε το πλάτος της μπάρας αντίστοιχα με τον χρόνο
        progressBar.style.width = (timeLeft * 10) + '%';
        
        if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            // Μεταφορά στην PHP για αυτόματο clear του καλαθιού
            window.location.href = "checkout.php?clear_cart=1";
        }
    }, 1000);
}
</script>

</body>
</html>