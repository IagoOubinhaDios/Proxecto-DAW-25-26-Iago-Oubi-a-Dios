<?php
$animal = $data['animal'];
$refugios = $data['refugios'];
$estados = $data['estados'];

$id_usuario = $_SESSION['usuario']['id'];
$permisoModificar = $_SESSION['usuario']['tipo'] == 2 ? 'disabled' : '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Animal</title>
    <link rel="stylesheet" href="view/css/animal.css?v=<?= time() ?>">
    <link rel="stylesheet" href="view/css/layout.css">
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
                    <?= $permisoModificar ?>>

            </div>

            <!-- Especie y raza -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Especie
                    </label>

                    <input type="text" name="especie" value="<?= $animal->getEspecie() ?>" placeholder="Especie"
                        class="input-animal" <?= $permisoModificar ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Raza
                    </label>

                    <input type="text" name="raza" value="<?= $animal->getRaza() ?>" placeholder="Raza"
                        class="input-animal" <?= $permisoModificar ?>>

                </div>

            </div>

            <!-- Sexo y edad -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Sexo
                    </label>

                    <input type="text" name="sexo" value="<?= $animal->getSexo() ?>" placeholder="Sexo"
                        class="input-animal" <?= $permisoModificar ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Edad
                    </label>

                    <input type="number" min="0" name="edad" value="<?= $animal->getEdad() ?>" placeholder="Edad"
                        class="input-animal" <?= $permisoModificar ?>>

                </div>

            </div>

            <!-- Peso y tamaño -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Peso
                    </label>

                    <input type="number" step="0.01" min="0" name="peso" value="<?= $animal->getPeso() ?>"
                        placeholder="Peso" class="input-animal" <?= $permisoModificar ?>>

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Tamaño
                    </label>

                    <input type="number" step="0.01" min="0" name="tamano" value="<?= $animal->getTamano() ?>"
                        placeholder="Tamaño" class="input-animal" <?= $permisoModificar ?>>

                </div>

            </div>

            <!-- Estado -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Estado
                </label>

                <select name="id_estado" class="input-animal" <?= $permisoModificar ?>>

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>" <?= ($estado->getIdEstado() == $animal->getIdEstado()) ? 'selected' : '' ?>>

                            <?= $estado->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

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

                <select name="id_refugio" class="input-animal" <?= $permisoModificar ?>>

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
                    <?= $permisoModificar ?>><?= $animal->getDescripcion() ?></textarea>

            </div>

            <!-- Botón -->
            <?php if ($_SESSION['usuario']['tipo'] !== 2): ?>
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

        <!-- Botón volver -->
        <a class="boton-secundario"
            href="index.php?controller=AnimalController&action=index<?php if ($_SESSION['usuario']['id_refugio'] !== null): ?>&id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?><?php endif; ?>">

            Volver

        </a>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>