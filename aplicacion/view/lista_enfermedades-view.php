<?php

if (
    !isset($_SESSION['usuario']) ||
    $_SESSION['usuario']['tipo'] == 2
) {

    header("Location: /");

    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de enfermedades</title>

    <link rel="stylesheet" href="/view/css/lista_enfermedades.css">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>

        Listado de enfermedades

    </h1>

    <main class="listado-de-enfermedades">

        <!-- FILTROS -->
        <form method="GET" action="/enfermedades">

            <input type="hidden" name="controller" value="EnfermedadController">

            <input type="hidden" name="action" value="index">

            <!-- Nombre -->
            <input type="text" name="nombre" placeholder="Nombre">

            <!-- Tratamiento -->
            <input type="text" name="tratamiento" placeholder="Tratamiento">

            <!-- Contagiosa -->
            <select name="contagiosa">

                <option value="">
                    Todas
                </option>

                <option value="1">
                    Contagiosas
                </option>

                <option value="0">
                    No contagiosas
                </option>

            </select>

            <button type="submit">

                Filtrar

            </button>

        </form>

        <?php include "view/componentes/informacion.php"; ?>

        <!-- GRID -->
        <div class="enfermedades-grid">

            <?php if (empty($data)): ?>

                <div class="sin-resultados">

                    No hay enfermedades con esos filtros

                </div>

            <?php else: ?>

                <?php foreach ($data as $row): ?>

                    <div class="enfermedad-card" onclick="window.location.href='/enfermedades/<?= $row->getIdEnfermedad() ?>'">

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

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- ENLACES -->
        <div class="enlaces">

            <p>

                <a href="/enfermedades/add">
                    Añadir enfermedad
                </a>

            </p>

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