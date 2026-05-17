<?php
$registro = $data[0];
$animal = $registro['animal'];
$nombreRefugio = $registro['nombre_refugio'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $animal->getNombre() ?></title>
</head>

<body>

    <h1><?= $animal->getNombre() ?></h1>

    <?php if ($animal->getFotografia()) : ?>

        <img src="<?= $animal->getFotografia() ?>" width="300">

    <?php endif; ?>

    <p><strong>Refugio:</strong> <?= $nombreRefugio ?></p>

    <p><strong>Especie:</strong> <?= $animal->getEspecie() ?></p>

    <p><strong>Raza:</strong> <?= $animal->getRaza() ?></p>

    <p><strong>Sexo:</strong> <?= $animal->getSexo() ?></p>

    <p><strong>Edad:</strong> <?= $animal->getEdad() ?></p>

    <p><strong>Tamaño:</strong> <?= $animal->getTamano() ?></p>

    <p><strong>Peso:</strong> <?= $animal->getPeso() ?></p>

    <p><strong>Estado:</strong> <?= $animal->getEstado() ?></p>

    <p><strong>Fecha publicación:</strong> <?= $animal->getFechaPublicacion() ?></p>

    <p><strong>Descripción:</strong></p>

    <p><?= $animal->getDescripcion() ?></p>

    <a href="index.php?controller=AnimalController&action=index">
        Volver
    </a>

</body>

</html>