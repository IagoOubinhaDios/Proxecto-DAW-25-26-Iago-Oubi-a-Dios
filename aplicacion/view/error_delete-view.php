<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Error al eliminar</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>

    <?php include "view/componentes/header.php"; ?>
    <h1>Error al eliminar</h1>

    <?php
    if (!empty($datos)) {

        foreach ($datos as $error) {

            echo "<p style='color:red;'>$error</p>";
        }
    }
    ?>

    <p>
        No se pudo completar la eliminación.
    </p>

    <p>
        <a href="javascript:history.back()">
            Volver atrás
        </a>
    </p>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>