<?php
require_once 'config.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch transactions
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>

<?php require_once 'includes/header.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px; flex-wrap: wrap; gap: 20px;">
        <h2>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
        <span class="badge" style="position: static; animation: none; padding: 8px 15px; font-size: 0.85rem; display: inline-flex;">
            <i class="fa-solid fa-shield-check" style="color: var(--secondary-color);"></i> Session Secured
        </span>
    </div>

    <div class="dashboard-grid">
        <!-- Sidebar / Balances -->
        <div>
            <div class="card glass balance-card mb-4">
                <h3>Available Balance</h3>
                <div class="amount">$<?php echo number_format($user['balance'], 2); ?></div>
                <div style="font-size: 0.9rem; opacity: 0.9;">
                    <i class="fa-solid fa-arrow-trend-up"></i> +2.4% this month
                </div>
            </div>
            
            <div class="card glass">
                <h3 style="margin-bottom: 20px;">Quick Actions</h3>
                <a href="payment.php" class="btn btn-primary w-full mb-4" style="justify-content: flex-start;"><i class="fa-solid fa-money-bill-transfer"></i> Make a Transfer</a>
                <a href="#" class="btn btn-outline w-full mb-4" style="justify-content: flex-start;"><i class="fa-solid fa-file-invoice"></i> Pay Bills</a>
                <a href="#" class="btn btn-outline w-full" style="justify-content: flex-start;"><i class="fa-solid fa-credit-card"></i> Manage Cards</a>
            </div>
        </div>

        <!-- Main Content / Transactions -->
        <div class="card glass">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>Recent Transactions</h3>
                <a href="#" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">View All</a>
            </div>
            
            <?php if(empty($transactions)): ?>
                <div style="text-align: center; padding: 40px; opacity: 0.6;">
                    <i class="fa-solid fa-receipt" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <p>No recent transactions found.</p>
                </div>
            <?php else: ?>
                <div class="transactions">
                    <table>
                        <thead>
                            <tr>
                                <th>Transaction</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align: right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transactions as $t): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div class="type-icon <?php echo $t['type']; ?>">
                                                <?php if($t['type'] == 'deposit') echo '<i class="fa-solid fa-arrow-down"></i>'; ?>
                                                <?php if($t['type'] == 'withdrawal') echo '<i class="fa-solid fa-arrow-up"></i>'; ?>
                                                <?php if($t['type'] == 'payment') echo '<i class="fa-solid fa-shopping-cart"></i>'; ?>
                                                <?php if($t['type'] == 'transfer') echo '<i class="fa-solid fa-exchange-alt"></i>'; ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: 500;"><?php echo ucfirst($t['type']); ?></div>
                                                <div style="font-size: 0.85rem; opacity: 0.7;"><?php echo htmlspecialchars($t['description']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="opacity: 0.8; font-size: 0.9rem;">
                                        <?php echo date('M d, Y', strtotime($t['created_at'])); ?>
                                    </td>
                                    <td>
                                        <span class="status <?php echo $t['status']; ?>"><?php echo ucfirst($t['status']); ?></span>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; <?php echo ($t['type'] == 'deposit') ? 'color: #10B981;' : ''; ?>">
                                        <?php echo ($t['type'] == 'deposit') ? '+' : '-'; ?>$<?php echo number_format($t['amount'], 2); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
