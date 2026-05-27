<?php
$comentarios = $data['comentarios'] ?? [];
$animal = $data['animal'] ?? null;

$id_usuario = $_SESSION['usuario']['id'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de comentarios</title>

    <link rel="stylesheet" href="view/css/lista_comentarios.css">
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>

</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de comentarios</h1>

    <div class="listado-de-comentarios">

        <!-- IMAGEN ANIMAL -->

        <div class="foto-animal">

            <img class="imagen-animal" src="<?= $animal->getFotografia() ?>" alt="Animal">

        </div>

        <!-- NOMBRE -->

        <div class="nombre-animal">
            <?= $animal->getNombre() ?>
        </div>

        <!-- GRID COMENTARIOS -->

        <div class="comentarios-grid">

            <?php if (empty($comentarios)): ?>

                <p class="sin-resultados">
                    No hay comentarios registrados
                </p>

            <?php else: ?>

                <?php foreach ($comentarios as $row): ?>

                    <div class="comentario-card">

                        <div class="puntuacion">
                            Puntuación:
                            <?= $row->getPuntuacion() ?>/5
                        </div>

                        <div class="usuario">
                            Usuario:
                            <?= $row->getIdUsuario() ?>
                        </div>

                        <div class="fecha">
                            <?= $row->getFecha() ?>
                        </div>

                        <div class="contenido">
                            <?= $row->getContenido() ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- BOTONES -->

        <p></p>

        <div class="acciones">

            <?php if ($_SESSION['usuario']['tipo'] !== 3 && $animal->getIdEstado() !== 3): ?>
                <a class="boton-secundario"
                    href="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

                    Adoptar

                </a>
            <?php endif; ?>

            <a href="index.php?controller=ComentarioController&action=addComentario&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>"
                class="boton">
                Añadir comentario
            </a>

        </div>

        <p>
            <a href="index.php?controller=AnimalController&action=show&id=<?= $animal->getIdAnimal() ?>">
                Volver
            </a>
        </p>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>