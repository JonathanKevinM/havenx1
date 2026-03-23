<?php
session_start();
$pageTitle = 'Home';
include 'includes/header.php';
?>

<section class="welcome-section">
    <div class="welcome-content">
        <h1 id="typedHeading" class="typewriter"></h1>
        <p id="typedParagraph1"></p>
        <p id="typedParagraph2"></p>
        <button class="btn" style="opacity: 0;" id="learnMoreBtn" onclick="window.location.href='/havenx/wallet.php'">Explore Wallet</button>
    </div>
    <div class="welcome-image">
        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800" alt="HavenX Services">
    </div>
</section>

<section class="info-section">
    <div class="card">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400" alt="Retail Shop" />
        <h3>Explore Retail Shops</h3>
        <p>Dive into a range of retail shops that accept HVX points for purchases.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Shop Now</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=400" alt="Minimalls" />
        <h3>Discover Local Minimalls</h3>
        <p>Visit local minimalls participating in the Haven X ecosystem.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Find Minimalls</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400" alt="Cafes" />
        <h3>Cafes & Restaurants</h3>
        <p>Enjoy delicious meals at HVX partner cafes and restaurants.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Visit Cafes</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1514306191717-452ec28c7814?w=400" alt="Entertainment" />
        <h3>Entertainment Retailers</h3>
        <p>Have fun while earning HVX points at local entertainment venues.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Explore Entertainment</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=400" alt="Hospitals" />
        <h3>Access Hospitals</h3>
        <p>Find HVX partner hospitals for quality healthcare services.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Find Hospitals</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=400" alt="Health Consultation" />
        <h3>Health Consultation Services</h3>
        <p>Book consultations with certified healthcare professionals.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Book Consultation</button>
    </div>
    <div class="card">
        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400" alt="Wellness Programs" />
        <h3>Wellness Programs</h3>
        <p>Join wellness programs focused on mental and physical health.</p>
        <button class="btn" onclick="alert('Feature coming soon!')">Join Programs</button>
    </div>
</section>

<section class="erp-page">
    <header class="erp-headline">
        <h1>Exciting Entertainment Options</h1>
        <h2>Engage with a variety of entertainment choices designed to enrich your leisure time.</h2>
    </header>
    <div class="erp-content">
        <div class="erp-feature">
            <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400" alt="Fun Games" />
            <div class="erp-text">
                <h3>Fun-Filled Games</h3>
                <p>Explore a diverse selection of games within the HavenX ecosystem.</p>
            </div>
        </div>
        <div class="erp-feature">
            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400" alt="Upcoming Events" />
            <div class="erp-text">
                <h3>Upcoming Events</h3>
                <p>Stay updated with the latest events happening near you.</p>
            </div>
        </div>
        <div class="erp-feature">
            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=400" alt="Retail Shops" />
            <div class="erp-text">
                <h3>Retail Shops & Mini Malls</h3>
                <p>Discover partner retail stores where you can shop using HVX points.</p>
            </div>
        </div>
        <div class="erp-feature">
            <img src="https://images.unsplash.com/photo-1607083206869-4c7672e72a8a?w=400" alt="Exclusive Offers" />
            <div class="erp-text">
                <h3>Exclusive Offers</h3>
                <p>Unlock exclusive deals available only to HavenX users.</p>
            </div>
        </div>
    </div>
</section>

<script>
async function initHome() {
    const heading = document.getElementById('typedHeading');
    const para1 = document.getElementById('typedParagraph1');
    const para2 = document.getElementById('typedParagraph2');
    const btn = document.getElementById('learnMoreBtn');

    let username = 'Guest';
    try {
        const res = await fetch('/havenx/api/profile.php');
        if (res.ok) {
            const data = await res.json();
            username = data.username;
        }
    } catch (e) { /* ignore */ }

    const headingText = `Welcome back, ${username}!`;
    const para1Text = 'Discover a world of convenience and rewards. From shopping at retail stores, enjoying cafes and entertainment, to accessing healthcare and wellness programs — all powered by your HVX points.';
    const para2Text = 'Use HVX to maximize your benefits, save money, and unlock exclusive offers tailored for you. Your journey to smarter spending starts here!';

    typeWriter(heading, headingText, 80, () => {
        para1.style.whiteSpace = 'normal';
        typeWriter(para1, para1Text, 20, () => {
            para2.style.whiteSpace = 'normal';
            typeWriter(para2, para2Text, 20, () => {
                btn.style.transition = 'opacity 0.5s ease';
                btn.style.opacity = '1';
            });
        });
    });
}

function typeWriter(element, text, speed, callback) {
    let i = 0;
    element.textContent = '';
    element.style.borderRight = '3px solid #667eea';
    function type() {
        if (i < text.length) {
            element.textContent += text.charAt(i);
            i++;
            setTimeout(type, speed);
        } else {
            element.style.borderRight = 'none';
            if (callback) setTimeout(callback, 300);
        }
    }
    type();
}

document.addEventListener('DOMContentLoaded', initHome);
</script>

<?php include 'includes/footer.php'; ?>