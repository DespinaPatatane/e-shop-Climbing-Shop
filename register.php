<?php 
// Εισαγωγή του αρχείου σύνδεσης με τη βάση δεδομένων
include "config.php"; 

$error = "";

// Έλεγχος αν η φόρμα υποβλήθηκε με τη μέθοδο POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $email = $_POST["email"] ?? "";
    $pass = $_POST["password"] ?? "";

    // Έλεγχος εγκυρότητας πεδίων
    if (empty($username) || empty($email) || empty($pass)) {
        $error = "Please fill all fields!";
    } else {
        // Έλεγχος αν το email χρησιμοποιείται ήδη από άλλον χρήστη
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            // Ασφαλής κρυπτογράφηση κωδικού πρόσβασης (BCRYPT)
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            
            // Εισαγωγή του νέου χρήστη στη βάση με προεπιλεγμένο ρόλο is_admin = 0
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, 0)");
            $stmt->bind_param("sss", $username, $email, $hashed_pass);
            
            if ($stmt->execute()) {
                // Αυτόματη σύνδεση του χρήστη αμέσως μετά την εγγραφή (UX improvement)
                $new_user_id = $conn->insert_id;
                $_SESSION["user_id"] = $new_user_id;
                $_SESSION["username"] = $username;
                $_SESSION["is_admin"] = 0; // Ο νέος χρήστης προφανώς δεν είναι admin
                
                // Ανακατεύθυνση στην αρχική σελίδα με το personalized welcome message
                header("Location: index.php");
                exit();
            } else {
                $error = "Error during registration.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Climbing Shop - Register</title>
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

        /* Glow & 3D Effect στην κάρτα εγγραφής */
        .magical-card {
            background: rgba(30, 41, 59, 0.5) !important;
            backdrop-filter: blur(25px) !important;
            border: 2px solid rgba(34, 197, 94, 0.3) !important; /* Πράσινο border για το register */
            box-shadow: 0 0 40px rgba(34, 197, 94, 0.15);
            animation: cardSpawn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes cardSpawn {
            0% { transform: scale(0.9) translateY(30px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }
        .neon-text {
            text-shadow: 0 0 10px rgba(34, 197, 94, 0.6);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 text-white" style="position: relative;">

<div class="magic-bg">
    <div class="particle" style="width: 15px; height: 15px; left: 20%; animation-duration: 7s;"></div>
    <div class="particle" style="width: 10px; height: 10px; left: 50%; animation-delay: 3s; animation-duration: 5s;"></div>
    <div class="particle" style="width: 22px; height: 22px; left: 80%; animation-delay: 1s; animation-duration: 9s;"></div>
</div>

<div class="login-card magical-card p-4 shadow-lg text-center" style="width: 100%; max-width: 450px;">
    <h3 class="mb-1 neon-text fw-bold">Create Account</h3>
    <div class="mb-4">
        <a href="index.php" class="text-info text-decoration-none small">← Back to Shop</a>
    </div>
    
    <form method="POST" class="text-start">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input class="form-control" name="username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" required>
        </div>
        
        <button class="btn btn-success w-100 mb-2">Sign Up 🚀</button>
    </form>

    <?php if($error): ?>
        <div class="alert alert-danger p-2 text-center mt-3"><?= $error ?></div>
    <?php endif; ?>

    <p class="text-center mt-3 mb-0 text-white-50 small">
        Already have an account? <a href="login.php" class="text-decoration-none text-info">Login</a>
    </p>
</div>

</body>
</html>