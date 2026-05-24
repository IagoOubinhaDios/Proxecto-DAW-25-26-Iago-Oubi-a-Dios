<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de animales</title>
    <link rel="stylesheet" href="view/css/lista_animales.css">
</head>

<body>

    <h1>Listado de animales (modificar para que el filtro de refugio sea un select)</h1>

    <div class="listado-de-animales">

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
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="Disponible">Disponible</option>
                <option value="No disponible">No disponible</option>
                <option value="Adoptado">Adoptado</option>
            </select>

            <!-- ID refugio -->
            <input type="number" name="id_refugio" placeholder="ID refugio" min="1">

            <button type="submit">Filtrar</button>

        </form>

        <div class="animales-grid">

            <?php foreach ($data as $row): ?>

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
            <p>
                <a href="index.php?controller=AnimalController&action=addAnimal">
                    Añadir nuevo animal
                </a>
            </p>

            <p>
                <a href="index.php?controller=RefugioController&action=index">
                    Ver refugios
                </a>
            </p>
        </div>

    </div>

</body>

</html>