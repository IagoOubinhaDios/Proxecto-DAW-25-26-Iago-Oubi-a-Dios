<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de animales</title>
</head>

<body>

    <h1>Listado de animales (modificar para que el filtro de refugio sea un select)</h1>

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

    <br>

    <table border="1">

        <tr>
            <th>Nombre</th>
            <th>Refugio</th>
            <th>Especie</th>
            <th>Raza</th>
            <th>Sexo</th>
            <th>Edad</th>
            <th>Tamaño</th>
            <th>Peso</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Fecha publicación</th>
            <th>Fotografía</th>
        </tr>

        <?php if (empty($data)): ?>

            <tr>

                <td colspan="12" style="text-align:center;">

                    No hay animales con los filtros seleccionados

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($data as $row): ?>

                <tr onclick="window.location.href='index.php?controller=AnimalController&action=show&id=<?= $row->getIdAnimal() ?>'"
                    style="cursor:pointer;">

                    <td><?= $row->getNombre() ?></td>

                    <td><?= $row->getIdRefugio() ?></td>

                    <td><?= $row->getEspecie() ?></td>

                    <td><?= $row->getRaza() ?></td>

                    <td><?= $row->getSexo() ?></td>

                    <td><?= $row->getEdad() ?></td>

                    <td><?= $row->getTamano() ?></td>

                    <td><?= $row->getPeso() ?></td>

                    <td><?= $row->getDescripcion() ?></td>

                    <td><?= $row->getIdEstado() ?></td>

                    <td><?= $row->getFechaPublicacion() ?></td>

                    <td>

                        <?php if ($row->getFotografia()): ?>

                            <img src="<?= $row->getFotografia() ?>" width="100">

                        <?php else: ?>

                            Sin imagen

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <p><a href="index.php?controller=AnimalController&action=addAnimal">Añadir nuevo animal</a></p>
    <p><a href="index.php?controller=RefugioController&action=index">Ver refugios</a></p>

</body>

</html>