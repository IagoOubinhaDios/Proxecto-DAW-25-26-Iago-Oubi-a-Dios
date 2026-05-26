<?php
$animal = $data['animal'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva adopción</title>
    <link rel="stylesheet" href="view/css/add_adopcion.css">
    <link rel="stylesheet" href="view/css/layout.css">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <div class="contenedor-adopcion">

        <!-- Cabecera -->
        <div class="cabecera2"></div>

        <div class="pawtners-furever">
            PawtnersFurever
        </div>

        <img class="fluent-animal-cat-28-regular" src="fluent-animal-cat-28-regular0.svg" />

        <img class="iconosmenu" src="iconosmenu0.svg" />

        <img class="maki-arrow" src="maki-arrow0.svg" />

        <!-- Título -->
        <h1 class="titulo-adopcion">
            Solicitud de adopción
        </h1>

        <!-- Tarjeta animal -->
        <div class="tarjeta-animal-adopcion">

            <div class="imagen-animal-adopcion-contenedor">

                <img class="imagen-animal-adopcion" src="<?= $animal->getFotografia() ?>" />

            </div>

            <div class="info-animal-adopcion">

                <div class="nombre-animal-adopcion">
                    <?= $animal->getNombre() ?>
                </div>

                <div class="detalle-animal-adopcion">
                    <?= $animal->getEspecie() ?> - <?= $animal->getRaza() ?>
                </div>

                <div class="detalle-animal-adopcion">
                    <?= $animal->getEdad() ?> años
                </div>

                <div class="detalle-animal-adopcion">
                    <?= $animal->getSexo() ?>
                </div>

            </div>

        </div>

        <!-- Errores -->
        <?php if (!empty($errores)): ?>

            <div class="contenedor-errores">

                <?php foreach ($errores as $error): ?>

                    <p class="texto-error">
                        <?= $error ?>
                    </p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <!-- Formulario -->
        <form class="formulario-adopcion" method="POST"
            action="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $_GET['id_animal'] ?>&id_usuario=<?= $_SESSION['usuario']['id'] ?>">

            <!-- Mensaje -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="mensaje">
                    ¿Por qué te has decidido por este animal?
                </label>

                <textarea id="mensaje" name="mensaje" class="textarea-adopcion"
                    placeholder="Escribe aquí tu mensaje..."></textarea>

            </div>

            <!-- Nombre -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="nombre">
                    Nombre
                </label>

                <input type="text" id="nombre" name="nombre" class="input-adopcion"
                    placeholder="Introduce tu nombre">

            </div>

            <!-- Apellidos -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="apellidos">
                    Apellidos
                </label>

                <input type="text" id="apellidos" name="apellidos" class="input-adopcion"
                    placeholder="Introduce tus apellidos">

            </div>

            <!-- Email -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="email">
                    Correo electrónico
                </label>

                <input type="email" id="email" name="email" class="input-adopcion"
                    placeholder="Introduce tu correo electrónico">

            </div>

            <!-- Teléfono -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="telefono">
                    Teléfono
                </label>

                <input type="text" id="telefono" name="telefono" class="input-adopcion"
                    placeholder="Introduce tu teléfono">

            </div>

            <!-- Dirección -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="direccion">
                    Dirección
                </label>

                <input type="text" id="direccion" name="direccion" class="input-adopcion"
                    placeholder="Introduce tu dirección">

            </div>

            <!-- Código postal -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="codigo_postal">
                    Código postal
                </label>

                <input type="text" id="codigo_postal" name="codigo_postal" class="input-adopcion"
                    placeholder="Introduce tu código postal">

            </div>

            <!-- Fecha -->
            <div class="grupo-formulario-adopcion">

                <label class="label-adopcion" for="fecha">
                    Fecha y hora
                </label>

                <input type="datetime-local" id="fecha" name="fecha" class="input-adopcion">

            </div>

            <!-- Botón -->
            <div class="contenedor-boton-adopcion">

                <button type="submit" class="boton-adopcion">

                    Enviar adopción

                </button>

            </div>

        </form>

        <!-- Volver -->
        <div class="contenedor-volver">

            <a class="boton-volver"
                href="index.php?controller=AnimalController&action=show&id=<?= $_GET['id_animal'] ?>">

                Volver

            </a>

        </div>

        <!-- Footer -->
        <img class="pie2" src="pie1.svg" />

        <img class="logos-twitter" src="logos-twitter0.svg" />

        <div class="mingcute-facebook-line">

            <img class="group" src="group0.svg" />

        </div>

        <img class="ic-outline-email" src="ic-outline-email0.svg" />

        <img class="unsplash-7-tu-5-jj-aw-py-u" src="unsplash-7-tu-5-jj-aw-py-u0.png" />

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>