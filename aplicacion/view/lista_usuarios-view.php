<?php
if ($_SESSION['usuario']['tipo'] !== 1){
    header('Location: /animales');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>

        Lista de usuarios

    </title>

    <link
        rel="stylesheet"
        href="/view/css/lista_usuarios.css?v=<?= time() ?>"
    >

    <link
        rel="stylesheet"
        href="/view/css/layout.css?v=<?= time() ?>"
    >

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-usuarios">

        <h1>

            Usuarios

        </h1>

        <!-- FILTROS -->

        <form
            method="GET"
            action="/usuarios"
            class="formulario-filtros"
        >

            <input
                type="text"
                name="nombre"
                placeholder="Nombre"
                value="<?= htmlspecialchars(
                    $_GET['nombre'] ?? ''
                ) ?>"
            >

            <input
                type="text"
                name="apellidos"
                placeholder="Apellidos"
                value="<?= htmlspecialchars(
                    $_GET['apellidos'] ?? ''
                ) ?>"
            >

            <input
                type="text"
                name="email"
                placeholder="Email"
                value="<?= htmlspecialchars(
                    $_GET['email'] ?? ''
                ) ?>"
            >

            <input
                type="text"
                name="telefono"
                placeholder="Teléfono"
                value="<?= htmlspecialchars(
                    $_GET['telefono'] ?? ''
                ) ?>"
            >

            <input
                type="text"
                name="localizacion"
                placeholder="Localización"
                value="<?= htmlspecialchars(
                    $_GET['localizacion'] ?? ''
                ) ?>"
            >

            <!-- TIPO -->

            <select name="id_tipo">

                <option value="">

                    Todos los tipos

                </option>

                <option
                    value="1"
                    <?= (
                        ($_GET['id_tipo'] ?? '')
                        == '1'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Administrador

                </option>

                <option
                    value="2"
                    <?= (
                        ($_GET['id_tipo'] ?? '')
                        == '2'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Usuario

                </option>

                <option
                    value="3"
                    <?= (
                        ($_GET['id_tipo'] ?? '')
                        == '3'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Refugio

                </option>

            </select>

            <!-- ESTADO -->

            <select name="estado">

                <option value="">

                    Todos los estados

                </option>

                <option
                    value="activo"
                    <?= (
                        ($_GET['estado'] ?? '')
                        == 'activo'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Activo

                </option>

                <option
                    value="inactivo"
                    <?= (
                        ($_GET['estado'] ?? '')
                        == 'inactivo'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Inactivo

                </option>

                <option
                    value="bloqueado"
                    <?= (
                        ($_GET['estado'] ?? '')
                        == 'bloqueado'
                    )
                        ? 'selected'
                        : ''
                    ?>
                >

                    Bloqueado

                </option>

            </select>

            <button type="submit">

                Filtrar

            </button>

        </form>

        <!-- GRID -->

        <section class="usuarios-grid">

            <?php if (empty($data)): ?>

                <div class="sin-resultados">

                    No hay usuarios

                </div>

            <?php else: ?>

                <?php foreach ($data as $usuario): ?>

                    <article class="usuario-card">

                        <!-- FOTO -->

                        <img
                            class="usuario-imagen"
                            src="<?= !empty(
                                    $usuario->getFotografia()
                                )
                                    ? '/uploads/' .
                                      htmlspecialchars(
                                          $usuario->getFotografia()
                                      )
                                    : '/view/img/UsuarioGenerico.png'
                                ?>"
                            alt="Usuario"
                        >

                        <!-- NOMBRE -->

                        <h2>

                            <?= htmlspecialchars(
                                $usuario->getNombreUsuario()
                            ) ?>

                        </h2>

                        <!-- INFO -->

                        <div class="usuario-info">

                            <strong>

                                Nombre:

                            </strong>

                            <?= htmlspecialchars(
                                $usuario->getNombre()
                                ?? 'Sin nombre'
                            ) ?>

                        </div>

                        <div class="usuario-info">

                            <strong>

                                Apellidos:

                            </strong>

                            <?= htmlspecialchars(
                                $usuario->getApellidos()
                                ?? 'Sin apellidos'
                            ) ?>

                        </div>

                        <div class="usuario-info">

                            <strong>

                                Email:

                            </strong>

                            <?= htmlspecialchars(
                                $usuario->getEmail()
                            ) ?>

                        </div>

                        <div class="usuario-info">

                            <strong>

                                Localización:

                            </strong>

                            <?= htmlspecialchars(
                                $usuario->getLocalizacion()
                                ?? 'No especificada'
                            ) ?>

                        </div>

                        <div class="usuario-info">

                            <strong>

                                Estado:

                            </strong>

                            <?= htmlspecialchars(
                                $usuario->getEstado()
                            ) ?>

                        </div>

                        <!-- ACCIONES -->

                        <div class="acciones-usuario">

                            <!-- VER -->

                            <a
                                class="boton-ver"
                                href="/usuarios/<?= $usuario->getIdUsuario() ?>"
                            >

                                Ver perfil

                            </a>

                            <!-- MENSAJE -->

                            <?php if (
                                isset($_SESSION['usuario']) &&
                                $_SESSION['usuario']['id']
                                != $usuario->getIdUsuario()
                            ): ?>

                                <a
                                    class="boton-mensaje"
                                    href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add"
                                >

                                    Mensaje

                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

        <!-- VOLVER -->

        <div class="enlaces">

            <a href="javascript:history.back()">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>
