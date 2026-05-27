<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva enfermedad</title>
    <link rel="stylesheet" href="view/css/add_enfermedad.css">
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-enfermedad">

        <h1 class="titulo-enfermedad">
            Añadir enfermedad
        </h1>

        <form class="formulario-enfermedad" method="POST"
            action="index.php?controller=EnfermedadController&action=addEnfermedad">

            <div class="grupo-enfermedad">

                <label class="label-enfermedad">
                    Nombre
                </label>

                <input type="text" name="nombre" class="input-enfermedad" placeholder="Introduce el nombre">

            </div>

            <div class="grupo-enfermedad">

                <label class="label-enfermedad">
                    Descripción
                </label>

                <textarea name="descripcion" class="textarea-enfermedad"
                    placeholder="Introduce una descripción"></textarea>

            </div>

            <div class="grupo-enfermedad">

                <label class="label-enfermedad">
                    Tratamiento
                </label>

                <textarea name="tratamiento" class="textarea-enfermedad"
                    placeholder="Introduce el tratamiento"></textarea>

            </div>

            <div class="grupo-enfermedad">

                <label class="label-enfermedad">
                    Contagiosa
                </label>

                <select name="contagiosa" class="input-enfermedad">

                    <option value="1">
                        Sí
                    </option>

                    <option value="0">
                        No
                    </option>

                </select>

            </div>

            <?php if (!empty($errores)): ?>

                <div class="contenedor-errores">

                    <?php foreach ($errores as $error): ?>

                        <p class="texto-error">
                            <?= $error ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="contenedor-boton-enfermedad">

                <button type="submit" class="boton-enfermedad">

                    Enviar

                </button>

            </div>

            <a class="boton-enfermedad" href="index.php?controller=EnfermedadController&action=index">Volver</a>

        </form>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>