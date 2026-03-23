<?php
require_once 'includes/auth.php';
requireLogin();
$pageTitle = 'Rewards & Offers';
include 'includes/header.php';

// Fetch active rewards from database
$stmt = $pdo->prepare("SELECT id, name, description, hvx_cost FROM rewards WHERE is_active = 1 ORDER BY hvx_cost ASC");
$stmt->execute();
$rewards = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="page-header">
    <h1>Rewards & Offers</h1>
    <p>Redeem your HVX points for exclusive perks</p>
</section>

<section class="offers-grid">
    <?php if (count($rewards) > 0): ?>
        <?php foreach ($rewards as $reward): ?>
            <div class="offer-card">
                <h3><?php echo htmlspecialchars($reward['name']); ?></h3>
                <p><?php echo htmlspecialchars($reward['description']); ?></p>
                <span class="points"><?php echo $reward['hvx_cost']; ?> HVX</span>
                <button class="redeem-btn" data-reward-id="<?php echo $reward['id']; ?>" data-cost="<?php echo $reward['hvx_cost']; ?>">Redeem</button>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No rewards available at the moment. Check back later!</p>
    <?php endif; ?>
</section>

<script>
document.querySelectorAll('.redeem-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
        const rewardId = btn.dataset.rewardId;
        const cost = parseInt(btn.dataset.cost);
        if (confirm(`Redeem this reward for ${cost} HVX?`)) {
            try {
                const res = await fetch('/havenX/api/redeem.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ reward_id: rewardId })
                });
                const data = await res.json();
                if (res.ok) {
                    alert('Reward redeemed successfully!');
                    location.reload();
                } else {
                    alert(data.message || 'Redemption failed');
                }
            } catch (err) {
                alert('Network error');
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>