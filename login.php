<!DOCTYPE html>
<html>
<head>
    <title>Kasi2KasiPay Login</title>
    <style>
        body{
            margin:0;
            background:#111;
            font-family:Arial, sans-serif;
            color:#fff;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .container{
            width:350px;
            background:#1a1a1a;
            padding:20px;
            border-radius:20px;
            box-shadow:0 0 15px #000;
            position:relative;
            overflow:hidden;
        }

        h2{ text-align:center; }

        form{
            display:flex;
            flex-direction:column;
            gap:15px;
            transition:0.6s;
        }

        input{
            padding:12px;
            border:none;
            border-radius:10px;
            background:#222;
            color:white;
        }

        button{
            padding:12px;
            background:#0d6efd;
            border:none;
            color:white;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
        }

        .toggle-btn{
            text-align:center;
            margin-top:10px;
            color:#0d6efd;
            cursor:pointer;
        }

        /* Sliding Panels */
        .form-wrapper{
            position:relative;
            width:200%;
            display:flex;
            transition:0.6s ease-in-out;
        }

        .login-box, .register-box{
            width:50%;
            padding:10px;
        }

        .slide-register{
            transform:translateX(-50%);
        }

    </style>
</head>

<body>

<div class="container">

    <div class="form-wrapper" id="formWrapper">

        <!-- Login Form -->
        <div class="login-box">
            <h2>Login</h2>
            <form action="login_process.php" method="POST">
                <input type="text" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Login</button>
            </form>

            <div class="toggle-btn" onclick="showRegister()">Don't have an account? Register</div>
        </div>

        <!-- Register Form -->
        <div class="register-box">
            <h2>Register</h2>
            <form action="register_process.php" method="POST">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="text" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Register</button>
            </form>

            <div class="toggle-btn" onclick="showLogin()">Already have an account? Login</div>
        </div>

    </div>

</div>

<script>
function showRegister(){
    document.getElementById("formWrapper").classList.add("slide-register");
}

function showLogin(){
    document.getElementById("formWrapper").classList.remove("slide-register");
}
</script>

</body>
</html>
