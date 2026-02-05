<!-- footer.php -->
<footer class="site-footer">
    <div class="taxi-animation">
        <i class="fa-solid fa-taxi taxi"></i>
        <i class="fa-solid fa-taxi taxi delay"></i>
    </div>

    <p>
        <i class="fa-solid fa-wallet"></i>
        Kasi2KasiPay © 2026
    </p>
</footer>

<style>
.site-footer{
    background:#000;
    color:white;
    text-align:center;
    padding:15px;
}

.taxi-animation{
    width:100%;
    height:70px;
    overflow:hidden;
    position:relative;
    margin-bottom:8px;
}

.taxi{
    position:absolute;
    top:20px;
    left:-80px;
    font-size:32px;
    color:#FFD600;
    animation:drive 6s linear infinite;
}

.taxi.delay{
    animation-delay:3s;
    opacity:0.7;
}

@keyframes drive{
    0%{transform:translateX(-120px);}
    100%{transform:translateX(110vw);}
}
</style>
