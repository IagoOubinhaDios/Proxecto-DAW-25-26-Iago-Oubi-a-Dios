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
    <link rel="stylesheet" href="view/css/login.css">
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

            </form>


            <!-- ERROR -->

            <?php if (isset($_GET['error'])): ?>

                <p class="error">
                    Usuario o contraseña incorrectos
                </p>

            <?php endif; ?>

        </div>


        <!-- FOOTER -->

        <div class="footer">

            <img class="pie2" src="pie1.svg" />

            <img class="logos-twitter" src="logos-twitter0.svg" />

            <div class="mingcute-facebook-line">
                <img class="group" src="group0.svg" />
            </div>

            <img class="ic-outline-email" src="ic-outline-email0.svg" />

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>