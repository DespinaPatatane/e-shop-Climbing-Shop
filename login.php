<?php 
// Εισαγωγή του αρχείου σύνδεσης με τη βάση δεδομένων και έναρξης του session
include "config.php"; 

$error = "";

// Έλεγχος αν η φόρμα υποβλήθηκε με τη μέθοδο POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? "";
    $pass = $_POST["password"] ?? "";

    // Προσθήκη του is_admin στο SELECT query για τον έλεγχο δικαιωμάτων διαχειριστή
    $stmt = $conn->prepare("SELECT id, username, password, is_admin FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    // Αν βρεθεί ο χρήστης, ελέγχουμε τον κρυπτογραφημένο κωδικό
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($pass, $user["password"])) {
            // Αποθήκευση στοιχείων και ρόλου (Admin) στο Session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["is_admin"] = $user["is_admin"]; 
            
            // Ανακατεύθυνση στην αρχική σελίδα
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Invalid credentials.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Climbing Shop - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Background Particles */
        .magic-bg {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            overflow: hidden; z-index: -1;
        }
        .particle {
            position: absolute;
            background: rgba(56, 189, 248, 0.3);
            border-radius: 50%;
            animation: floatUp 8s infinite linear;
        }
        @keyframes floatUp {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

        /* Glow & 3D Effect στην κάρτα */
        .magical-card {
            background: rgba(30, 41, 59, 0.5) !important;
            backdrop-filter: blur(25px) !important;
            border: 2px solid rgba(129, 140, 248, 0.3) !important;
            box-shadow: 0 0 40px rgba(129, 140, 248, 0.2);
            animation: cardSpawn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes cardSpawn {
            0% { transform: scale(0.9) translateY(30px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }
        .neon-text {
            text-shadow: 0 0 10px rgba(56, 189, 248, 0.6);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 text-white" style="position: relative;">

<div class="magic-bg">
    <div class="particle" style="width: 10px; height: 10px; left: 15%; animation-duration: 6s;"></div>
    <div class="particle" style="width: 18px; height: 18px; left: 40%; animation-delay: 2s; animation-duration: 8s;"></div>
    <div class="particle" style="width: 12px; height: 12px; left: 75%; animation-delay: 1s; animation-duration: 7s;"></div>
</div>

<div class="login-card magical-card p-4 shadow-lg text-center" style="width: 100%; max-width: 450px;">
    <h3 class="mb-1 neon-text fw-bold">Climbing Shop Login</h3>
    <div class="mb-4">
        <a href="index.php" class="text-info text-decoration-none small">← Back to Shop</a>
    </div>

    <form method="POST" class="text-start">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" id="passInput" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="showPass" onclick="togglePassword()">
            <label class="form-check-label text-white-50" for="showPass">Show Password</label>
        </div>
        <button class="btn btn-primary w-100 mb-2">Login ⚡</button>
    </form>

    <?php if($error): ?>
        <div class="alert alert-danger p-2 text-center mt-3"><?= $error ?></div>
    <?php endif; ?>

    <p class="text-center mt-3 mb-0 text-white-50 small">
        Don't have an account? <a href="register.php" class="text-decoration-none text-info">Sign up</a>
    </p>
</div>

<script>
function togglePassword() {
    let p = document.getElementById('passInput');
    p.type = p.type === "password" ? "text" : "password";
}
</script>
</body>
</html>