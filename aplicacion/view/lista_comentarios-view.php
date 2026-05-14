<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de comentarios</title>
</head>

<body>

    <h1>Listado de comentarios</h1>

    <table border="1">

        <tr>
            <th>ID Comentario</th>
            <th>Contenido</th>
            <th>Puntuación</th>
            <th>Fecha</th>
            <th>ID Usuario</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="6" style="text-align:center;">
                    No hay comentarios registrados
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdComentario() ?></td>

                    <td><?= $row->getContenido() ?></td>

                    <td><?= $row->getPuntuacion() ?></td>

                    <td><?= $row->getFecha() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

</body>

</html>