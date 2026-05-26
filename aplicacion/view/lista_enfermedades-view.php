<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de enfermedades</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de enfermedades</h1>

    <form method="GET">

        <input type="hidden" name="controller" value="EnfermedadController">

        <input type="hidden" name="action" value="index">

        <input type="text" name="nombre" placeholder="Nombre">

        <input type="text" name="tratamiento" placeholder="Tratamiento">

        <select name="contagiosa">

            <option value="">Todas</option>

            <option value="1">Contagiosas</option>

            <option value="0">No contagiosas</option>

        </select>

        <button type="submit">Filtrar</button>

    </form>

    <br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Tratamiento</th>
            <th>Contagiosa</th>
        </tr>

        <?php if (empty($data)): ?>

            <tr>

                <td colspan="5" style="text-align:center;">

                    No hay enfermedades con esos filtros

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($data as $row): ?>

                <tr>

                    <td><?= $row->getIdEnfermedad() ?></td>

                    <td><?= $row->getNombre() ?></td>

                    <td><?= $row->getDescripcion() ?></td>

                    <td><?= $row->getTratamiento() ?></td>

                    <td>

                        <?= $row->getContagiosa() ? 'Sí' : 'No' ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>