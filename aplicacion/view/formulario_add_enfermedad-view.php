<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /");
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

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-enfermedad">

        <h1 class="titulo-enfermedad">

            Añadir enfermedad

        </h1>

        <?php include "view/componentes/informacion.php"; ?>

        <?php if (!empty($errores)): ?>

            <div class="errores-formulario">

                <ul>

                    <?php foreach ($errores as $error): ?>

                        <li><?= $error ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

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

        </form>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>