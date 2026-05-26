<?php
$solicitud = $data['solicitud'];
$usuario = $data['usuario'];
$animal = $data['animal'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud</title>
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

<h1>Detalle de solicitud</h1>

<p>
    <strong>Fecha solicitud:</strong>
    <?= $solicitud->getFechaSolicitud() ?>
</p>

<p>
    <strong>Estado:</strong>
    <?= $solicitud->getEstado() ?>
</p>

<p>
    <strong>Mensaje:</strong>
    <?= $solicitud->getMensaje() ?>
</p>

<p>
    <strong>Nombre:</strong>
    <?= $solicitud->getNombre() ?>
</p>

<p>
    <strong>Apellidos:</strong>
    <?= $solicitud->getApellidos() ?>
</p>

<p>
    <strong>Email:</strong>
    <?= $solicitud->getEmail() ?>
</p>

<p>
    <strong>Teléfono:</strong>
    <?= $solicitud->getTelefono() ?>
</p>

<p>
    <strong>Dirección:</strong>
    <?= $solicitud->getDireccion() ?>
</p>

<p>
    <strong>Código postal:</strong>
    <?= $solicitud->getCodigoPostal() ?>
</p>

<p>
    <strong>Fecha cita:</strong>
    <?= $solicitud->getFechaCita() ?>
</p>

<p>
    <strong>Usuario:</strong>
    <?= $usuario->getNombre() ?>
</p>

<p>
    <strong>Animal:</strong>
    <?= $animal->getNombre() ?>
</p>

<a href="index.php?controller=SolicitudController&action=aceptar&id_solicitud=<?= $solicitud->getIdSolicitud() ?>">Aceptar solicitud</a>

<?php include "view/componentes/footer.php"; ?>
</body>

</html>