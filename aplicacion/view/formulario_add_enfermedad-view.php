<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$errores = $data ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Nueva enfermedad
    </title>

    <link rel="stylesheet" href="/view/css/add_enfermedad.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-enfermedad">

        <h1 class="titulo-enfermedad">

            Añadir enfermedad

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <form method="POST" action="/enfermedades">

            <input type="text" name="nombre" placeholder="Nombre">

            <textarea name="descripcion" placeholder="Descripción"></textarea>

            <textarea name="tratamiento" placeholder="Tratamiento"></textarea>

            <select name="contagiosa">

                <option value="1">

                    Sí

                </option>

                <option value="0">

                    No

                </option>

            </select>

            <button type="submit">

                Añadir enfermedad

            </button>

            <a href="/enfermedades">Volver</a>

        </form>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>