<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de mensajes</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de mensajes</h1>

    <table border="1">

        <tr>
            <th>ID Mensaje</th>
            <th>Contenido</th>
            <th>Fecha envío</th>
            <th>ID Usuario</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="5" style="text-align:center;">
                    No hay mensajes registrados
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdMensaje() ?></td>

                    <td><?= $row->getContenido() ?></td>

                    <td><?= $row->getFechaEnvio() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>