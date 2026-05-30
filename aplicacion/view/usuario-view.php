<?php

$usuario = $data['usuario'] ?? null;
if ($_SESSION['usuario']['id'] !== $usuario->getIdUsuario() && $_SESSION['usuario']['tipo'] !== 1) {
    header('/animales');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de usuario</title>
    <link rel="stylesheet" href="/view/css/usuario.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-usuario">

        <?php if (!$usuario): ?>

            <div class="sin-resultados">

                Usuario no encontrado

            </div>

        <?php else: ?>

            <div class="usuario-card">

                <!-- FOTO -->

                <div class="usuario-imagen">

                    <img src="<?= !empty($usuario->getFotografia())
                        ? '/uploads/' . htmlspecialchars(
                            $usuario->getFotografia()
                        )
                        : '/view/img/UsuarioGenerico.png'
                        ?>" alt="Foto usuario">

                </div>

                <?php include "view/componentes/informacion.php"; ?>

                <!-- INFO -->

                <div class="usuario-info">

                    <h1>

                        <?= htmlspecialchars(
                            $usuario->getNombreUsuario()
                        ) ?>

                    </h1>

                    <div class="usuario-datos">

                        <div class="dato">

                            <strong>

                                Nombre

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getNombre() ?? ''
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Apellidos

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getApellidos() ?? ''
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Email

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getEmail()
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Teléfono

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getTelefono() ?? ''
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Localización

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getLocalizacion() ?? ''
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Estado

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getEstado()
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Fecha de registro

                            </strong>

                            <p>

                                <?= htmlspecialchars(
                                    $usuario->getFechaRegistro()
                                ) ?>

                            </p>

                        </div>

                        <div class="dato">

                            <strong>

                                Premium

                            </strong>

                            <p>

                                <?= $usuario->getPremium()
                                    ? 'Sí'
                                    : 'No'
                                    ?>

                            </p>

                        </div>

                        <?php if (
                            $usuario->getIdTipo() == 3 &&
                            $usuario->getIdRefugio()
                        ): ?>

                            <div class="dato">

                                <strong>

                                    Refugio asociado

                                </strong>

                                <p>

                                    Refugio #<?= htmlspecialchars(
                                        $usuario->getIdRefugio()
                                    ) ?>

                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- BOTONES -->

                    <div class="acciones-usuario">

                        <?php if (
                            isset($_SESSION['usuario']) &&
                            $_SESSION['usuario']['id']
                            == $usuario->getIdUsuario()
                        ): ?>

                            <a href="/usuarios/editar/<?= $usuario->getIdUsuario() ?>" class="boton-editar">

                                Editar perfil

                            </a>

                        <?php endif; ?>

                        <?php if (
                            isset($_SESSION['usuario']) &&
                            $_SESSION['usuario']['id']
                            != $usuario->getIdUsuario()
                        ): ?>

                            <a href="/usuarios/<?= $usuario->getIdUsuario() ?>/mensajes/add" class="boton-mensaje">

                                Enviar mensaje

                            </a>

                        <?php endif; ?>

                        <?php if (
                            isset($_SESSION['usuario']) &&
                            (
                                $_SESSION['usuario']['id']
                                == $usuario->getIdUsuario()
                                ||
                                $_SESSION['usuario']['id_tipo']
                                == 1
                            )
                        ): ?>

                            <form method="POST" action="/usuarios/<?= $usuario->getIdUsuario() ?>"
                                onsubmit="return confirm('¿Eliminar usuario?')">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="boton-eliminar">

                                    Eliminar cuenta

                                </button>

                            </form>

                        <?php endif; ?>

                        <a href="javascript:history.back()" class="boton-volver">

                            Volver

                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>