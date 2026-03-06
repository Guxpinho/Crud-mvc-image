<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="">
                <h1>Create Accout</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa--brands fa-google-plus-g"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-facebook-f"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-github"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-linkedin-in"></i>
                    </a>
                </div>
                <span>or use your email for registeration</span>
                <input type="text" placeholder="name">
                <input type="email" placeholder="email">
                <input type="password" placeholder="password">
                <button>sign up</button>
                
            </form>
        </div>
        <div class="form-container sign-in">
            <form action="">
                <h1>Sign in</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa--brands fa-google-plus-g"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-facebook-f"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-github"></i>
                    </a>    <a href="#" class="icon"><i class="fa--brands fa-linkedin-in"></i>
                    </a>
                </div>
                <span>or use your email for password</span>
                <input type="email" placeholder="email">
                <input type="password" placeholder="password">
                <a href="#">Forget Your Password?</a>
                <button>sign in</button>
                
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle"> </div>
            <div class="toggle-panel toggle-left">
                <h1>welcome Back!</h1>
                <p>Enter your personal details to use all of site features</p>
                <buttom class="hidden" id="login"> sign  int</buttom>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Hello, Friend!</h1>
                <p>Register with your personal details to use all of site features</p>
                <buttom class="register" id="login"> sign  up</buttom>
            </div>
        </div>
    </div>
</body>
</html>
<?php
require_once 'controllers/UsuarioController.php';