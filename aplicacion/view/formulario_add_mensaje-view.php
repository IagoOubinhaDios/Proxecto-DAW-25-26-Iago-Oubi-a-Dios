<?php

$usuarioRecibe = $data['usuario_recibe'] ?? null;
$errores = $data['errores'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Nuevo mensaje
    </title>

    <link rel="stylesheet" href="/view/css/add_mensaje.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-mensaje">

        <h1 class="titulo-mensaje">

            Mandar mensaje

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if ($usuarioRecibe): ?>

            <div class="tarjeta-refugio-mensaje">

                <div class="imagen-refugio-mensaje">

                    <img class="imagen-refugio" src="<?= $usuarioRecibe->getFotografia() ? '/uploads/' . $usuarioRecibe->getFotografia() : '/view/img/Refugio.png' ?>"
                        onerror="this.src='/view/img/Refugio.png'">

                </div>

                <div class="nombre-refugio-mensaje">

                    <?= htmlspecialchars(
                        $usuarioRecibe->getNombreUsuario()
                    ) ?>

                </div>

            </div>

        <?php endif; ?>

        <form class="formulario-mensaje" method="POST"
            action="/usuarios/<?= $usuarioRecibe->getIdUsuario() ?>/mensajes/add">

            <div class="grupo-formulario-mensaje">

                <label class="label-mensaje" for="contenido">

                    Mensaje

                </label>

                <textarea id="contenido" name="contenido" class="textarea-mensaje"
                    placeholder="Escribe aquí tu mensaje..." required></textarea>

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= htmlspecialchars($error) ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="contenedor-boton-mensaje">

                <button type="submit" class="boton-mensaje">

                    Enviar mensaje

                </button>

            </div>

        </form>

        <div class="contenedor-volver">

            <a class="boton-volver" href="/mensajes/<?= $_SESSION['usuario']['id'] ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>