<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>
        Nuevo refugio
    </title>

    <link rel="stylesheet" href="view/css/add_refugio.css">

    <link rel="stylesheet" href="view/css/layout.css?v=<?= time() ?>">

</head>

<body>

<?php include "view/componentes/header.php"; ?>

<h1>
    Añadir refugio
</h1>

<form
    method="POST"
    action="index.php?controller=RefugioController&action=addRefugio"
    enctype="multipart/form-data"
>

    <p>

        Nombre:

        <input
            type="text"
            name="nombre"
        >

    </p>

    <p>

        Descripción:

        <input
            type="text"
            name="descripcion"
        >

    </p>

    <p>

        Email:

        <input
            type="email"
            name="email"
        >

    </p>

    <p>

        Teléfono:

        <input
            type="text"
            name="telefono"
        >

    </p>

    <p>

        Dirección:

        <input
            type="text"
            name="direccion"
        >

    </p>

    <p>

        Ciudad:

        <input
            type="text"
            name="ciudad"
        >

    </p>

    <p>

        Provincia:

        <input
            type="text"
            name="provincia"
        >

    </p>

    <p>

        Comunidad:

        <input
            type="text"
            name="comunidad"
        >

    </p>

    <!-- FOTO -->

    <p>

        Fotografía:

        <input
            type="file"
            name="fotografia"
            accept="image/*"
        >

    </p>

    <button type="submit">

        Enviar

    </button>

</form>

<?php
if (!empty($errores)) {

    foreach ($errores as $error) {

        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<a href="index.php?controller=RefugioController&action=index">

    Volver

</a>

<?php include "view/componentes/footer.php"; ?>

</body>
</html>