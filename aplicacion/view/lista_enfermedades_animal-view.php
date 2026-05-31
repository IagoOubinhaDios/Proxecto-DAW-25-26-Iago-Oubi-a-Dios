<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] == 2) {
    header("Location: /animales");
    exit();
}
$animal = $data['animal'];
$enfermedades = $data['enfermedades']
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Enfermedades del animal

    </title>

    <link rel="stylesheet" href="/view/css/lista_enfermedades_animal.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"></body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <?php include "view/componentes/informacion.php"; ?>

    <h1>

        Enfermedades de <?= $animal->getNombre() ?>

    </h1>

    <main class="listado-de-enfermedades">

        <div class="enfermedades-grid">

            <?php if (empty($enfermedades)): ?>

                <div class="sin-resultados">

                    <?= $animal->getNombre() ?> no tiene enfermedades registradas ahora mismo

                </div>

            <?php else: ?>

                <?php foreach ($enfermedades as $row): ?>

                    <div class="enfermedad-card">

                        <div class="nombre">

                            <?= htmlspecialchars(
                                $row->getNombre()
                            ) ?>

                        </div>

                        <div class="descripcion">

                            <?= htmlspecialchars(
                                $row->getDescripcion()
                            ) ?>

                        </div>

                        <div class="tratamiento">

                            <strong>Tratamiento:</strong>

                            <?php
                            $tratamiento = trim(
                                $row->getTratamiento() ?? ''
                            );
                            ?>

                            <?= $tratamiento !== ''
                                ? htmlspecialchars($tratamiento)
                                : 'Sin tratamiento'
                                ?>

                        </div>

                        <div class="contagiosa">

                            <strong>Contagiosa:</strong>

                            <?= $row->isContagiosa()
                                ? 'Sí'
                                : 'No' ?>

                        </div>

                        <form method="POST"
                            action="/animales/<?= $animal->getIdAnimal() ?>/enfermedades/<?= $row->getIdEnfermedad() ?>"
                            onsubmit="return confirm('¿Quitar enfermedad?')">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="boton-eliminar">
                                Quitar
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="enlaces">

            <a class="boton-secundario" href="/animales/<?= $animal->getIdAnimal() ?>/enfermedades/add">

                Añadir enfermedad

            </a>

            <a href="/animales/<?= $animal->getIdAnimal() ?>">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>