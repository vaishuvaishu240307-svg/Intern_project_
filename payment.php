<?php
require_once 'config.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay'])) {
    $amount = (float) $_POST['amount'];
    $recipient = trim($_POST['recipient']);
    $method = $_POST['payment_method'];

    if($amount <= 0) {
        $error = "Please enter a valid amount.";
    } elseif($amount > $user['balance'] && $method == 'balance') {
        $error = "Insufficient funds in your FinTrust account.";
    } else {
        try {
            $pdo->beginTransaction();

            if($method == 'balance') {
                // Deduct from balance
                $new_balance = $user['balance'] - $amount;
                $stmt = $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?");
                $stmt->execute([$new_balance, $user_id]);
                // Update user array for current display
                $user['balance'] = $new_balance;
            }

            // Add transaction
            $description = "Payment to " . htmlspecialchars($recipient) . " via " . ucfirst($method);
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, status) VALUES (?, 'payment', ?, ?, 'completed')");
            $stmt->execute([$user_id, $amount, $description]);

            $pdo->commit();
            $success = "Payment of $" . number_format($amount, 2) . " to $recipient was successful.";
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Payment failed due to a system error. Please try again.";
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="container" style="max-width: 800px; margin: 40px auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
        <h2>Make a Secure Payment</h2>
        <span class="badge" style="position: static; animation: none; padding: 8px 15px; font-size: 0.85rem; display: inline-flex;">
            <i class="fa-solid fa-lock" style="color: var(--secondary-color);"></i> End-to-End Encrypted
        </span>
    </div>

    <div class="card glass">
        <?php if($error) echo "<div class='error-msg mb-4' style='padding: 15px; background: rgba(239, 68, 68, 0.1); border-radius: 8px;'>$error</div>"; ?>
        <?php if($success) echo "<div class='success-msg mb-4'>$success</div>"; ?>
        
        <form method="POST" action="payment.php">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Recipient Name or Email</label>
                    <input type="text" name="recipient" required placeholder="e.g. John Doe">
                </div>
                <div class="form-group">
                    <label>Amount ($)</label>
                    <input type="number" name="amount" step="0.01" min="1" required placeholder="0.00">
                    <small style="opacity: 0.7; margin-top: 5px; display: block;">Available Balance: $<?php echo number_format($user['balance'], 2); ?></small>
                </div>
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <label>Select Payment Method</label>
                <div class="payment-methods">
                    <label class="payment-method active">
                        <input type="radio" name="payment_method" value="balance" checked>
                        <i class="fa-solid fa-wallet" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                        <div>
                            <div style="font-weight: 600;">FinTrust Balance</div>
                            <div style="font-size: 0.85rem; opacity: 0.7;">Instant transfer</div>
                        </div>
                    </label>
                    <label class="payment-method">
                        <input type="radio" name="payment_method" value="card">
                        <i class="fa-brands fa-cc-visa" style="font-size: 1.5rem; color: #1a1f71;"></i>
                        <div>
                            <div style="font-weight: 600;">Credit / Debit Card</div>
                            <div style="font-size: 0.85rem; opacity: 0.7;">Fees may apply</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-group" style="font-size: 0.85rem; opacity: 0.8; margin: 20px 0; background: rgba(16, 185, 129, 0.1); padding: 15px; border-radius: 8px; color: #10B981; border: 1px solid rgba(16,185,129,0.3);">
                <i class="fa-solid fa-shield-check"></i> Your payment is secured by military-grade encryption. We never share your financial details with the recipient.
            </div>

            <button type="submit" name="pay" class="btn btn-primary w-full" style="padding: 15px; font-size: 1.1rem;">
                <i class="fa-solid fa-paper-plane"></i> Send Payment Securely
            </button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
