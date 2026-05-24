<?php
$animal = $data['animal'];
$id_usuario = $_SESSION['usuario']['id'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo comentario</title>
    <link rel="stylesheet" href="view/css/add_comentario.css">
</head>

<body>

    <div class="contenedor-comentario">

        <!-- Cabecera -->
        <div class="cabecera2"></div>

        <div class="pawtners-furever">
            PawtnersFurever
        </div>

        <img class="fluent-animal-cat-28-regular" src="fluent-animal-cat-28-regular0.svg" />

        <img class="iconosmenu" src="iconosmenu0.svg" />

        <img class="maki-arrow" src="maki-arrow0.svg" />

        <!-- Título -->
        <h1 class="titulo-comentario">
            Añadir comentario
        </h1>

        <!-- Tarjeta animal -->
        <div class="tarjeta-animal-comentario">

            <div class="imagen-animal-comentario-contenedor">

                <img class="imagen-animal-comentario" src="<?= $animal->getFotografia() ?>" />

            </div>

            <div class="nombre-animal-comentario">
                <?= $animal->getNombre() ?>
            </div>

        </div>

        <!-- Formulario -->
        <form class="formulario-comentario" method="POST"
            action="index.php?controller=ComentarioController&action=addComentario&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

            <!-- Comentario -->
            <div class="grupo-formulario-comentario">

                <label class="label-comentario" for="contenido">
                    Comentario
                </label>

                <textarea id="contenido" name="contenido" class="textarea-comentario"
                    placeholder="Escribe aquí tu comentario..."></textarea>

            </div>

            <!-- Puntuación -->
            <div class="grupo-formulario-comentario">

                <label class="label-comentario" for="puntuacion">
                    Puntuación (0-5)
                </label>

                <input type="number" id="puntuacion" name="puntuacion" min="0" max="5"
                    class="input-comentario" placeholder="Introduce una puntuación">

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
            <div class="contenedor-boton-comentario">

                <button type="submit" class="boton-comentario">

                    Enviar comentario

                </button>

            </div>

        </form>

        <!-- Volver -->
        <div class="contenedor-volver">

            <a class="boton-volver"
                href="index.php?controller=AnimalController&action=show&id=<?= $animal->getIdAnimal() ?>">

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