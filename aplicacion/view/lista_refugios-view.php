<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Lista refugios</title>

    <link rel="stylesheet" href="/view/css/lista_refugios.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    </body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>REFUGIOS</h1>

    <div class="listado-de-refugios">

        <!-- FILTROS -->

        <form method="GET" action="/refugios">

            <input type="text" name="nombre" placeholder="Nombre">

            <input type="text" name="ciudad" placeholder="Ciudad">

            <input type="text" name="provincia" placeholder="Provincia">

            <input type="text" name="comunidad" placeholder="Comunidad">

            <button type="submit">
                Filtrar
            </button>

        </form>

        <?php include "view/componentes/informacion.php"; ?>

        <!-- GRID -->

        <div class="refugios-grid">

            <?php foreach ($data['refugios'] as $row): ?>

                <div class="refugio-card" onclick="window.location.href='/refugios/<?= $row->getIdRefugio() ?>'">

                    <div class="foto-refugio">

                        <img class="imagen-refugio"
                            src="/uploads/<?= $row->getFotografia() ?: 'Refugio.png' ?>"
                            alt="<?= htmlspecialchars($row->getNombre()) ?>"
                            onerror="this.src='/uploads/Refugio.png'">

                    </div>

                    <div class="nombre">
                        <?= htmlspecialchars($row->getNombre()) ?>
                    </div>

                    <div class="ciudad-provincia">
                        <?= htmlspecialchars($row->getCiudad()) ?>
                        (<?= htmlspecialchars($row->getProvincia()) ?>)
                    </div>

                    <div class="comunidad">
                        <?= htmlspecialchars($row->getComunidad()) ?>
                    </div>

                    <div class="telefono">
                        <?= htmlspecialchars($row->getTelefono() ?: 'No disponible') ?>
                    </div>

                    <div class="email">
                        <?= htmlspecialchars($row->getEmail()) ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- ENLACES -->

        <div class="enlaces">

            <?php if ($_SESSION['usuario']['tipo'] === 1): ?>

                <a href="/refugios/add">
                    Añadir refugio
                </a>

            <?php endif; ?>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>