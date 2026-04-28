<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva enfermedad</title>
</head>
<body>

<h1>Añadir enfermedad</h1>

<form method="POST" action="index.php?controller=EnfermedadController&action=addEnfermedad">

    <p>Nombre: <input type="text" name="nombre"></p>

    <p>Descripción:</p>
    <textarea name="descripcion"></textarea>

    <p>Tratamiento:</p>
    <textarea name="tratamiento"></textarea>

    <p>Contagiosa:
        <select name="contagiosa">
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>
    </p>

    <button type="submit">Enviar</button>
</form>

<?php
if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

</body>
</html>