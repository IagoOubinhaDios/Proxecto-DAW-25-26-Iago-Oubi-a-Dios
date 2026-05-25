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
    <link rel="stylesheet" href="view/css/refugio.css">
</head>

<body>

    <div class="refugio">

        <!-- Cabecera -->
        <header class="cabecera2">
            <div class="pawtners-furever">PawtnersFurever</div>
            <img class="fluent-animal-cat-28-regular" src="view/img/LogoPawtnersFurever.png" />
            <img class="maki-arrow" src="<?= $_SESSION['usuario']['fotografia'] !== ''
                && $_SESSION['usuario']['fotografia'] !== null
                ? $_SESSION['usuario']['fotografia']
                : "view/img/UsuarioGenerico.png" ?>"/>
        </header>

        <!-- Imagen principal -->
        <img class="imagen-refugio" src="protectora-vigo-10.png" />

        <!-- Información refugio -->
        <form class="formulario-refugio" method="POST" action="index.php?controller=RefugioController&action=update">

            <input type="hidden" name="id_refugio" value="<?= $refugio->getIdRefugio() ?>">

            <!-- Nombre -->
            <div class="grupo-formulario-refugio">

                <div class="titulo-refugio">

                    <input type="text" id="nombre" name="nombre" value="<?= $refugio->getNombre() ?>"
                        class="input-titulo-refugio">

                </div>

            </div>

            <!-- Ciudad y provincia -->
            <div class="grupo-ciudad-provincia">

                <div class="grupo-formulario-refugio">

                    <label class="label-refugio" for="ciudad">
                        Ciudad
                    </label>

                    <input type="text" id="ciudad" name="ciudad" value="<?= $refugio->getCiudad() ?>"
                        placeholder="Ciudad" class="input-refugio">

                </div>

                <div class="grupo-formulario-refugio">

                    <label class="label-refugio" for="provincia">
                        Provincia
                    </label>

                    <input type="text" id="provincia" name="provincia" value="<?= $refugio->getProvincia() ?>"
                        placeholder="Provincia" class="input-refugio">

                </div>

            </div>

            <!-- Dirección -->
            <div class="grupo-direccion grupo-formulario-refugio">

                <label class="label-refugio" for="direccion">
                    Dirección
                </label>

                <input type="text" id="direccion" name="direccion" value="<?= $refugio->getDireccion() ?>"
                    placeholder="Dirección" class="input-refugio">

            </div>

            <!-- Email -->
            <div class="grupo-email grupo-formulario-refugio">

                <label class="label-refugio" for="email">
                    Correo electrónico
                </label>

                <input type="email" id="email" name="email" value="<?= $refugio->getEmail() ?>"
                    placeholder="Correo electrónico" class="input-refugio">

            </div>

            <!-- Teléfono -->
            <div class="grupo-telefono grupo-formulario-refugio">

                <label class="label-refugio" for="telefono">
                    Teléfono
                </label>

                <input type="text" id="telefono" name="telefono" value="<?= $refugio->getTelefono() ?>"
                    placeholder="Teléfono" class="input-refugio">

            </div>

            <!-- Comunidad -->
            <div class="grupo-comunidad grupo-formulario-refugio">

                <label class="label-refugio" for="comunidad">
                    Comunidad Autónoma
                </label>

                <input type="text" id="comunidad" name="comunidad" value="<?= $refugio->getComunidad() ?>"
                    placeholder="Comunidad Autónoma" class="input-refugio">

            </div>

            <!-- Descripción -->
            <div class="grupo-formulario-refugio">

                <div class="titulo-descripcion">
                    Descripción
                </div>

                <div class="grupo-descripcion">

                    <textarea name="descripcion" id="descripcion" placeholder="Descripción del refugio"
                        class="textarea-refugio"><?= $refugio->getDescripcion() ?></textarea>

                </div>

            </div>

            <!-- Total animales -->
            <p class="texto-total-animales">

                <strong>Total animales:</strong>
                <?= $totalAnimales ?>

            </p>

            <!-- Botón modificar -->
            <div class="contenedor-boton">

                <button type="submit" class="boton-refugio">
                    Modificar
                </button>

            </div>

            <!-- Botones acciones -->
            <div class="contenedor-botones-secundarios">

                <a class="boton-secundario-refugio"
                    href="index.php?controller=AnimalController&action=index&id_refugio=<?= $refugio->getIdRefugio() ?>">

                    Ver animales

                </a>

                <a class="boton-secundario-refugio"
                    href="index.php?controller=MensajeController&action=addMensaje&id_refugio=<?= $refugio->getIdRefugio() ?>&id_usuario=<?= $_SESSION['usuario']['id'] ?>">

                    Mandar mensaje

                </a>

                <a class="boton-secundario-refugio" href="index.php?controller=RefugioController&action=index">
                    Volver
                </a>

            </div>

        </form>

        <!-- Botón ver animales -->
        <div class="rectangle-22"></div>

        <!-- Footer -->
        <footer>

            <img class="iconosmenu" src="" />

            <img class="pie2" src="pie1.svg" />
            <img class="logos-twitter" src="logos-twitter0.svg" />

            <div class="mingcute-facebook-line">
                <img class="group" src="group0.svg" />
            </div>

            <img class="ic-outline-email" src="ic-outline-email0.svg" />

            <img class="unsplash-7-tu-5-jj-aw-py-u" src="unsplash-7-tu-5-jj-aw-py-u0.png" />
        </footer>


    </div>
</body>

</html>