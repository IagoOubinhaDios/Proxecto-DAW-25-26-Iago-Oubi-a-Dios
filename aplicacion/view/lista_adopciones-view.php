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

            <?php if (empty($adopciones)): ?>

                <p class="sin-resultados">

                    No hay solicitudes de adopción registradas

                </p>

            <?php endif; ?>

            <?php foreach ($adopciones as $row): ?>

                <div class="adopcion" onclick="window.location.href='/adopciones/<?= (int) $row['id_adopcion'] ?>'">

                    <div class="fotos">
                        <img class="imagen-animal" src="<?= htmlspecialchars(
                            '/uploads/' .$row['fotografia'] ?? '/view/img/LogoPawtnersFurever2.png'
                        ) ?>" alt="Fotografía del animal" onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png';">
                    </div>

                    <div class="nombre">
                        <?= htmlspecialchars($row['animal_nombre']) ?>
                    </div>

                    <div class="raza-subraza">
                        <?= htmlspecialchars($row['especie']) ?>
                        -
                        <?= htmlspecialchars($row['raza']) ?>
                    </div>

                    <div class="adoptante">
                        <span>Adoptante:</span>
                        <?= htmlspecialchars($row['nombre']) ?>     <?= htmlspecialchars($row['apellidos']) ?>
                    </div>

                    <div class="estado-adopcion estado-<?= (int) $row['id_estado'] ?>">
                        Estado:
                        <?= isset($row['estado_nombre']) ? htmlspecialchars($row['estado_nombre']) : 'Ver detalles' ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="enlaces">
            <p>
                <a class="boton-secundario" href="/animales">Volver</a>
            </p>
        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>