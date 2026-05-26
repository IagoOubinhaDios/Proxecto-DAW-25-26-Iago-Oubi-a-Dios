<?php
$adopcion = $data['adopcion'];
$animal = $data['animal'];
$refugio = $data['refugio'];
$usuario = $data['usuario'];
$estado = $data['estado'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Adopción</title>
    <link rel="stylesheet" href="view/css/adopcion.css">
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Detalles de la Adopción</h1>

    <p><strong>Animal:</strong> <?= $animal->getNombre(); ?></p>
    <p><strong>Refugio:</strong> <?= $refugio->getNombre(); ?></p>
    <p><strong>Usuario:</strong> <?= $usuario->getNombre(); ?></p>
    <p><strong>Estado:</strong> <?= $estado->getNombre(); ?></p>

    <p><strong>Mensaje:</strong> <?= $adopcion->getMensaje(); ?></p>
    <p><strong>Nombre:</strong> <?= $adopcion->getNombre(); ?></p>
    <p><strong>Apellidos:</strong> <?= $adopcion->getApellidos(); ?></p>
    <p><strong>Email:</strong> <?= $adopcion->getEmail(); ?></p>
    <p><strong>Teléfono:</strong> <?= $adopcion->getTelefono(); ?></p>
    <p><strong>Dirección:</strong> <?= $adopcion->getDireccion(); ?></p>
    <p><strong>Código Postal:</strong> <?= $adopcion->getCodigoPostal(); ?></p>
    <p><strong>Fecha:</strong> <?= $adopcion->getFecha(); ?></p>

    <?php if ($adopcion->getIdEstado() == 1): ?>
        <p>
            <a href="index.php?controller=AdopcionController&action=update&id=<?= $adopcion->getIdAdopcion(); ?>&id_estado=3">
                Aceptar adopción
            </a>
        </p>
        <p>
            <a href="index.php?controller=AdopcionController&action=update&id=<?= $adopcion->getIdAdopcion(); ?>&id_estado=2">
                Denegar adopción
            </a>
        </p>
    <?php endif; ?>

    <?php if ($adopcion->getIdEstado() == 3): ?>
        <p>
            <a href="index.php?controller=AdopcionController&action=update&id=<?= $adopcion->getIdAdopcion(); ?>&id_estado=4">
                Cancelar adopción
            </a>
        </p>
    <?php endif; ?>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>