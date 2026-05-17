<?php
$registro = $data[0];

$refugio = $registro['refugio'];
$totalAnimales = $registro['total_animales'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Refugio</title>
</head>

<body>

<h1>Refugio</h1>

<form method="POST" action="index.php?controller=RefugioController&action=update">

    <input type="hidden" name="id_refugio" value="<?= $refugio->getIdRefugio() ?>">

    <p>
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= $refugio->getNombre() ?>">
    </p>

    <p>
        <label>Descripción:</label><br>
        <textarea name="descripcion"><?= $refugio->getDescripcion() ?></textarea>
    </p>

    <p>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $refugio->getEmail() ?>">
    </p>

    <p>
        <label>Teléfono:</label><br>
        <input type="text" name="telefono" value="<?= $refugio->getTelefono() ?>">
    </p>

    <p>
        <label>Dirección:</label><br>
        <input type="text" name="direccion" value="<?= $refugio->getDireccion() ?>">
    </p>

    <p>
        <label>Ciudad:</label><br>
        <input type="text" name="ciudad" value="<?= $refugio->getCiudad() ?>">
    </p>

    <p>
        <label>Provincia:</label><br>
        <input type="text" name="provincia" value="<?= $refugio->getProvincia() ?>">
    </p>

    <p>
        <label>Comunidad:</label><br>
        <input type="text" name="comunidad" value="<?= $refugio->getComunidad() ?>">
    </p>

    <p>
        <label>Tipo plan:</label><br>
        <input type="text" name="tipo_plan" value="<?= $refugio->getTipoPlan() ?>">
    </p>

    <button type="submit">Modificar</button>

    <p><strong>Total animales:</strong> <?= $totalAnimales ?></p>

</form>

<br>

<a href="index.php?controller=RefugioController&action=index">
    Volver
</a>

</body>

</html>