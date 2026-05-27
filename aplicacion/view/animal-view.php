<?php
use model\FavoritoModel;

$animal = $data['animal'];
$refugios = $data['refugios'];
$estados = $data['estados'];
$id_usuario = $_SESSION['usuario']['id'];
$esFavorito = FavoritoModel::existe($id_usuario, $animal->getIdAnimal());
$permisoModificar = ($_SESSION['usuario']['tipo'] == 2 ||
    ($_SESSION['usuario']['tipo'] == 3 && $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()));
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Animal</title>
    <link rel="stylesheet" href="view/css/animal.css?v=<?= time() ?>">
    <link rel="stylesheet" href="view/css/layout.css?v=" <?= time() ?>>
</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="animal">

        <!-- Imagen -->
        <img class="imagen-animal" src="<?= $animal->getFotografia() ? $animal->getFotografia() : 'default.png' ?>" />

        <!-- Formulario -->
        <form class="formulario-animal" method="POST" action="index.php?controller=AnimalController&action=update">

            <input type="hidden" name="id_animal" value="<?= $animal->getIdAnimal() ?>">

            <!-- Nombre -->
            <div class="titulo-animal">

                <input type="text" name="nombre" value="<?= $animal->getNombre() ?>" class="input-titulo-animal"
                    <?= $permisoModificar ? 'disabled' : '' ?>>

            </div>

            <!-- Especie y raza -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Especie
                    </label>

                    <input type="text" name="especie" value="<?= $animal->getEspecie() ?>" placeholder="Especie"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Raza
                    </label>

                    <input type="text" name="raza" value="<?= $animal->getRaza() ?>" placeholder="Raza"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- Sexo y edad -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Sexo
                    </label>

                    <input type="text" name="sexo" value="<?= $animal->getSexo() ?>" placeholder="Sexo"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Edad
                    </label>

                    <input type="number" min="0" name="edad" value="<?= $animal->getEdad() ?>" placeholder="Edad"
                        class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- Peso y tamaño -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Peso
                    </label>

                    <input type="number" step="0.01" min="0" name="peso" value="<?= $animal->getPeso() ?>"
                        placeholder="Peso" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Tamaño
                    </label>

                    <input type="number" step="0.01" min="0" name="tamano" value="<?= $animal->getTamano() ?>"
                        placeholder="Tamaño" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                </div>

            </div>

            <!-- Estado -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Estado
                </label>

                <select name="id_estado" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>" <?= ($estado->getIdEstado() == $animal->getIdEstado()) ? 'selected' : '' ?>>

                            <?= $estado->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <h3>Añadir select multiple de enfermedades y insertar fotografias (para animales, usuarios y refugios)</h3>

            <!-- Fotografía -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Fotografía
                </label>

                <input type="text" name="fotografia" value="<?= $animal->getFotografia() ?>" placeholder="Fotografía"
                    class="input-animal">

            </div>

            <!-- Refugio -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Refugio
                </label>

                <select name="id_refugio" class="input-animal" <?= $permisoModificar ? 'disabled' : '' ?>>

                    <?php foreach ($refugios as $refugio): ?>

                        <option value="<?= $refugio->getIdRefugio() ?>"
                            <?= ($refugio->getIdRefugio() == $animal->getIdRefugio()) ? 'selected' : '' ?>>

                            <?= $refugio->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Descripción -->
            <div class="titulo-descripcion">
                Descripción
            </div>

            <div class="grupo-descripcion">

                <textarea name="descripcion" class="textarea-animal" placeholder="Descripción del animal"
                    <?= $permisoModificar ? 'disabled' : '' ?>><?= $animal->getDescripcion() ?></textarea>

            </div>

            <!-- Botón -->
            <?php if (!$permisoModificar): ?>
                <div class="contenedor-boton">

                    <button type="submit" class="boton-animal">

                        Modificar

                    </button>

                </div>
            <?php endif; ?>

        </form>

        <!-- Botón comentarios -->
        <a class="boton-secundario"
            href="index.php?controller=ComentarioController&action=index&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

            Ver comentarios

        </a>

        <!-- Botón adoptar -->
        <?php if ($_SESSION['usuario']['tipo'] !== 3 && $animal->getIdEstado() !== 3): ?>
            <a class="boton-secundario"
                href="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

                Adoptar

            </a>
        <?php endif; ?>

        <?php if ($_SESSION['usuario']['tipo'] == 3 && $_SESSION['usuario']['id_refugio'] == $animal->getIdRefugio()): ?>
            <a class="boton-secundario"
                href="index.php?controller=AdopcionController&action=listarAdopcionesAnimal&id_animal=<?= $animal->getIdAnimal() ?>">
                Ver adopciones
            </a>
        <?php endif; ?>


        <!-- Botón añadir favoritos -->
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

        <!-- Botón volver -->
        <a class="boton-secundario" href="javascript:history.back()">

            Volver

        </a>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>