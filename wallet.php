<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

$userId = $_SESSION['user_id'];

// Get current balance
$stmt = $pdo->prepare("SELECT hvx_balance FROM wallets WHERE user_id = ?");
$stmt->execute([$userId]);
$wallet = $stmt->fetch(PDO::FETCH_ASSOC);
$balance = $wallet ? $wallet['hvx_balance'] : 0;

// Get total transactions count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE user_id = ?");
$stmt->execute([$userId]);
$transactionsCount = $stmt->fetchColumn();

// Get rewards redeemed count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM user_rewards WHERE user_id = ?");
$stmt->execute([$userId]);
$rewardsRedeemedCount = $stmt->fetchColumn();

// Get monthly earnings sum (current month)
$currentMonth = date('Y-m-01 00:00:00');
$nextMonth = date('Y-m-01', strtotime('+1 month'));
$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'earn' AND created_at >= ? AND created_at < ?");
$stmt->execute([$userId, $currentMonth, $nextMonth]);
$monthlyEarnings = $stmt->fetchColumn() ?: 0;

echo json_encode([
    'hvx_balance' => $balance,
    'transactions' => $transactionsCount,
    'rewards_redeemed' => $rewardsRedeemedCount,
    'monthly_earnings' => $monthlyEarnings
]);
?>