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
            <th>ID Usuario</th>
            <th>ID Animal</th>
            <th>ID Refugio</th>
        </tr>

        <?php if (empty($data)) : ?>

            <tr>
                <td colspan="14" style="text-align:center;">
                    No hay solicitudes registradas
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= $row->getIdSolicitud() ?></td>

                    <td><?= $row->getFechaSolicitud() ?></td>

                    <td><?= $row->getEstado() ?></td>

                    <td><?= $row->getMensaje() ?></td>

                    <td><?= $row->getNombre() ?></td>

                    <td><?= $row->getApellidos() ?></td>

                    <td><?= $row->getEmail() ?></td>

                    <td><?= $row->getTelefono() ?></td>

                    <td><?= $row->getDireccion() ?></td>

                    <td><?= $row->getCodigoPostal() ?></td>

                    <td><?= $row->getFechaCita() ?></td>

                    <td><?= $row->getIdUsuario() ?></td>

                    <td><?= $row->getIdAnimal() ?></td>

                    <td><?= $row->getIdRefugio() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>

</body>

</html>