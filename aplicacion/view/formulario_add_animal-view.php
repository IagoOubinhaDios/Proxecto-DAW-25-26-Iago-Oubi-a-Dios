<?php
$refugios = $data['refugios'];
$estados = $data['estados'];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo animal</title>

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Añadir animal</h1>

    <form method="POST" enctype="multipart/form-data"
        action="index.php?controller=AnimalController&action=addAnimal<?php if (isset($_GET['id_refugio'])): ?>&id_refugio=<?= $_GET['id_refugio'] ?><?php endif; ?>">

        <p>
            Nombre:
            <input type="text" name="nombre">
        </p>

        <p>
            Especie:
            <input type="text" name="especie">
        </p>

        <p>
            Raza:
            <input type="text" name="raza">
        </p>

        <p>
            Sexo:
            <input type="text" name="sexo">
        </p>

        <p>
            Edad:
            <input type="number" name="edad" min="0">
        </p>

        <p>
            Tamaño:
            <input type="number" step="0.01" min="0" name="tamano">
        </p>

        <p>
            Peso:
            <input type="number" name="peso" step="0.01" min="0">
        </p>

        <p>
            Descripción:
            <input type="text" name="descripcion">
        </p>

        <!-- FOTO -->

        <p>

            Fotografía:

            <input type="file" name="fotografia" accept="image/*">

        </p>

        <!-- ESTADO -->

        <p>

            <label>Estado:</label><br>

            <select name="id_estado">

                <?php foreach ($estados as $estado): ?>

                    <option value="<?= $estado->getIdEstado() ?>">

                        <?= $estado->getNombre() ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </p>

        <!-- REFUGIO -->

        <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

            <p>

                <label>Refugio:</label><br>

                <select name="id_refugio">

                    <?php foreach ($refugios as $refugio): ?>

                        <option value="<?= $refugio->getIdRefugio() ?>">

                            <?= $refugio->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </p>

        <?php endif; ?>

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

    <a href="index.php?controller=AnimalEnfermedadController&action=show">

        Volver

    </a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>