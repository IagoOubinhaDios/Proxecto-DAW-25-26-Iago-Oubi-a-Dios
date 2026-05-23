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
</head>

<body>

    <h1>Animal</h1>

    <form method="POST" action="index.php?controller=AnimalController&action=update">

        <input type="hidden" name="id_animal" value="<?= $animal->getIdAnimal() ?>">

        <p>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="<?= $animal->getNombre() ?>">
        </p>

        <p>
            <label>Especie:</label><br>
            <input type="text" name="especie" value="<?= $animal->getEspecie() ?>">
        </p>

        <p>
            <label>Raza:</label><br>
            <input type="text" name="raza" value="<?= $animal->getRaza() ?>">
        </p>

        <p>
            <label>Sexo:</label><br>
            <input type="text" name="sexo" value="<?= $animal->getSexo() ?>">
        </p>

        <p>
            <label>Edad:</label><br>
            <input type="number" name="edad" value="<?= $animal->getEdad() ?>">
        </p>

        <p>
            <label>Tamaño:</label><br>
            <input type="number" step="0.01" name="tamano" value="<?= $animal->getTamano() ?>">
        </p>

        <p>
            <label>Peso:</label><br>
            <input type="number" step="0.01" name="peso" value="<?= $animal->getPeso() ?>">
        </p>

        <p>
            <label>Descripción:</label><br>
            <textarea name="descripcion"><?= $animal->getDescripcion() ?></textarea>
        </p>

        <p>
            <label>Estado:</label><br>

            <select name="id_estado">

                <?php foreach ($estados as $estado): ?>
                    <option value="<?= $estado->getIdEstado() ?>" <?= ($estado->getIdEstado() == $animal->getIdEstado()) ? 'selected' : '' ?>>

                        <?= $estado->getNombre() ?>

                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Fecha publicación:</label><br>
            <input type="datetime-local" name="fecha_publicacion"
                value="<?= date('Y-m-d\TH:i', strtotime($animal->getFechaPublicacion())) ?>">
        </p>

        <p>
            <label>Fotografía (URL):</label><br>
            <input type="text" name="fotografia" value="<?= $animal->getFotografia() ?>">
        </p>

        <p>
            <label>Refugio:</label><br>

            <select name="id_refugio">

                <?php foreach ($refugios as $refugio): ?>
                    <option value="<?= $refugio->getIdRefugio() ?>" <?= ($refugio->getIdRefugio() == $animal->getIdRefugio()) ? 'selected' : '' ?>>

                        <?= $refugio->getNombre() ?>

                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <button type="submit">Modificar</button>

    </form>

    <p>
        <a href="index.php?controller=ComentarioController&action=addComentario&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?=$id_usuario?>">Añadir comentario</a>
    </p>

    <p>
        <a href="index.php?controller=AdopcionController&action=addAdopcion&id_animal=<?= $animal->getIdAnimal() ?>&id_usuario=<?=$id_usuario?>">Adoptar</a>
    </p>

    <p>
        <a href="index.php?controller=AnimalController&action=index">Volver</a>
    </p>

</body>

</html>