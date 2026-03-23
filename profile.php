<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$userId = $_SESSION['user_id'];

if ($method === 'GET') {
    // Fetch user data
    $stmt = $pdo->prepare("SELECT username, name, email, phone, location, bio, occupation, profile_image FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch wallet stats
    $stmt = $pdo->prepare("SELECT hvx_balance FROM wallets WHERE user_id = ?");
    $stmt->execute([$userId]);
    $wallet = $stmt->fetch(PDO::FETCH_ASSOC);
    $balance = $wallet ? $wallet['hvx_balance'] : 0;

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE user_id = ?");
    $stmt->execute([$userId]);
    $transactionsCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_rewards WHERE user_id = ?");
    $stmt->execute([$userId]);
    $rewardsRedeemedCount = $stmt->fetchColumn();

    // Monthly earnings sum (current month)
    $currentMonth = date('Y-m-01 00:00:00');
    $nextMonth = date('Y-m-01', strtotime('+1 month'));
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'earn' AND created_at >= ? AND created_at < ?");
    $stmt->execute([$userId, $currentMonth, $nextMonth]);
    $monthlyEarnings = $stmt->fetchColumn() ?: 0;

    echo json_encode([
        'username' => $user['username'],
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'location' => $user['location'],
        'bio' => $user['bio'],
        'occupation' => $user['occupation'],
        'profile_image' => $user['profile_image'],
        'hvx_balance' => $balance,
        'transactions' => $transactionsCount,
        'rewards_redeemed' => $rewardsRedeemedCount,
        'monthly_earnings' => $monthlyEarnings
    ]);
} elseif ($method === 'PUT') {
    // Handle profile update (unchanged from before, but we don't touch wallet stats here)
    // ... (previous code)
}
?>