<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista adopciones</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

<h1>Listado de adopciones</h1>

<table border="1">

    <tr>
        <th>Estado</th>
        <th>Mensaje</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Código Postal</th>
        <th>Fecha</th>
        <th>ID Usuario</th>
        <th>ID Animal</th>
        <th>ID Refugio</th>
    </tr>

    <?php if (empty($data)) : ?>

        <tr>
            <td colspan="13">
                No hay adopciones registradas
            </td>
        </tr>

    <?php else : ?>

        <?php foreach ($data as $row) : ?>

            <tr onclick="window.location='index.php?controller=AdopcionController&action=show&id=<?= $row->getIdAdopcion() ?>'">

                <td><?= $row->getIdEstado() ?></td>
                <td><?= $row->getMensaje() ?></td>
                <td><?= $row->getNombre() ?></td>
                <td><?= $row->getApellidos() ?></td>
                <td><?= $row->getEmail() ?></td>
                <td><?= $row->getTelefono() ?></td>
                <td><?= $row->getDireccion() ?></td>
                <td><?= $row->getCodigoPostal() ?></td>
                <td><?= $row->getFecha() ?></td>
                <td><?= $row->getIdUsuario() ?></td>
                <td><?= $row->getIdAnimal() ?></td>
                <td><?= $row->getIdRefugio() ?></td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</table>

<?php include "view/componentes/footer.php"; ?>

</body>
</html>