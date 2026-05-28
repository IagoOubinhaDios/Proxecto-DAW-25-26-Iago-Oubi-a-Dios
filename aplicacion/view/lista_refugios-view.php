<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de refugios</title>

    <link rel="stylesheet" href="view/css/lista_refugios.css">
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>

</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de refugios</h1>

    <div class="listado-de-refugios">

        <!-- FILTROS -->

        <form method="GET">

            <input type="hidden" name="controller" value="RefugioController">
            <input type="hidden" name="action" value="index">

            <!-- Nombre -->
            <input type="text"
                name="nombre"
                placeholder="Nombre">

            <!-- Ciudad -->
            <input type="text"
                name="ciudad"
                placeholder="Ciudad">

            <!-- Provincia -->
            <input type="text"
                name="provincia"
                placeholder="Provincia">

            <!-- Comunidad -->
            <input type="text"
                name="comunidad"
                placeholder="Comunidad">

            <button type="submit">
                Filtrar
            </button>

        </form>

        <!-- GRID REFUGIOS -->

        <div class="refugios-grid">

            <?php if (empty($data)) : ?>

                <p class="sin-resultados">
                    No hay refugios con los filtros seleccionados
                </p>

            <?php else : ?>

                <?php foreach ($data as $row) : ?>

                    <div class="refugio-card"
                        onclick="window.location.href='index.php?controller=RefugioController&action=show&id=<?= $row->getIdRefugio() ?>'">

                        <!-- FOTO -->

                        <div class="foto-refugio">

                            <?php if ($row->getFotografia()) : ?>

                                <img class="imagen-refugio"
                                    src="uploads/<?= $row->getFotografia() ?>"
                                    alt="<?= $row->getNombre() ?>">

                            <?php else : ?>

                                <img class="imagen-refugio"
                                    src="default.png"
                                    alt="Sin imagen">

                            <?php endif; ?>

                        </div>

                        <!-- INFORMACIÓN -->

                        <div class="nombre">
                            <?= $row->getNombre() ?>
                        </div>

                        <div class="direccion">
                            <?= $row->getDireccion() ?>
                        </div>

                        <div class="ciudad-provincia">
                            <?= $row->getCiudad() ?> -
                            <?= $row->getProvincia() ?>
                        </div>

                        <div class="comunidad">
                            <?= $row->getComunidad() ?>
                        </div>

                        <div class="telefono">
                            <?= $row->getTelefono() ?>
                        </div>

                        <div class="email">
                            <?= $row->getEmail() ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- ENLACES -->

        <div class="enlaces">

            <?php if ($_SESSION['usuario']['tipo'] === 1): ?>
            <p>
                <a href="index.php?controller=RefugioController&action=addRefugio">

                    Añadir nuevo refugio

                </a>
            </p>
            <?php endif; ?>

            <p>

                <a href="index.php?controller=AnimalController&action=index<?php if ($_SESSION['usuario']['id_refugio'] !== null): ?>&id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?><?php endif; ?>">

                    Ver animales

                </a>

            </p>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>