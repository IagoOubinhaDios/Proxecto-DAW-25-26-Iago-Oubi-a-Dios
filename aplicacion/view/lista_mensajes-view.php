<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de mensajes</title>
</head>

<body>
    <h1>Listado de mensajes</h1>

    <table border="1">
        <tr>
            <th>Contenido</th>
            <th>Fecha envío</th>
            <th>ID Usuario</th>
            <th>ID Refugio</th>
        </tr>

        <?php
        foreach ($data as $row) {
            echo "<tr>";

            echo "<td>" . $row->getContenido() . "</td>";
            echo "<td>" . $row->getFechaEnvio() . "</td>";
            echo "<td>" . $row->getIdUsuario() . "</td>";
            echo "<td>" . $row->getIdRefugio() . "</td>";

            echo "</tr>";
        }
        ?>

    </table>

</body>

</html>