<?php
$registro = $data[0];

$refugio = $registro['refugio'];
$totalAnimales = $registro['total_animales'];

$permisoModificar = $_SESSION['usuario']['tipo'] == 3 ? 'disabled' : '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Refugio</title>
    <link rel="stylesheet" href="view/css/refugio.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="view/css/layout.css?v=" <?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <div class="refugio">

        <img class="imagen-refugio" src="uploads/<?= $refugio->getFotografia() ?: 'default.png' ?>">

        <!-- Información refugio -->
        <form class="formulario-refugio" method="POST" action="index.php?controller=RefugioController&action=update"
            enctype="multipart/form-data">

            <input type="hidden" name="id_refugio" value="<?= $refugio->getIdRefugio() ?>">

            <!-- Nombre -->
            <div class="grupo-formulario-refugio">

                <div class="titulo-refugio">

                    <input type="text" id="nombre" name="nombre" value="<?= $refugio->getNombre() ?>"
                        class="input-titulo-refugio" <?= $permisoModificar ?>>

                </div>

            </div>

            <!-- Ciudad y provincia -->
            <div class="grupo-ciudad-provincia">

                <div class="grupo-formulario-refugio">

                    <label class="label-refugio" for="ciudad">
                        Ciudad
                    </label>

                    <input type="text" id="ciudad" name="ciudad" value="<?= $refugio->getCiudad() ?>"
                        placeholder="Ciudad" class="input-refugio" <?= $permisoModificar ?>>

                </div>

                <div class="grupo-formulario-refugio">

                    <label class="label-refugio" for="provincia">
                        Provincia
                    </label>

                    <input type="text" id="provincia" name="provincia" value="<?= $refugio->getProvincia() ?>"
                        placeholder="Provincia" class="input-refugio" <?= $permisoModificar ?>>

                </div>

            </div>

            <!-- Dirección -->
            <div class="grupo-direccion grupo-formulario-refugio">

                <label class="label-refugio" for="direccion">
                    Dirección
                </label>

                <input type="text" id="direccion" name="direccion" value="<?= $refugio->getDireccion() ?>"
                    placeholder="Dirección" class="input-refugio" <?= $permisoModificar ?>>

            </div>

            <!-- Email -->
            <div class="grupo-email grupo-formulario-refugio">

                <label class="label-refugio" for="email">
                    Correo electrónico
                </label>

                <input type="email" id="email" name="email" value="<?= $refugio->getEmail() ?>"
                    placeholder="Correo electrónico" class="input-refugio" <?= $permisoModificar ?>>

            </div>

            <!-- Teléfono -->
            <div class="grupo-telefono grupo-formulario-refugio">

                <label class="label-refugio" for="telefono">
                    Teléfono
                </label>

                <input type="text" id="telefono" name="telefono" value="<?= $refugio->getTelefono() ?>"
                    placeholder="Teléfono" class="input-refugio" <?= $permisoModificar ?>>

            </div>

            <!-- Comunidad -->
            <div class="grupo-comunidad grupo-formulario-refugio">

                <label class="label-refugio" for="comunidad">
                    Comunidad Autónoma
                </label>

                <input type="text" id="comunidad" name="comunidad" value="<?= $refugio->getComunidad() ?>"
                    placeholder="Comunidad Autónoma" class="input-refugio" <?= $permisoModificar ?>>

            </div>

            <!-- FOTOGRAFÍA -->

            <div class="grupo-formulario-refugio">

                <label class="label-refugio">
                    Fotografía
                </label>

                <input type="file" name="fotografia" accept="image/*" class="input-refugio" <?= $permisoModificar ?>>

            </div>

            <!-- Descripción -->
            <div class="grupo-formulario-refugio">

                <div class="titulo-descripcion">
                    Descripción
                </div>

                <div class="grupo-descripcion">

                    <textarea name="descripcion" id="descripcion" placeholder="Descripción del refugio"
                        class="textarea-refugio" <?= $permisoModificar ?>><?= $refugio->getDescripcion() ?></textarea>

                </div>

            </div>

            <!-- Total animales -->
            <p class="texto-total-animales">

                <strong>Total animales:</strong>
                <?= $totalAnimales ?>

            </p>

            <!-- Botón modificar -->
            <?php if ($_SESSION['usuario']['tipo'] !== 2): ?>

                <div class="contenedor-boton">

                    <button type="submit" class="boton-refugio">
                        Modificar
                    </button>

                </div>

            <?php endif; ?>

            <!-- Botones acciones -->
            <div class="contenedor-botones-secundarios">

                <a class="boton-secundario-refugio"
                    href="index.php?controller=AnimalController&action=index&id_refugio=<?= $refugio->getIdRefugio() ?>">

                    Ver animales

                </a>

                <!-- Si es usuario normal o si es refugio con plan premium y no se lo está mandando a sí mismo-->
                <?php if (
                    $_SESSION['usuario']['tipo'] === 2 ||
                    ($_SESSION['usuario']['tipo'] === 3 && $_SESSION['usuario']['premium'] === true
                        && $refugio->getIdRefugio() !== $_SESSION['usuario']['id_refugio'])
                ): ?>
                    <a class="boton-secundario-refugio"
                        href="index.php?controller=MensajeController&action=addMensaje&id_usuario_manda=<?= $_SESSION['usuario']['id'] ?>&id_refugio=<?= $refugio->getIdRefugio() ?>">

                        Mandar mensaje

                    </a>
                <?php endif; ?>

                <a class="boton-secundario-refugio" href="index.php?controller=RefugioController&action=index">
                    Volver
                </a>

                <?php if ($_SESSION['usuario']['tipo'] == 1): ?>
                    <a class="boton-secundario-refugio" href="index.php?controller=RefugioController&action=deleteRefugio&id=<?= $refugio->getIdRefugio() ?>">
                        Borrar refugio
                    </a>
                <?php endif; ?>

            </div>

        </form>

    </div>

    <?php include "view/componentes/footer.php"; ?>
</body>

</html>