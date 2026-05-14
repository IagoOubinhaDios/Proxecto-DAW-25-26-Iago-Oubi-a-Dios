<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de animales</title>
</head>

<body>
    <h1>Listado de animales</h1>
    <table border="1">

        <?php if (empty($data)): ?>

            <h2>No hay animales con los filtros seleccionados</h2>

        <?php else: ?>

            <tr>
                <th>Nombre</th>
                <th>Refugio</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Sexo</th>
                <th>Edad</th>
                <th>Tamaño</th>
                <th>Peso</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha publicación</th>
                <th>Fotografía</th>
            </tr>

            <?php
            foreach ($data as $row) {
                echo "<tr>";
                echo "<td>" . $row->getNombre() . "</td>";
                echo "<td>" . $row->getIdRefugio() . "</td>";
                echo "<td>" . $row->getEspecie() . "</td>";
                echo "<td>" . $row->getRaza() . "</td>";
                echo "<td>" . $row->getSexo() . "</td>";
                echo "<td>" . $row->getEdad() . "</td>";
                echo "<td>" . $row->getTamano() . "</td>";
                echo "<td>" . $row->getPeso() . "</td>";
                echo "<td>" . $row->getDescripcion() . "</td>";
                echo "<td>" . $row->getEstado() . "</td>";
                echo "<td>" . $row->getFechaPublicacion() . "</td>";

                // Mostrar imagen si existe
                echo "<td>";
                if ($row->getFotografia()) {
                    echo "<img src='" . $row->getFotografia() . "' width='100'>";
                } else {
                    echo "Sin imagen";
                }
                echo "</td>";

                echo "</tr>";
            }
            ?>
        </table>

    <?php endif; ?>

</body>

</html>