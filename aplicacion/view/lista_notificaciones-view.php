<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de notificaciones</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de notificaciones</h1>

    <table border="1">

        <tr>
            <th>ID Notificación</th>
            <th>Tipo</th>
            <th>Mensaje</th>
            <th>Leída</th>
            <th>Fecha</th>
            <th>ID Usuario</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="6" style="text-align:center;">
                    No hay notificaciones disponibles
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdNotificacion() ?></td>

                    <td><?= $row->getTipo() ?></td>

                    <td><?= $row->getMensaje() ?></td>

                    <td>
                        <?= $row->getLeida() ? 'Sí' : 'No' ?>
                    </td>

                    <td><?= $row->getFecha() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>