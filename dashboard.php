<?php
require_once 'includes/auth.php';
requireLogin();
$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="dashboard-stats" id="statsContainer">
    <div class="stat-box">
        <div class="stat-value" id="statBalance">-</div>
        <div class="stat-label">HVX Balance</div>
    </div>
    <div class="stat-box">
        <div class="stat-value" id="statTransactions">-</div>
        <div class="stat-label">Total Transactions</div>
    </div>
    <div class="stat-box">
        <div class="stat-value" id="statRewards">-</div>
        <div class="stat-label">Rewards Redeemed</div>
    </div>
    <div class="stat-box">
        <div class="stat-value" id="statMonthly">-</div>
        <div class="stat-label">This Month's Earnings</div>
    </div>
</div>

<div class="recent-section">
    <h2>Recent Transactions</h2>
    <div id="recentTransactions"></div>
</div>

<div class="offers-section">
    <h2>Featured Offers</h2>
    <div id="offersContainer"></div>
</div>

<!-- Partner Businesses Section -->
<section class="info-section">
    <h2 style="width:100%; text-align:center; margin-bottom:2rem;">Our Partners in the HavenX Ecosystem</h2>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Gaming Cafe">
        <h3>Pixel Arena</h3>
        <p>Gaming cafe with high‑end PCs, consoles, and tournaments. Earn HVX for every hour played.</p>
        <button class="btn" onclick="alert('Visit Pixel Arena')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400" alt="Restaurant">
        <h3>Spice Route Kitchen</h3>
        <p>Authentic Indian and African cuisine. Pay with HVX and get 5% bonus points.</p>
        <button class="btn" onclick="alert('Visit Spice Route Kitchen')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Gaming Cafe">
        <h3>Level Up Lounge</h3>
        <p>VR gaming, esports events, and a cozy lounge. HVX accepted for all services.</p>
        <button class="btn" onclick="alert('Visit Level Up Lounge')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400" alt="Restaurant">
        <h3>Java Junction</h3>
        <p>Specialty coffee and artisanal sandwiches. Redeem HVX for free drinks.</p>
        <button class="btn" onclick="alert('Visit Java Junction')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Gaming Cafe">
        <h3>CyberCore Arena</h3>
        <p>24/7 gaming hub with tournaments and streaming booths. Earn HVX per hour.</p>
        <button class="btn" onclick="alert('Visit CyberCore Arena')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400" alt="Restaurant">
        <h3>Bayside Grill</h3>
        <p>Seafood and grill with waterfront view. HVX points double on weekends.</p>
        <button class="btn" onclick="alert('Visit Bayside Grill')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Gaming Cafe">
        <h3>Neon Nexus</h3>
        <p>Retro arcade and modern gaming lounge. HVX accepted for tokens and food.</p>
        <button class="btn" onclick="alert('Visit Neon Nexus')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400" alt="Restaurant">
        <h3>The Urban Pantry</h3>
        <p>Farm‑to‑table dining with a focus on local ingredients. 10% HVX cashback.</p>
        <button class="btn" onclick="alert('Visit The Urban Pantry')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Gaming Cafe">
        <h3>Frag Out Esports</h3>
        <p>Professional gaming arena and coaching. Earn HVX for every match played.</p>
        <button class="btn" onclick="alert('Visit Frag Out Esports')">Visit</button>
    </div>

    <div class="card">
        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400" alt="Restaurant">
        <h3>Zaika Fusion</h3>
        <p>Fusion Indian and continental dishes. HVX welcome for all orders above KSh 500.</p>
        <button class="btn" onclick="alert('Visit Zaika Fusion')">Visit</button>
    </div>
</section>

<script>
async function loadDashboard() {
    try {
        const res = await fetch('/havenX/api/wallet.php');
        const data = await res.json();
        document.getElementById('statBalance').innerText = data.hvx_balance;
        document.getElementById('statTransactions').innerText = data.transactions;
        document.getElementById('statRewards').innerText = data.rewards_redeemed;
        document.getElementById('statMonthly').innerText = data.monthly_earnings;
    } catch(e) { console.error(e); }

    const sampleTxns = [
        { date: '2025-03-21', desc: 'Coffee at BrewHouse', amount: '+25 HVX' },
        { date: '2025-03-20', desc: 'Grocery at GreenMart', amount: '+150 HVX' },
        { date: '2025-03-19', desc: 'Movie Ticket', amount: '-50 HVX' }
    ];
    const container = document.getElementById('recentTransactions');
    container.innerHTML = sampleTxns.map(t => `
        <div class="transaction-item">
            <span>${t.date}</span>
            <span>${t.desc}</span>
            <span>${t.amount}</span>
        </div>
    `).join('');

    const offers = [
        { title: 'Free Coffee', points: 50, link: '/havenX/rewards_offers.php' },
        { title: '10% Discount', points: 100, link: '/havenX/rewards_offers.php' },
        { title: 'Movie Ticket', points: 200, link: '/havenX/rewards_offers.php' }
    ];
    const offersContainer = document.getElementById('offersContainer');
    offersContainer.innerHTML = offers.map(o => `
        <a href="${o.link}" class="offer-item">
            <h3>${o.title}</h3>
            <p>${o.points} HVX</p>
            <button class="btn">Redeem</button>
        </a>
    `).join('');
}

document.addEventListener('DOMContentLoaded', loadDashboard);
</script>

<?php include 'includes/footer.php'; ?>