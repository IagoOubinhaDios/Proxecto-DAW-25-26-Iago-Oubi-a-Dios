<?php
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

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="listado-de-animales">

        <h1>Mis animales favoritos</h1>

        <div class="animales-grid">

            <?php if (empty($animales)): ?>

                <p>
                    No tienes animales favoritos todavía.
                </p>

            <?php else: ?>

                <?php foreach ($animales as $row): ?>

                    <div class="animales" onclick="window.location.href='/animales/<?= $row->getIdAnimal() ?>'">

                        <div class="fotos">

                            <?php if ($row->getFotografia()): ?>

                                <img class="unsplash-2-l-0-cw-tpc-ch-i" src="/uploads/<?= $row->getFotografia() ?>"
                                    alt="<?= $row->getNombre() ?>">

                            <?php else: ?>

                                <img class="unsplash-2-l-0-cw-tpc-ch-i" src="/default.png" alt="Sin imagen">

                            <?php endif; ?>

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

                            <button type="submit">
                                Quitar
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="enlaces">

            <p>

                <a href="javascript:history.back()">
                    Volver
                </a>

            </p>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>