<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}
$animal = $data['animal'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva adopción</title>
    <link rel="stylesheet" href="/view/css/add_adopcion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-adopcion">

        <!-- Título -->
        <h1 class="titulo-adopcion">
            Solicitud de adopción
        </h1>

        <!-- Tarjeta animal -->
        <div class="tarjeta-animal-adopcion">

            <div class="imagen-animal-adopcion-contenedor">
                <img class="imagen-animal-adopcion" src="/uploads/<?= $animal->getFotografia() ?>"
                    onerror="this.src='/view/img/LogoPawtnersFurever2.png'">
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

        <?php include "view/componentes/informacion.php"; ?>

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
        <form class="formulario-adopcion" method="POST" action="/adopciones">

            <input type="hidden" name="id_animal" value="<?= $animal->getIdAnimal() ?>">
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

                <input type="text" id="nombre" name="nombre" class="input-adopcion" placeholder="Introduce tu nombre">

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

            <a class="boton-volver" href="/animales/<?= $animal->getIdAnimal() ?>">
                Volver
            </a>

        </div>

        <?php include "view/componentes/footer.php"; ?>

</body>

</html>