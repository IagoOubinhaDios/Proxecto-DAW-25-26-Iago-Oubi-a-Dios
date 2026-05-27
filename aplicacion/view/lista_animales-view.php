<?php
$animales = $data['animales'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de animales</title>
    <link rel="stylesheet" href="view/css/lista_animales.css">
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de animales</h1>

    <main class="listado-de-animales">

        <form method="GET">

            <input type="hidden" name="controller" value="AnimalController">
            <input type="hidden" name="action" value="index">

            <!-- Nombre -->
            <input type="text" name="nombre" placeholder="Nombre">

            <!-- Raza -->
            <input type="text" name="raza" placeholder="Raza">

            <!-- Especie -->
            <input type="text" name="especie" placeholder="Especie">

            <!-- Sexo -->
            <select name="sexo">
                <option value="">Todos los sexos</option>
                <option value="macho">Macho</option>
                <option value="hembra">Hembra</option>
            </select>

            <!-- Edad mínima -->
            <input type="number" name="edad_min" placeholder="Edad mínima" min="0">

            <!-- Edad máxima -->
            <input type="number" name="edad_max" placeholder="Edad máxima" min="0">

            <!-- Tamaño mínimo -->
            <input type="number" step="0.01" name="tamano_min" placeholder="Tamaño mínimo" min="0">

            <!-- Tamaño máximo -->
            <input type="number" step="0.01" name="tamano_max" placeholder="Tamaño máximo" min="0">

            <!-- Peso mínimo -->
            <input type="number" step="0.01" name="peso_min" placeholder="Peso mínimo" min="0">

            <!-- Peso máximo -->
            <input type="number" step="0.01" name="peso_max" placeholder="Peso máximo" min="0">

            <!-- Estado -->
            <select name="id_estado">
                <option value="">Todos los estados</option>

                <?php foreach ($data['estados'] as $estado): ?>

                    <option value="<?= $estado->getIdEstado() ?>">
                        <?= $estado->getNombre() ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <!-- Refugio -->
            <select name="id_refugio">
                <option value="">Todos los refugios</option>

                <?php foreach ($data['refugios'] as $refugio): ?>

                    <option value="<?= $refugio->getIdRefugio() ?>">
                        <?= $refugio->getNombre() ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Filtrar</button>

        </form>

        <div class="animales-grid">

            <?php foreach ($animales as $row): ?>

                <div class="animales"
                    onclick="window.location.href='index.php?controller=AnimalController&action=show&id=<?= $row->getIdAnimal() ?>'">

                    <div class="fotos">

                        <?php if ($row->getFotografia()): ?>

                            <img class="unsplash-2-l-0-cw-tpc-ch-i" src="<?= $row->getFotografia() ?>"
                                alt="<?= $row->getNombre() ?>">

                        <?php else: ?>

                            <img class="unsplash-2-l-0-cw-tpc-ch-i" src="default.png" alt="Sin imagen">

                        <?php endif; ?>

                    </div>

                    <div class="nombre">
                        <?= $row->getNombre() ?>
                    </div>

                    <div class="raza-subraza">
                        <?= $row->getEspecie() ?> - <?= $row->getRaza() ?>
                    </div>

                    <div class="edad">
                        Edad: <?= $row->getEdad() ?> años
                    </div>

                    <div class="sexo">
                        Sexo: <?= $row->getSexo() ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="enlaces">

        <?php if ($_SESSION['usuario']['tipo'] === 1): ?>
            <p>
                <a href="index.php?controller=AnimalController&action=addAnimal">
                    Añadir nuevo animal
                </a>
            </p>
        <?php elseif ($_SESSION['usuario']['tipo'] === 3): ?>
            <p>
                <a href="index.php?controller=AnimalController&action=addAnimal&id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?>">
                    Añadir nuevo animal
                </a>
            </p>
        <?php endif; ?>
            <p>
                <a href="index.php?controller=RefugioController&action=index">
                    Ver refugios
                </a>
            </p>
        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>