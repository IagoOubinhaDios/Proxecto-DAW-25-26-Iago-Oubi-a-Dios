<?php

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

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>

        Añadir enfermedad al animal

    </h1>

    <form method="POST">

        <!-- ENFERMEDAD -->

        <p>

            <label>
                Enfermedad
            </label>

            <br>

            <select name="id_enfermedad">

                <?php foreach ($enfermedades as $enfermedad): ?>

                    <option value="<?= $enfermedad->getIdEnfermedad() ?>">

                        <?= htmlspecialchars(
                            $enfermedad->getNombre()
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </p>

        <!-- FECHA -->

        <!-- <p>

            <label>
                Fecha diagnóstico
            </label>

            <br>

            <input type="date" name="fecha_diagnostico">

        </p> -->

        <!-- ESTADO -->

        <p>

            <label>
                Estado
            </label>

            <br>

            <input type="text" name="estado">

        </p>

        <!-- OBSERVACIONES -->

        <p>

            <label>
                Observaciones
            </label>

            <br>

            <textarea name="observaciones"></textarea>

        </p>

        <button type="submit">

            Añadir enfermedad

        </button>

    </form>

    <?php if (!empty($errores)): ?>

        <?php foreach ($errores as $error): ?>

            <p style="color:red;">

                <?= $error ?>

            </p>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="javascript:history.back()">

        Volver

    </a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>