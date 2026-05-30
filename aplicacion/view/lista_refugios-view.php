<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Lista refugios</title>

    <link rel="stylesheet" href="/view/css/lista_refugios.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de refugios</h1>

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

                    <img src="/uploads/<?= $row->getFotografia() ?>">

                    <div>
                        <?= $row->getNombre() ?>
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

            <a href="/animales">
                Ver animales
            </a>

        </div>

    </div>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>