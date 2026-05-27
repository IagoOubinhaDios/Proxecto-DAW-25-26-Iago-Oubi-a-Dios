<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva relación animal-enfermedad</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>
    <h1>Añadir relación animal-enfermedad</h1>

    <form method="POST" action="index.php?controller=AnimalEnfermedadController&action=addAnimalEnfermedad">

        <p>
            ID Animal:
            <input type="number" name="id_animal">
        </p>

        <p>
            ID Enfermedad:
            <input type="number" name="id_enfermedad">
        </p>

        <p>
            Fecha diagnóstico:
            <input type="date" name="fecha_diagnostico">
        </p>

        <p>
            Estado:
            <input type="text" name="estado">
        </p>

        <p>
            Observaciones:
            <textarea name="observaciones"></textarea>
        </p>

        <button type="submit">
            Enviar
        </button>

    </form>

    <?php
    if (!empty($errores)) {

        foreach ($errores as $error) {

            echo "<p style='color:red;'>$error</p>";
        }
    }
    ?>

     <a href="index.php?controller=AnimalController&action=index">Volver</a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>