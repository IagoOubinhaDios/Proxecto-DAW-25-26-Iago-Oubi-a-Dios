<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de solicitudes</title>

</head>

<body>

<h1>Listado de solicitudes</h1>

<table border="1">

    <tr>
        <th>ID Solicitud</th>
        <th>Fecha solicitud</th>
        <th>Estado</th>
        <th>Mensaje</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Código postal</th>
        <th>Fecha cita</th>
        <th>Usuario</th>
        <th>Animal</th>
    </tr>

    <?php if (empty($data)) : ?>

        <tr>
            <td colspan="13" style="text-align:center;">
                No hay solicitudes registradas
            </td>
        </tr>

    <?php else : ?>

        <?php foreach ($data as $row) : ?>

            <tr onclick="window.location='index.php?controller=SolicitudController&action=show&id_solicitud=<?= $row['id_solicitud'] ?>'"
                style="cursor:pointer;">

                <td><?= $row['id_solicitud'] ?></td>
                <td><?= $row['fecha_solicitud'] ?></td>
                <td><?= $row['estado'] ?></td>
                <td><?= $row['mensaje'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['apellidos'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['telefono'] ?></td>
                <td><?= $row['direccion'] ?></td>
                <td><?= $row['codigo_postal'] ?></td>
                <td><?= $row['fecha_cita'] ?></td>

                <td><?= $row['nombre_usuario'] ?></td>
                <td><?= $row['nombre_animal'] ?></td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</table>

</body>
</html>