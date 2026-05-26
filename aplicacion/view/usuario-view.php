<?php
$usuario = $data['usuario'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>

    <link rel="stylesheet" href="view/css/usuario.css?v=<?= time() ?>">
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <div class="usuario-container">

        <!-- HEADER -->
        <header class="cabecera">

            <img class="logo" src="view/img/LogoPawtnersFurever.png" alt="Logo PawtnersFurever">

            <div class="titulo-app">
                PawtnersFurever
            </div>

            <!-- MENÚ USUARIO -->
            <div class="menu-usuario">

                <button type="button" class="boton-usuario" id="botonUsuario">

                    <img class="icono-usuario"
                        src="<?= $usuario->getFotografia() != null && $usuario->getFotografia() != ''
                            ? $usuario->getFotografia()
                            : 'view/img/UsuarioGenerico.png' ?>"
                        alt="Usuario">

                </button>

                <div class="dropdown-usuario" id="dropdownUsuario">

                    <div class="usuario-info">

                        <strong>
                            <?= $usuario->getNombreUsuario() ?>
                        </strong>

                        <span>
                            <?= $usuario->getEmail() ?>
                        </span>

                    </div>

                    <a href="index.php?controller=UsuarioController&action=logout"
                        class="cerrar-sesion">

                        Cerrar sesión

                    </a>

                </div>

            </div>

        </header>

        <!-- FOTO -->
        <img class="foto-usuario"
            src="<?= $usuario->getFotografia() != null && $usuario->getFotografia() != ''
                ? $usuario->getFotografia()
                : 'view/img/UsuarioGenerico.png' ?>"
            alt="Foto usuario">

        <!-- FORMULARIO -->
        <form class="formulario-usuario"
            method="POST"
            action="index.php?controller=UsuarioController&action=update">

            <input type="hidden"
                name="id_usuario"
                value="<?= $usuario->getIdUsuario() ?>">

            <!-- NOMBRE USUARIO -->
            <div class="grupo">

                <label class="label">
                    Nombre de usuario
                </label>

                <input type="text"
                    name="nombre_usuario"
                    value="<?= $usuario->getNombreUsuario() ?>"
                    class="input">

            </div>

            <!-- NOMBRE -->
            <div class="grupo-doble">

                <div class="grupo">

                    <label class="label">
                        Nombre
                    </label>

                    <input type="text"
                        name="nombre"
                        value="<?= $usuario->getNombre() ?>"
                        class="input">

                </div>

                <div class="grupo">

                    <label class="label">
                        Apellidos
                    </label>

                    <input type="text"
                        name="apellidos"
                        value="<?= $usuario->getApellidos() ?>"
                        class="input">

                </div>

            </div>

            <!-- EMAIL -->
            <div class="grupo">

                <label class="label">
                    Email
                </label>

                <input type="email"
                    name="email"
                    value="<?= $usuario->getEmail() ?>"
                    class="input">

            </div>

            <!-- TELÉFONO -->
            <div class="grupo">

                <label class="label">
                    Teléfono
                </label>

                <input type="text"
                    name="telefono"
                    value="<?= $usuario->getTelefono() ?>"
                    class="input">

            </div>

            <!-- LOCALIZACIÓN -->
            <div class="grupo">

                <label class="label">
                    Localización
                </label>

                <input type="text"
                    name="localizacion"
                    value="<?= $usuario->getLocalizacion() ?>"
                    class="input">

            </div>

            <!-- ESTADO -->
            <div class="grupo">

                <label class="label">
                    Estado
                </label>

                <input type="text"
                    name="estado"
                    value="<?= $usuario->getEstado() ?>"
                    class="input">

            </div>

            <!-- FOTOGRAFÍA -->
            <div class="grupo">

                <label class="label">
                    Fotografía
                </label>

                <input type="text"
                    name="fotografia"
                    value="<?= $usuario->getFotografia() ?>"
                    class="input">

            </div>

            <!-- FECHA -->
            <div class="grupo">

                <label class="label">
                    Fecha de registro
                </label>

                <input type="text"
                    value="<?= $usuario->getFechaRegistro() ?>"
                    class="input"
                    disabled>

            </div>

            <!-- BOTÓN -->
            <button type="submit" class="boton">

                Guardar cambios

            </button>

        </form>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>