<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /");
    exit();
}
$adopciones = $data['adopciones'];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de adopciones</title>

    <link rel="stylesheet" href="/view/css/lista_adopciones.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de adopciones</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <main class="listado-de-adopciones">

        <div class="adopciones-grid">

            <?php foreach ($adopciones as $row): ?>

                <div class="adopcion" onclick="window.location.href='/adopciones/<?= $row['id_adopcion'] ?>'">

                    <div class="fotos">

                        <img class="imagen-animal" src="/uploads/<?= $row['fotografia'] ?>" alt="<?= $row['animal_nombre'] ?>">

                    </div>

                    <div class="nombre">
                        <?= $row['animal_nombre'] ?>
                    </div>

                    <div class="raza-subraza">
                        <?= $row['especie'] ?>
                        -
                        <?= $row['raza'] ?>
                    </div>

                    <div class="edad">
                        Edad:
                        <?= $row['edad'] ?> años
                    </div>

                    <div class="sexo">
                        Sexo:
                        <?= $row['sexo'] ?>
                    </div>

                    <div class="fecha-adopcion">
                        Fecha:
                        <?= $row['fecha'] ?>
                    </div>

                    <div class="adoptante">
                        <?= $row['nombre'] ?>
                        <?= $row['apellidos'] ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="enlaces">

            <p>

                <a href="/animales">

                    Volver

                </a>

            </p>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>