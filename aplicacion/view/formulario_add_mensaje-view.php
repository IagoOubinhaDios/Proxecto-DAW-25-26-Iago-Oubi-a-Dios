<?php
$refugio = $data['refugio'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje</title>
    <link rel="stylesheet" href="view/css/add_mensaje.css">
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-mensaje">

        <!-- Título -->
        <h1 class="titulo-mensaje">
            Mandar mensaje
        </h1>

        <!-- Tarjeta refugio -->
        <div class="tarjeta-refugio-mensaje">

            <div class="nombre-refugio-mensaje">
                <?php $refugio->getNombre() ?>
            </div>

        </div>

        <!-- Formulario -->
        <form class="formulario-mensaje" method="POST"
            action="index.php?controller=MensajeController&action=addMensaje&id_refugio=<?= $refugio->getIdRefugio() ?>&id_usuario=<?= $_SESSION['usuario']['id'] ?>">

            <!-- Contenido -->
            <div class="grupo-formulario-mensaje">

                <label class="label-mensaje" for="contenido">
                    Mensaje
                </label>

                <textarea id="contenido" name="contenido" class="textarea-mensaje"
                    placeholder="Escribe aquí tu mensaje..."></textarea>

            </div>

            <!-- Errores -->
            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">
                            <?= $error ?>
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
    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>