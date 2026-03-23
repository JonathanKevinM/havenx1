<?php
require_once 'includes/auth.php';
requireLogin();
$pageTitle = 'Transaction History';
include 'includes/header.php';
?>

<section class="page-header">
    <h1>Transaction History</h1>
    <p>Your recent HVX transactions</p>
</section>

<section class="transaction-list">
    <div class="transaction-item">
        <span class="txn-date">2025-02-20</span>
        <span class="txn-desc">Purchase at GreenMart</span>
        <span class="txn-amount">+50 HVX</span>
    </div>
    <div class="transaction-item">
        <span class="txn-date">2025-02-18</span>
        <span class="txn-desc">Reward redemption - Coffee</span>
        <span class="txn-amount">-30 HVX</span>
    </div>
    <div class="transaction-item">
        <span class="txn-date">2025-02-15</span>
        <span class="txn-desc">Monthly bonus</span>
        <span class="txn-amount">+100 HVX</span>
    </div>
</section>

<style>
.page-header { text-align: center; padding: 2rem; }
.transaction-list { max-width: 600px; margin: 0 auto; }
.transaction-item { display: flex; justify-content: space-between; padding: 1rem; border-bottom: 1px solid #eee; }
.txn-date { color: #666; }
.txn-amount { font-weight: bold; }
</style>

<?php include 'includes/footer.php'; ?>