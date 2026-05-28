<?php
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
    <link rel="stylesheet" href="view/css/login.css?v="<?= time() ?>>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <header class="cabecera"></header>
    <div class="login">

        <!-- CABECERA -->

        <div class="cabecera">
            <img class="vector" src="vector0.svg" />

            <div class="nombre_aplicacion">
                Pawtners <br>
                Furever
            </div>
        </div>


        <!-- LOGIN BOX -->

        <div class="login-box">

            <h2>Iniciar sesión</h2>

            <form method="POST"
                action="index.php?controller=AuthController&action=login">

                <!-- NOMRE DE USUARIO -->

                <label>Usuario</label>

                <input
                    type="text"
                    name="nombre_usuario"
                    required>


                <!-- PASSWORD -->

                <label>Contraseña</label>

                <input
                    type="password"
                    name="contrasena"
                    required>


                <!-- BOTON -->

                <button type="submit">
                    Login
                </button>

                <a class="btn-register" href="index.php?controller=UsuarioController&action=addUsuario">Registrarse</a>

            </form>


            <!-- ERROR -->

            <?php if (isset($_GET['error'])): ?>

                <p class="error">
                    Usuario o contraseña incorrectos
                </p>

            <?php endif; ?>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>