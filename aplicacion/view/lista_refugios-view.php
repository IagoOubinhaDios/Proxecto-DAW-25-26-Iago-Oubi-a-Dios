<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de refugios</title>
</head>

<body>
    <h1>Listado de refugios</h1>

    <table border="1">

        <?php if (empty($data)): ?>

            <h2>No hay refugios con los filtros seleccionados</h2>

        <?php else: ?>

        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Provincia</th>
            <th>Comunidad</th>
            <th>Tipo plan</th>
            <th>Fecha alta</th>
        </tr>

        <?php
        foreach ($data as $row) {
            echo "<tr>";

            echo "<td>" . $row->getNombre() . "</td>";
            echo "<td>" . $row->getDescripcion() . "</td>";
            echo "<td>" . $row->getEmail() . "</td>";
            echo "<td>" . $row->getTelefono() . "</td>";
            echo "<td>" . $row->getDireccion() . "</td>";
            echo "<td>" . $row->getCiudad() . "</td>";
            echo "<td>" . $row->getProvincia() . "</td>";
            echo "<td>" . $row->getComunidad() . "</td>";
            echo "<td>" . $row->getTipoPlan() . "</td>";
            echo "<td>" . $row->getFechaAlta() . "</td>";

            echo "</tr>";
        }
        ?>

    </table>

    <?php endif; ?>

</body>

</html>