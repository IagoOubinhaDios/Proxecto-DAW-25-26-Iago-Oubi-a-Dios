<?php

$usuario = $data['usuario'];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        Usuario

    </title>

    <link rel="stylesheet"
          href="view/css/usuario.css?v=<?= time() ?>">

    <link rel="stylesheet"
          href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

<?php include "view/componentes/header.php"; ?>

<main class="usuario-container">

    <!-- FOTO -->

    <img
        class="foto-usuario"
        src="<?= !empty($usuario->getFotografia())
            ? 'uploads/' . htmlspecialchars($usuario->getFotografia())
            : 'view/img/UsuarioGenerico.png'
        ?>"
        alt="Foto usuario"
    >

    <!-- FORMULARIO -->

    <form
        class="formulario-usuario"
        method="POST"
        action="index.php?controller=UsuarioController&action=update"
        enctype="multipart/form-data"
    >

        <!-- ID -->

        <input
            type="hidden"
            name="id_usuario"
            value="<?= $usuario->getIdUsuario() ?>"
        >

        <!-- NOMBRE USUARIO -->

        <div class="grupo">

            <label class="label">

                Nombre de usuario

            </label>

            <input
                type="text"
                name="nombre_usuario"
                value="<?= htmlspecialchars(
                    $usuario->getNombreUsuario()
                ) ?>"
                class="input"
            >

        </div>

        <!-- NOMBRE Y APELLIDOS -->

        <div class="grupo-doble">

            <div class="grupo">

                <label class="label">

                    Nombre

                </label>

                <input
                    type="text"
                    name="nombre"
                    value="<?= htmlspecialchars(
                        $usuario->getNombre() ?? ''
                    ) ?>"
                    class="input"
                >

            </div>

            <div class="grupo">

                <label class="label">

                    Apellidos

                </label>

                <input
                    type="text"
                    name="apellidos"
                    value="<?= htmlspecialchars(
                        $usuario->getApellidos() ?? ''
                    ) ?>"
                    class="input"
                >

            </div>

        </div>

        <!-- EMAIL -->

        <div class="grupo">

            <label class="label">

                Email

            </label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars(
                    $usuario->getEmail()
                ) ?>"
                class="input"
            >

        </div>

        <!-- TELÉFONO -->

        <div class="grupo">

            <label class="label">

                Teléfono

            </label>

            <input
                type="text"
                name="telefono"
                value="<?= htmlspecialchars(
                    $usuario->getTelefono() ?? ''
                ) ?>"
                class="input"
            >

        </div>

        <!-- LOCALIZACION -->

        <div class="grupo">

            <label class="label">

                Localización

            </label>

            <input
                type="text"
                name="localizacion"
                value="<?= htmlspecialchars(
                    $usuario->getLocalizacion() ?? ''
                ) ?>"
                class="input"
            >

        </div>

        <!-- ESTADO -->

        <div class="grupo">

            <label class="label">

                Estado

            </label>

            <input
                type="text"
                name="estado"
                value="<?= htmlspecialchars(
                    $usuario->getEstado() ?? ''
                ) ?>"
                class="input"
            >

        </div>

        <!-- FOTO -->

        <div class="grupo">

            <label class="label">

                Fotografía

            </label>

            <input
                type="file"
                name="fotografia"
                accept="image/*"
                class="input"
            >

        </div>

        <!-- FECHA -->

        <div class="grupo">

            <label class="label">

                Fecha de registro

            </label>

            <input
                type="text"
                value="<?= htmlspecialchars(
                    $usuario->getFechaRegistro()
                ) ?>"
                class="input"
                disabled
            >

        </div>

        <!-- HIDDEN -->

        <input
            type="hidden"
            name="id_tipo"
            value="<?= $usuario->getIdTipo() ?>"
        >

        <input
            type="hidden"
            name="premium"
            value="<?= $usuario->getPremium() ?>"
        >

        <input
            type="hidden"
            name="id_refugio"
            value="<?= $usuario->getIdRefugio() ?>"
        >

        <input
            type="hidden"
            name="contrasena"
            value="<?= $usuario->getContrasena() ?>"
        >

        <!-- BOTON -->

        <button
            type="submit"
            class="boton"
        >

            Guardar cambios

        </button>

    </form>

    <!-- VOLVER -->

    <a
        class="volver"
        href="javascript:history.back()"
    >

        Volver

    </a>

</main>

<?php include "view/componentes/footer.php"; ?>

</body>

</html>