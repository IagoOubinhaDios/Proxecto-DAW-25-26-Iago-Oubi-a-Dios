<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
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
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>ADOPCIONES</h1>

    <?php include "view/componentes/informacion.php"; ?>

    <main class="listado-de-adopciones">

        <div class="adopciones-grid">

            <?php foreach ($adopciones as $row): ?>

                <div class="adopcion" onclick="window.location.href='/adopciones/<?= $row['id_adopcion'] ?>'">

                    <div class="fotos">

                        <img class="unsplash-2-l-0-cw-tpc-ch-i" src="/uploads/<?= htmlspecialchars(
                            $row['fotografia'] ?? 'LogoPawtnersFurever2.png'
                        ) ?>" alt="Fotografía del animal"
                            onerror="this.onerror=null;this.src='/uploads/LogoPawtnersFurever2.png';">

                    </div>

                    <div class="nombre">
                        <?= $row['animal_nombre'] ?>
                    </div>

                    <div class="raza-subraza">
                        <?= $row['especie'] ?>
                        -
                        <?= $row['raza'] ?>
                    </div>

                    <div class="adoptante">
                        <?= $row['nombre'] ?>
                        <?= $row['apellidos'] ?>
                    </div>

                    <div class="estado-adopcion estado-<?= $row['id_estado'] ?>">
                        Estado:
                        <?= htmlspecialchars($row['estado_nombre']) ?>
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