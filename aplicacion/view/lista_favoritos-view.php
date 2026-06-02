<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 3) {
    header("Location: /animales");
    exit();
}
$animales = $data['animales'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Favoritos</title>

    <link rel="stylesheet" href="/view/css/lista_favoritos.css?v=<?= time() ?>">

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

    <main class="listado-de-animales">

        <h1>MIS FAVORITOS</h1>

        <?php include "view/componentes/informacion.php"; ?>

        <div class="animales-grid">

            <?php if (empty($animales)): ?>

                <p>
                    No tienes animales favoritos todavía.
                </p>

            <?php else: ?>

                <?php foreach ($animales as $row): ?>

                    <div class="animales" onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>'">

                        <div class="fotos">

                            <img class="unsplash-2-l-0-cw-tpc-ch-i" src="<?= htmlspecialchars(
                                '/uploads/' . $row->getFotografia() ?? '/view/img/LogoPawtnersFurever2.png'
                            ) ?>" alt="Fotografía del animal"
                                onerror="this.onerror=null;this.src='/view/img/LogoPawtnersFurever2.png';">

                        </div>

                        <div class="nombre">
                            <?= $row->getNombre() ?>
                        </div>

                        <div class="raza-subraza">
                            <?= $row->getEspecie() ?>
                            -
                            <?= $row->getRaza() ?>
                        </div>

                        <div class="edad">
                            Edad:
                            <?= $row->getEdad() ?>
                            años
                        </div>

                        <div class="sexo">
                            Sexo:
                            <?= $row->getSexo() ?>
                        </div>

                        <form method="POST" action="/animales/<?= $row->getIdAnimal() ?>/favorito"
                            onclick="event.stopPropagation();" onsubmit="return confirm('¿Quitar de favoritos?')">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="boton-eliminar">
                                Quitar
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>