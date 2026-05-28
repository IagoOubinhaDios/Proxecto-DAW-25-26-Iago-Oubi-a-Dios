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
    <link rel="stylesheet" href="view/css/layout.css?v=" <?= time() ?>>
</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-enfermedad">

        <h1 class="titulo-enfermedad">
            Añadir enfermedad
        </h1>

        <form method="POST" action="index.php?controller=AnimalEnfermedadController&action=add">

            <input type="hidden" name="id_animal" value="<?= $idAnimal ?>">

            <select name="id_enfermedad">

                <?php foreach ($enfermedades as $e): ?>

                    <option value="<?= $e->getIdEnfermedad() ?>">

                        <?= $e->getNombre() ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <input type="text" name="estado" placeholder="Estado">

            <textarea name="observaciones" placeholder="Observaciones"></textarea>

            <button type="submit">

                Añadir

            </button>

        </form>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>