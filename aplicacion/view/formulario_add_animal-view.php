<?php
$refugios = $data['refugios'];
$estados = $data['estados'];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Nuevo animal</title>

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Añadir animal</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <form method="POST" enctype="multipart/form-data" action="/animales">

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
            <select name="sexo" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>
                <option value="Macho">
                    Macho
                </option>
                <option value="Hembra">
                    Hembra
                </option>
            </select>
        </p>

        <p>
            Edad:
            <input type="number" name="edad" min="0">
        </p>

        <p>
            Tamaño (en cm):
            <input type="number" step="0.01" min="0" name="tamano">
        </p>

        <p>
            Peso (en kg):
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

            <label>Estado:</label>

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

        <?php else: ?>

            <input type="hidden" name="id_refugio" value="<?= $_SESSION['usuario']['id_refugio'] ?>">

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

    <a href="/animales">
        Volver
    </a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>