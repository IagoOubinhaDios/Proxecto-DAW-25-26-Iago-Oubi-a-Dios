
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo usuario</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Añadir usuario</h1>

    <form method="POST" action="index.php?controller=UsuarioController&action=addUsuario">

        <p>
            Nombre de usuario:
            <input type="text" name="nombre_usuario" required>
        </p>

        <p>
            Nombre:
            <input type="text" name="nombre">
        </p>

        <p>
            Apellidos:
            <input type="text" name="apellidos">
        </p>

        <p>
            Email:
            <input type="email" name="email" required>
        </p>

        <p>
            Contraseña:
            <input type="password" name="contrasena" required>
        </p>

        <p>
            Teléfono:
            <input type="text" name="telefono">
        </p>

        <p>
            Localización:
            <input type="text" name="localizacion">
        </p>

        <p>
            Tipo usuario:
            <input type="number" name="id_tipo" required>
        </p>

        <p>
            Estado:
            <input type="text" name="estado" required>
        </p>

        <p>
            Premium:
            <select name="premium">
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select>
        </p>

        <p>
            Refugio:

            <select name="id_refugio">

                <option value="">
                    Sin refugio
                </option>

                <?php foreach ($data['refugios'] as $refugio): ?>

                    <option value="<?= $refugio->getIdRefugio() ?>">

                        <?= $refugio->getNombre() ?>

                    </option>

                <?php endforeach; ?>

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

    <a href="javascript:history.back()">Volver</a>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>