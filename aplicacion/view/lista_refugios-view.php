<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de refugios</title>
</head>

<body>

    <h1>Listado de refugios</h1>

    <form method="GET">

        <input type="hidden" name="controller" value="RefugioController">
        <input type="hidden" name="action" value="index">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="ciudad" placeholder="Ciudad">
        <input type="text" name="provincia" placeholder="Provincia">
        <input type="text" name="comunidad" placeholder="Comunidad">
        <button type="submit">Filtrar</button>

    </form>

    <br>

    <table border="1">

        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Provincia</th>
            <th>Comunidad</th>
            <th>Fecha alta</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>

                <td colspan="11" style="text-align:center;">
                    No hay refugios con los filtros seleccionados
                </td>

            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr onclick="window.location.href='index.php?controller=RefugioController&action=show&id=<?= $row->getIdRefugio() ?>'"
                    style="cursor:pointer;">
                    <td><?= $row->getNombre() ?></td>
                    <td><?= $row->getDescripcion() ?></td>
                    <td><?= $row->getEmail() ?></td>
                    <td><?= $row->getTelefono() ?></td>
                    <td><?= $row->getDireccion() ?></td>
                    <td><?= $row->getCiudad() ?></td>
                    <td><?= $row->getProvincia() ?></td>
                    <td><?= $row->getComunidad() ?></td>
                    <td><?= $row->getFechaAlta() ?></td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <p><a href="index.php?controller=RefugioController&action=addRefugio">Añadir nuevo refugio</a></p>
    <p><a href="index.php?controller=AnimalController&action=index">Ver animales</a></p>

</body>

</html>