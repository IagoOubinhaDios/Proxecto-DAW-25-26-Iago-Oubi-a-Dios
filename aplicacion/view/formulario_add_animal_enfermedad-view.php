<?php

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}

$enfermedades =
    $data['enfermedades'] ?? [];

$errores =
    $data['errores'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Añadir enfermedad
    </title>

    <link rel="stylesheet" href="/view/css/add_enfermedad_animal.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="listado-de-enfermedades">

        <h1>

            Añadir enfermedad al animal

        </h1>

        <form method="POST" action="/animales/<?= $data['id_animal'] ?>/enfermedades"
            class="formulario-animal-enfermedad">

            <?php include "view/componentes/informacion.php"; ?>

            <?php if (!empty($errores)): ?>

                <div class="errores-formulario">

                    <ul>

                        <?php foreach ($errores as $error): ?>

                            <li>

                                <?= $error ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

            <!-- ENFERMEDAD -->

            <div class="grupo-formulario">

                <label>

                    Enfermedad

                </label>

                <select name="id_enfermedad" class="select-formulario">

                    <?php foreach ($enfermedades as $enfermedad): ?>

                        <option value="<?= $enfermedad->getIdEnfermedad() ?>">

                            <?= htmlspecialchars(
                                $enfermedad->getNombre()
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- ESTADO -->

            <div class="grupo-formulario">

                <label>

                    Estado

                </label>

                <input type="text" name="estado" class="input-formulario">

            </div>

            <!-- OBSERVACIONES -->

            <div class="grupo-formulario">

                <label>

                    Observaciones

                </label>

                <textarea name="observaciones" class="textarea-formulario"></textarea>

            </div>

            <button type="submit" class="boton-formulario">

                Añadir enfermedad

            </button>

            <div class="enlaces-formulario">

                <a href="/animales/<?= $data['id_animal'] ?>/enfermedades">

                    Volver

                </a>

            </div>

        </form>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>