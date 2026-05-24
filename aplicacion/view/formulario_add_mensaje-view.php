<?php
$id_refugio = $data['id_refugio'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje</title>
    <link rel="stylesheet" href="view/css/add_mensaje.css">
</head>

<body>

    <div class="contenedor-mensaje">

        <!-- Cabecera -->
        <div class="cabecera2"></div>

        <div class="pawtners-furever">
            PawtnersFurever
        </div>

        <img class="fluent-animal-cat-28-regular" src="fluent-animal-cat-28-regular0.svg" />

        <img class="iconosmenu" src="iconosmenu0.svg" />

        <img class="maki-arrow" src="maki-arrow0.svg" />

        <!-- Título -->
        <h1 class="titulo-mensaje">
            Mandar mensaje
        </h1>

        <!-- Tarjeta refugio -->
        <div class="tarjeta-refugio-mensaje">

            <div class="nombre-refugio-mensaje">
                Asociación Protectora de Animales y Plantas de Vigo
            </div>

        </div>

        <!-- Formulario -->
        <form class="formulario-mensaje" method="POST"
            action="index.php?controller=MensajeController&action=addMensaje&id_refugio=<?= $id_refugio ?>&id_usuario=<?= $_SESSION['usuario']['id'] ?>">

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

            <a class="boton-volver" href="index.php?controller=RefugioController&action=show&id=<?= $id_refugio ?>">

                Volver

            </a>

        </div>

        <!-- Footer -->
        <img class="pie2" src="pie1.svg" />

        <img class="logos-twitter" src="logos-twitter0.svg" />

        <div class="mingcute-facebook-line">

            <img class="group" src="group0.svg" />

        </div>

        <img class="ic-outline-email" src="ic-outline-email0.svg" />

        <img class="unsplash-7-tu-5-jj-aw-py-u" src="unsplash-7-tu-5-jj-aw-py-u0.png" />

    </div>

</body>

</html>