<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial del animal</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Historial de estados del animal</h1>

    <table border="1">

        <tr>
            <th>ID Historial</th>
            <th>Estado</th>
            <th>Fecha cambio</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    No hay historial registrado para este animal
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdHistorial() ?></td>

                    <td><?= $row->getEstado() ?></td>

                    <td><?= $row->getFechaCambio() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <a href="javascript:history.back()">Volver</a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>