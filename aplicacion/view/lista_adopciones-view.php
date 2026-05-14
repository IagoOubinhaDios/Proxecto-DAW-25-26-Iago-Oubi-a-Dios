<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de adopciones</title>
</head>

<body>

    <h1>Listado de adopciones</h1>

    <table border="1">

        <tr>
            <th>ID Adopción</th>
            <th>Fecha adopción</th>
            <th>Observaciones</th>
            <th>ID Usuario</th>
            <th>ID Animal</th>
            <th>ID Refugio</th>
            <th>ID Solicitud</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="7" style="text-align:center;">
                    No hay adopciones registradas
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdAdopcion() ?></td>

                    <td><?= $row->getFechaAdopcion() ?></td>

                    <td><?= $row->getObservaciones() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                    <td><?= $row->getIdAnimal() ?></td>

                    <td><?= $row->getIdRefugio() ?></td>

                    <td><?= $row->getIdSolicitud() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

</body>

</html>