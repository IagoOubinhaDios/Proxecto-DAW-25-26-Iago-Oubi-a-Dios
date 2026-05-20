<?php
// session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: /auth/login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
        }

        .login-box{
            width:350px;
            margin:100px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        input{
            width:100%;
            padding:10px;
            margin-top:10px;
        }

        button{
            width:100%;
            padding:10px;
            margin-top:20px;
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }

        .error{
            color:red;
            margin-top:10px;
        }
    </style> -->
</head>
<body>

<div class="login-box">

    <h2>Iniciar sesión</h2>

    <form method="POST" action="index.php?controller=AuthController&action=login">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="contrasena" placeholder="Contraseña" required>

        <button type="submit">
            Entrar
        </button>

    </form>

    <?php if(isset($_GET['error'])): ?>
        <div class="error">
            Usuario o contraseña incorrectos
        </div>
    <?php endif; ?>

</div>

</body>
</html>