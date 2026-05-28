
<?php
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

    <link rel="stylesheet" href="view/css/lista_enfermedades_animal.css?v=<?= time() ?>">

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>

        Enfermedades del animal

    </h1>

    <main class="listado-de-enfermedades">

        <div class="enfermedades-grid">

            <?php if (empty($enfermedades)): ?>

                <div class="sin-resultados">

                    Este animal no tiene enfermedades registradas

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

                        <a href="index.php?controller=AnimalEnfermedadController&action=delete&id_animal=<?= $data['id_animal'] ?>&id_enfermedad=<?= $row->getIdEnfermedad() ?>">
                            Quitar
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="enlaces">

            <a class="boton-secundario"
                href="index.php?controller=AnimalEnfermedadController&action=add&id_animal=<?= $_GET['id_animal'] ?>">

                Añadir enfermedad

            </a>

            <a href="javascript:history.back()">

                Volver

            </a>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>