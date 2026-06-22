<?php
require_once 'config.php';
session_start();

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$action = isset($_GET['action']) && $_GET['action'] == 'register' ? 'register' : 'login';
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if($pdo === null) {
        $error = "Database connection failed. Did you run setup.php?";
    } else {
        if(isset($_POST['login'])) {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } elseif(isset($_POST['register'])) {
            $name = trim($_POST['full_name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if($password !== $confirm_password) {
                $error = "Passwords do not match.";
            } else {
                // Check if email exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if($stmt->fetch()) {
                    $error = "Email already registered.";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, balance) VALUES (?, ?, ?, ?)");
                    // Give new users $1000 starting balance
                    if($stmt->execute([$name, $email, $hashed_password, 1000.00])) {
                        $success = "Registration successful! You can now login.";
                        $action = 'login';
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="container">
    <div class="form-container glass">
        <?php if($action == 'login'): ?>
            <h2>Secure Login</h2>
            <?php if($error) echo "<div class='error-msg mb-4'>$error</div>"; ?>
            <?php if($success) echo "<div class='success-msg mb-4'>$success</div>"; ?>
            
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-full"><i class="fa-solid fa-lock"></i> Login to Account</button>
            </form>
            <p class="text-center mt-4" style="font-size: 0.9rem;">
                Don't have an account? <a href="login.php?action=register" style="color: var(--primary-color);">Register here</a>
            </p>
            
        <?php else: ?>
            <h2>Create Account</h2>
            <?php if($error) echo "<div class='error-msg mb-4'>$error</div>"; ?>
            
            <form method="POST" action="login.php?action=register">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
                <div class="form-group" style="font-size: 0.85rem; opacity: 0.8; margin-bottom: 20px;">
                    <i class="fa-solid fa-shield-check" style="color: var(--secondary-color);"></i> Your data will be encrypted and stored securely using industry standard bcrypt hashing.
                </div>
                <button type="submit" name="register" class="btn btn-primary w-full"><i class="fa-solid fa-user-plus"></i> Open Account</button>
            </form>
            <p class="text-center mt-4" style="font-size: 0.9rem;">
                Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
