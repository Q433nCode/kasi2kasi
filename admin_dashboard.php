<?php include 'header.php'; ?>
<?php include '../auth_check.php'; ?>
<main class="admin-dashboard">
    <div class="card">👥 Total Users<br><strong>120</strong></div>
    <div class="card">🚕 Drivers<br><strong>45</strong></div>
    <div class="card">💳 Payments Today<br><strong>R 8,420</strong></div>
    <div class="card">🛣 Active Routes<br><strong>12</strong></div>
</main>

<style>
.admin-dashboard{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    padding:20px;
}
.card{
    background:#FFD600;
    padding:20px;
    border-radius:10px;
    font-weight:bold;
}
</style>

<?php include 'footer.php'; ?>
