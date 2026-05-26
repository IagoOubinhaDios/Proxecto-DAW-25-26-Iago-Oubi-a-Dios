<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de favoritos</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de favoritos</h1>

    <table border="1">

        <tr>
            <th>ID Favorito</th>
            <th>ID Usuario</th>
            <th>ID Animal</th>
            <th>Fecha</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    Este usuario no tiene animales favoritos registrados
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdFavorito() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                    <td><?= $row->getIdAnimal() ?></td>

                    <td><?= $row->getFecha() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>