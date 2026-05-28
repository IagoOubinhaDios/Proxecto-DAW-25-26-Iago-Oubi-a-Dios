<?php
use model\FavoritoModel;

$animal = $data['animal'];
$refugios = $data['refugios'];
$estados = $data['estados'];
$enfermedades = $data['enfermedades'];
$enfermedades_animal = $data['enfermedades_animal'];

$id_usuario = $_SESSION['usuario']['id'];

$esFavorito = FavoritoModel::existe(
    $id_usuario,
    $animal->getIdAnimal()
);

$permisoModificar =
    $_SESSION['usuario']['tipo'] == 2 ||
    (
        $_SESSION['usuario']['tipo'] == 3 &&
        $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()
    );
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Animal</title>

    <link rel="stylesheet" href="view/css/animal.css?v=<?= time() ?>">

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="animal">

        <!-- IMAGEN -->

        <img class="imagen-animal" src="<?= $animal->getFotografia()
            ? 'uploads/' . $animal->getFotografia()
            : 'uploads/default.png' ?>">


        <!-- FORMULARIO -->

        <form class="formulario-animal" method="POST" action="index.php?controller=AnimalController&action=update"
            enctype="multipart/form-data">

            <input type="hidden" name="id_animal" value="<?= $animal->getIdAnimal() ?>">

            <!-- NOMBRE -->

            <div class="titulo-animal">

                <input type="text" name="nombre" value="<?= $animal->getNombre() ?>" class="input-titulo-animal"
                    <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <!-- ESPECIE Y RAZA -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Especie
                    </label>

                    <input type="text" name="especie" value="<?= $animal->getEspecie() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Raza
                    </label>

                    <input type="text" name="raza" value="<?= $animal->getRaza() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- SEXO Y EDAD -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Sexo
                    </label>

                    <input type="text" name="sexo" value="<?= $animal->getSexo() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Edad
                    </label>

                    <input type="number" min="0" name="edad" value="<?= $animal->getEdad() ?>" class="input-animal"
                        <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- PESO Y TAMAÑO -->

            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Peso
                    </label>

                    <input type="number" step="0.01" min="0" name="peso" value="<?= $animal->getPeso() ?>"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Tamaño
                    </label>

                    <input type="number" step="0.01" min="0" name="tamano" value="<?= $animal->getTamano() ?>"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- ESTADO -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Estado
                </label>

                <select name="id_estado" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>" <?= $estado->getIdEstado() == $animal->getIdEstado() ? 'selected' : '' ?>>
                            <?= $estado->getNombre() ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- ENFERMEDADES -->

            <!-- ENFERMEDADES -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Enfermedades
                </label>

                <div class="lista-enfermedades">

                    <?php if (!empty($enfermedades_animal)): ?>

                        <?php foreach ($enfermedades_animal as $enfermedadAnimal): ?>

                            <?php foreach ($enfermedades as $enfermedad): ?>

                                <?php if (
                                    $enfermedadAnimal->getIdEnfermedad()
                                    == $enfermedad->getIdEnfermedad()
                                ): ?>

                                    <div class="enfermedad-item">

                                        <?= $enfermedad->getNombre() ?>

                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="enfermedad-item">

                            Sin enfermedades

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <!-- FOTOGRAFIA -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Fotografía
                </label>

                <input type="file" name="fotografia" accept="image/*" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <!-- REFUGIO -->

            <div class="grupo-animal">

                <label class="label-animal">
                    Refugio
                </label>

                <select name="id_refugio" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($refugios as $refugio): ?>

                        <option value="<?= $refugio->getIdRefugio() ?>" <?= $refugio->getIdRefugio() == $animal->getIdRefugio() ? 'selected' : '' ?>>
                            <?= $refugio->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- DESCRIPCION -->

            <div class="titulo-descripcion">
                Descripción
            </div>

            <div class="grupo-descripcion">

                <textarea name="descripcion" class="textarea-animal" <?= $permisoModificar ? 'disabled' : '' ?>><?= $animal->getDescripcion() ?></textarea>

            </div>

            <?php if (!$permisoModificar): ?>

                <div class="contenedor-boton">

                    <button type="submit" class="boton-animal">
                        Modificar
                    </button>

                </div>

            <?php endif; ?>

        </form>

        <!-- BOTÓN COMENTARIOS -->

        <a class="boton-secundario"
            href="index.php?controller=ComentarioController&action=index&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">
            Ver comentarios
        </a>

        <!-- BOTÓN ADOPTAR -->

        <?php if ($_SESSION['usuario']['tipo'] !== 3 && $animal->getIdEstado() !== 3): ?>

            <a class="boton-secundario"
                href="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">
                Adoptar
            </a>

        <?php endif; ?>

        <!-- VER ADOPCIONES -->

        <?php if ($_SESSION['usuario']['tipo'] == 3 && $_SESSION['usuario']['id_refugio'] == $animal->getIdRefugio()): ?>
            <a class="boton-secundario"
                href="index.php?controller=AdopcionController&action=listarAdopcionesAnimal&id_animal=<?= $animal->getIdAnimal() ?>">
                Ver adopciones

            </a>

            <a class="boton-secundario"
                href="index.php?controller=AnimalEnfermedadController&action=index&id_animal=<?= $animal->getIdAnimal() ?>">
                Ver enfermedades
            </a>
        <?php endif; ?>

        <!-- FAVORITOS -->

        <?php if ($_SESSION['usuario']['tipo'] !== 3): ?>

            <?php if (!$esFavorito): ?>

                <a class="boton-secundario"
                    href="index.php?controller=FavoritoController&action=addFavorito&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>&fecha=<?= date('Y-m-d H:i:s') ?>">
                    Añadir a favoritos
                </a>

            <?php else: ?>

                <a class="boton-secundario"
                    href="index.php?controller=FavoritoController&action=deleteFavorito&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">
                    Quitar de favoritos
                </a>

            <?php endif; ?>

        <?php endif; ?>

        <!-- VOLVER -->

        <a class="boton-secundario" href="index.php?controller=AnimalController&action=index">
            Volver
        </a>

        <?php if ($_SESSION['usuario']['tipo'] == 1): ?>
            <a class="boton-secundario"
                href="index.php?controller=AnimalController&action=deleteAnimal&id=<?= $animal->getIdAnimal() ?>">
                Borrar animal
            </a>
        <?php endif; ?>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>