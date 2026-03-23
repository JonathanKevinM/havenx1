<?php
require_once 'includes/auth.php';
requireLogin();
$pageTitle = 'Exchange Calculator';
include 'includes/header.php';
?>

<section class="page-header">
    <h1>HVX Exchange Calculator</h1>
    <p>Convert HVX to your local currency</p>
</section>

<section class="calculator">
    <div class="calc-card">
        <label>HVX Amount</label>
        <input type="number" id="hvxInput" placeholder="Enter HVX" value="100">
        <button onclick="calculate()">Convert</button>
        <p id="result">≈ KSh 1,000</p>
        <small>(Rate: 1 HVX = 10 KSh)</small>
    </div>
</section>

<style>
.calculator { display: flex; justify-content: center; padding: 2rem; }
.calc-card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); width: 300px; }
.calc-card input, .calc-card button { width: 100%; padding: 0.8rem; margin: 0.5rem 0; border: 1px solid #ddd; border-radius: 5px; }
.calc-card button { background: linear-gradient(135deg,#667eea,#764ba2); color: white; border: none; cursor: pointer; }
#result { font-size: 1.5rem; font-weight: bold; margin-top: 1rem; }
</style>

<script>
function calculate() {
    const hvx = document.getElementById('hvxInput').value;
    const ksh = hvx * 10;
    document.getElementById('result').innerText = `≈ KSh ${ksh.toLocaleString()}`;
}
</script>

<?php include 'includes/footer.php'; ?>