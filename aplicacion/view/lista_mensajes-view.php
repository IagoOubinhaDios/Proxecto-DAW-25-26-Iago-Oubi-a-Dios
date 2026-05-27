<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Lista de mensajes</title>

    <link rel="stylesheet"
          href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de mensajes</h1>

    <table border="1">

        <tr>

            <th>Contenido</th>

            <th>Fecha envío</th>

            <th>Usuario que manda</th>

            <th>Usuario que recibe</th>

            <th>Acciones</th>

        </tr>

        <?php if (empty($data)) : ?>

            <tr>

                <td colspan="5"
                    style="text-align:center;">

                    No hay mensajes registrados

                </td>

            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td>
                        <?= htmlspecialchars(
                            $row->getContenido()
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $row->getFechaEnvio()
                        ) ?>
                    </td>

                    <td>
                        <?= $row->getIdUsuarioManda() ?>
                    </td>

                    <td>
                        <?= $row->getIdUsuarioRecibe() ?>
                    </td>

                    <td>

                        <a href="index.php?controller=MensajeController&action=deleteMensaje&id=<?= $row->getIdMensaje() ?>"
                           onclick="return confirm('¿Eliminar mensaje?')">

                            Eliminar

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <br>

    <a href="javascript:history.back()">
        Volver
    </a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>