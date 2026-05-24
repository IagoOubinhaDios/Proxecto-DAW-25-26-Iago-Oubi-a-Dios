<?php
$animal = $data['animal'];
$refugios = $data['refugios'];
$estados = $data['estados'];

$id_usuario = $_SESSION['usuario']['id'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Animal</title>
    <link rel="stylesheet" href="view/css/animal.css">
</head>

<body>

    <div class="animal">

        <!-- Cabecera -->
        <div class="cabecera2"></div>

        <div class="pawtners-furever">
            PawtnersFurever
        </div>

        <img class="fluent-animal-cat-28-regular" src="fluent-animal-cat-28-regular0.svg" />

        <img class="iconosmenu" src="iconosmenu0.svg" />

        <img class="maki-arrow" src="maki-arrow0.svg" />

        <!-- Imagen -->
        <img class="imagen-animal" src="<?= $animal->getFotografia() ? $animal->getFotografia() : 'default.png' ?>" />

        <!-- Formulario -->
        <form class="formulario-animal" method="POST" action="index.php?controller=AnimalController&action=update">

            <input type="hidden" name="id_animal" value="<?= $animal->getIdAnimal() ?>">

            <!-- Nombre -->
            <div class="titulo-animal">

                <label class="label-animal">
                    Nombre
                </label>

                <input type="text" name="nombre" value="<?= $animal->getNombre() ?>" class="input-titulo-animal">

            </div>

            <!-- Especie y raza -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Especie
                    </label>

                    <input type="text" name="especie" value="<?= $animal->getEspecie() ?>" placeholder="Especie"
                        class="input-animal">

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Raza
                    </label>

                    <input type="text" name="raza" value="<?= $animal->getRaza() ?>" placeholder="Raza"
                        class="input-animal">

                </div>

            </div>

            <!-- Sexo y edad -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Sexo
                    </label>

                    <input type="text" name="sexo" value="<?= $animal->getSexo() ?>" placeholder="Sexo"
                        class="input-animal">

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Edad
                    </label>

                    <input type="number" name="edad" value="<?= $animal->getEdad() ?>" placeholder="Edad"
                        class="input-animal">

                </div>

            </div>

            <!-- Peso y tamaño -->
            <div class="grupo-doble">

                <div class="campo-animal">

                    <label class="label-animal">
                        Peso
                    </label>

                    <input type="number" step="0.01" name="peso" value="<?= $animal->getPeso() ?>" placeholder="Peso"
                        class="input-animal">

                </div>

                <div class="campo-animal">

                    <label class="label-animal">
                        Tamaño
                    </label>

                    <input type="number" step="0.01" name="tamano" value="<?= $animal->getTamano() ?>"
                        placeholder="Tamaño" class="input-animal">

                </div>

            </div>

            <!-- Estado -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Estado
                </label>

                <select name="id_estado" class="input-animal">

                    <?php foreach ($estados as $estado): ?>

                        <option value="<?= $estado->getIdEstado() ?>" <?= ($estado->getIdEstado() == $animal->getIdEstado()) ? 'selected' : '' ?>>

                            <?= $estado->getNombre() ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Fecha -->
            <div class="grupo-animal">

                <label class="label-animal">
                    Fecha de publicación
                </label>

                <input type="datetime-local" name="fecha_publicacion" class="input-animal"
                    value="<?= date('Y-m-d\TH:i', strtotime($animal->getFechaPublicacion())) ?>">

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

                <select name="id_refugio" class="input-animal">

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

                <textarea name="descripcion" class="textarea-animal"
                    placeholder="Descripción del animal"><?= $animal->getDescripcion() ?></textarea>

            </div>

            <!-- Botón -->
            <div class="contenedor-boton">

                <button type="submit" class="boton-animal">

                    Modificar

                </button>

            </div>

        </form>

        <!-- Botón comentarios -->
        <a class="boton-secundario"
            href="index.php?controller=ComentarioController&action=index&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

            Ver comentarios

        </a>

        <!-- Botón adoptar -->
        <a class="boton-secundario"
            href="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?= $id_usuario ?>">

            Adoptar

        </a>

        <!-- Botón volver -->
        <a class="boton-secundario" href="index.php?controller=AnimalController&action=index">

            Volver

        </a>

        <!-- Footer -->
        <img class="pie2" src="pie1.svg" />

        <img class="logos-twitter" src="logos-twitter0.svg" />

        <div class="mingcute-facebook-line">

            <img class="group" src="group0.svg" />

        </div>

        <img class="ic-outline-email" src="ic-outline-email0.svg" />

        <img class="unsplash-7-tu-5-jj-aw-py-u" src="unsplash-7-tu-5-jj-aw-py-u0.png" />

    </div>

</body>

</html>