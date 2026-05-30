<?php
use model\UsuarioModel;
$registro = $data[0];

$refugio = $registro['refugio'];
$totalAnimales = $registro['total_animales'];
$usuario = UsuarioModel::getByIdRefugio((int) $refugio->getIdRefugio());

$permisoModificar =
    $_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id_refugio'] == $refugio->getIdRefugio()
    ? ''
    : 'disabled';
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Refugio</title>

    <link rel="stylesheet" href="/view/css/refugio.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <div class="refugio">

        <img class="imagen-refugio" src="/uploads/<?= $refugio->getFotografia() ?: 'default.png' ?>">

        <!-- UPDATE -->

        <form class="formulario-refugio" method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>"
            enctype="multipart/form-data">

            <!-- SPOOF PUT -->

            <input type="hidden" name="_method" value="PUT">

            <!-- Nombre -->

            <input type="text" name="nombre" value="<?= $refugio->getNombre() ?>" <?= $permisoModificar ?>>

            <?php include "view/componentes/mensajes.php"; ?>

            <!-- Ciudad -->

            <input type="text" name="ciudad" value="<?= $refugio->getCiudad() ?>" <?= $permisoModificar ?>>

            <!-- Provincia -->

            <input type="text" name="provincia" value="<?= $refugio->getProvincia() ?>" <?= $permisoModificar ?>>

            <!-- Dirección -->

            <input type="text" name="direccion" value="<?= $refugio->getDireccion() ?>" <?= $permisoModificar ?>>

            <!-- Email -->

            <input type="email" name="email" value="<?= $refugio->getEmail() ?>" <?= $permisoModificar ?>>

            <!-- Teléfono -->

            <input type="text" name="telefono" value="<?= $refugio->getTelefono() ?>" <?= $permisoModificar ?>>

            <!-- Comunidad -->

            <input type="text" name="comunidad" value="<?= $refugio->getComunidad() ?>" <?= $permisoModificar ?>>

            <!-- FOTO -->

            <input type="file" name="fotografia" accept="image/*" <?= $permisoModificar ?>>

            <!-- DESCRIPCIÓN -->

            <textarea name="descripcion" <?= $permisoModificar ?>><?= $refugio->getDescripcion() ?></textarea>

            <p>
                Total animales:
                <?= $totalAnimales ?>
            </p>

            <?php if ($_SESSION['usuario']['tipo'] == 1 || $_SESSION['usuario']['id_refugio'] == $refugio->getIdRefugio()): ?>

                <button type="submit">
                    Modificar
                </button>

            <?php endif; ?>

        </form>

        <!-- ENLACES -->

        <div>

            <a href="/refugios/<?= $refugio->getIdRefugio() ?>/animales">
                Ver animales
            </a>

            <a href="/refugios">
                Volver
            </a>

            <!-- DELETE -->
            <?php if ($_SESSION['usuario']['tipo'] == 1): ?>

                <form method="POST" action="/refugios/<?= $refugio->getIdRefugio() ?>">

                    <input type="hidden" name="_method" value="DELETE">

                    <button type="submit">
                        Borrar refugio
                    </button>

                </form>

            <?php endif; ?>

            <!-- Si es refugio con plan premium y no se lo está mandando a sí mismo-->
            <?php if ($usuario && ($_SESSION['usuario']['tipo'] === 1 || $_SESSION['usuario']['tipo'] === 2 ||
                ($_SESSION['usuario']['tipo'] === 3 && $_SESSION['usuario']['premium'] === true
                && $refugio->getIdRefugio() !== $_SESSION['usuario']['id_refugio']))
            ): ?>
                <a class="boton-secundario-refugio"
                    href="/usuarios/<?= $usuario->getIdUsuario() ?>/informacion/add">
                    Mandar mensaje

                </a>
            <?php endif; ?>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>