<?php
use model\UsuarioModel;
$comentarios = $data['comentarios'] ?? [];
$animal = $data['animal'] ?? null;

$id_usuario =
    $_SESSION['usuario']['id'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de comentarios</title>

    <link rel="stylesheet" href="/view/css/lista_comentarios.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>
        COMENTARIOS
    </h1>

    <div class="listado-de-comentarios">

        <?php include "view/componentes/informacion.php"; ?>

        <div class="foto-animal">

            <img class="imagen-animal" src="/uploads/<?= $animal->getFotografia() ?>"
                onerror="this.src='/view/img/LogoPawtnersFurever2.png'">

        </div>

        <div class="nombre-animal">

            <?= $animal->getNombre() ?>

        </div>

        <div class="comentarios-flex">

            <?php if (empty($comentarios)): ?>

                <p class="sin-resultados">

                    No hay comentarios registrados

                </p>

            <?php else: ?>

                <!-- lista_comentarios.php -->

                <?php foreach ($comentarios as $row): ?>

                    <div class="comentario-card"
                        onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>/comentarios/<?= $row->getIdComentario() ?>'">

                        <div class="puntuacion">
                            Puntuación:
                            <?= $row->getPuntuacion() != null ? $row->getPuntuacion() : 'Sin puntuación' ?>
                        </div>

                        <div class="usuario">
                            Usuario:
                            <?php
                            $usuario = UsuarioModel::getById((int) $row->getIdUsuario());
                            echo $usuario->getNombreUsuario();
                            ?>
                        </div>

                        <div class="contenido">
                            <?= $row->getContenido() ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="acciones">

            <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

                <a href="/animales/<?= $animal->getIdAnimal() ?>/comentarios/add" class="boton">
                    Añadir comentario
                </a>

            <?php endif; ?>

        </div>

        <p>

            <a href="/animales/<?= $animal->getIdAnimal() ?>">
                Volver
            </a>

        </p>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>