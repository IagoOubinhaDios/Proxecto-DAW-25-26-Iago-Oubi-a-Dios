<?php

$idUsuarioManda =
    $data['id_usuario_manda'] ?? 0;

$idUsuarioRecibe =
    $data['id_usuario_recibe'] ?? 0;

$idRefugio =
    $data['id_refugio'] ?? 0;

$usuarioRecibe =
    $data['usuario_recibe'] ?? null;

$errores =
    $data['errores'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
                   initial-scale=1.0">

    <title>Nuevo mensaje</title>

    <link rel="stylesheet" href="view/css/add_mensaje.css">

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-mensaje">

        <!-- Título -->
        <h1 class="titulo-mensaje">

            Mandar mensaje

        </h1>

        <!-- Usuario receptor -->
        <?php if ($usuarioRecibe): ?>

            <div class="tarjeta-refugio-mensaje">

                <div class="imagen-refugio-mensaje">

                    <img src="uploads/<?= htmlspecialchars(
                        $usuarioRecibe->getFotografia()
                    ) ?>" alt="Foto usuario" style="
                        width:120px;
                        height:120px;
                        object-fit:cover;
                        border-radius:50%;
                    ">

                </div>

                <div class="nombre-refugio-mensaje">

                    <?= htmlspecialchars(
                        $usuarioRecibe->getNombreUsuario()
                    ) ?>

                </div>

            </div>

        <?php endif; ?>

        <!-- Formulario -->
        <form class="formulario-mensaje" method="POST"
            action="index.php?controller=MensajeController&action=addMensaje">

            <!-- Hidden -->
            <input type="hidden" name="id_usuario_manda" value="<?= $idUsuarioManda ?>">

            <input type="hidden" name="id_refugio" value="<?= $idRefugio ?>">

            <!-- Contenido -->
            <div class="grupo-formulario-mensaje">

                <label class="label-mensaje" for="contenido">

                    Mensaje

                </label>

                <textarea id="contenido" name="contenido" class="textarea-mensaje"
                    placeholder="Escribe aquí tu mensaje..." required></textarea>

            </div>

            <!-- Errores -->
            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= htmlspecialchars($error) ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <!-- Botón -->
            <div class="contenedor-boton-mensaje">

                <button type="submit" class="boton-mensaje">

                    Enviar mensaje

                </button>

            </div>

        </form>

        <!-- Volver -->
        <div class="contenedor-volver">

            <a class="boton-volver" href="index.php?controller=RefugioController&action=show&id=<?= $refugio->getIdRefugio() ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>