<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}

$animal = $data['animal'];
$id_usuario = $_SESSION['usuario']['id'];
$errores = $data['errores'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo comentario</title>

    <link rel="stylesheet" href="/view/css/add_comentario.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <div class="contenedor-comentario">

        <h1 class="titulo-comentario">
            Añadir comentario
        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <div class="tarjeta-animal-comentario">

            <div class="imagen-animal-comentario-contenedor">

                <img class="imagen-animal-comentario" src="/uploads/<?= $animal->getFotografia() ?>"
                    onerror="this.src='/view/img/LogoPawtnersFurever2.png'">

            </div>

            <div class="nombre-animal-comentario">

                <?= $animal->getNombre() ?>

            </div>

        </div>

        <form class="formulario-comentario" method="POST" action="/animales/<?= $animal->getIdAnimal() ?>/comentarios">

            <div class="grupo-formulario-comentario">

                <label class="label-comentario" for="contenido">
                    Comentario
                </label>

                <textarea id="contenido" name="contenido" class="textarea-comentario"
                    placeholder="Escribe aquí tu comentario..."></textarea>

            </div>

            <div class="grupo-formulario-comentario">

                <label class="label-comentario" for="puntuacion">
                    Puntuación (1-5)
                </label>

                <input type="number" id="puntuacion" name="puntuacion" min="0" max="5" class="input-comentario">

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">

                            <?= $error ?>

                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="contenedor-boton-comentario">

                <button type="submit" class="boton-comentario">
                    Enviar comentario
                </button>

            </div>

        </form>

        <div class="contenedor-volver">

            <a class="boton-volver" href="/animales/<?= $animal->getIdAnimal() ?>/comentarios">
                Volver
            </a>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>