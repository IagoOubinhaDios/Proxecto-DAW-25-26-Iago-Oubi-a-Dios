<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enfermedades del animal</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de enfermedades del animal</h1>

    <table border="1">

        <tr>
            <th>ID Animal</th>
            <th>ID Enfermedad</th>
            <th>Fecha diagnóstico</th>
            <th>Estado</th>
            <th>Observaciones</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="5" style="text-align:center;">
                    Este animal no tiene enfermedades registradas
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdAnimal() ?></td>

                    <td><?= $row->getIdEnfermedad() ?></td>

                    <td><?= $row->getFechaDiagnostico() ?></td>

                    <td><?= $row->getEstado() ?></td>

                    <td><?= $row->getObservaciones() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <a href="javascript:history.back()">Volver</a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>