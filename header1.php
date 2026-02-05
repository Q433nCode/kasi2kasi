<!-- header.php -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<header class="site-header">
    <div class="logo-box">
        <i class="fa-solid fa-taxi logo-icon"></i>
        <h2>Kasi2KasiPay</h2>
    </div>

    <nav>
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="verify.php"><i class="fa-solid fa-qrcode"></i> Verify Payment</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</header>

<style>
.site-header{
    background:#111;
    color:white;
    padding:15px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.logo-box{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-icon{
    color:#FFD600;
    font-size:28px;
    animation:bounce 2s infinite;
}

.site-header nav a{
    color:white;
    margin:0 12px;
    text-decoration:none;
    font-weight:bold;
}

.site-header nav a i{
    color:#FFD600;
}

@keyframes bounce{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-6px);}
}
</style>
