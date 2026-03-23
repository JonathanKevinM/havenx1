    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h2 class="footer-logo">HavenX</h2>
                <p>Empowering communities through smart access to shops, health, entertainment, and wellness within the HVX ecosystem.</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/havenX/dashboard.php">Dashboard</a></li>
                    <li><a href="/havenX/profile.php">Profile</a></li>
                    <li><a href="/havenX/wallet.php">Wallet</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>Contact Us</h3>
                <p>Email: mk.kevinjonathan@gmail.com</p>
                <p>Phone: +254 781836357</p>
                <div class="footer-social">
                    <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook"></a>
                    <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram"></a>
                    <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter"></a>
                    <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="LinkedIn"></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 HavenX. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="/havenX/assets/js/main.js"></script>
    <!-- Fallback inline script in case main.js fails to load -->
    <script>
        if (typeof toggleMenu !== 'function') {
            function toggleMenu() {
                var menu = document.getElementById('sideMenu');
                var overlay = document.getElementById('menuOverlay');
                if (menu) menu.classList.toggle('active');
                if (overlay) overlay.classList.toggle('active');
            }
        }
    </script>
    <?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>