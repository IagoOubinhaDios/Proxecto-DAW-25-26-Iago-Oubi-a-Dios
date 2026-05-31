<?php

$errores = $data['errores'] ?? [];
$refugios = $data['refugios'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Nuevo usuario

    </title>

    <link rel="stylesheet" href="/view/css/add_usuario.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <main class="contenedor-formulario-usuario">

        <h1>

            Crear usuario

        </h1>


        <div class="formulario-card">


            <?php include "view/componentes/informacion.php"; ?>

            <form method="POST" action="/usuarios" enctype="multipart/form-data" class="formulario-usuario">

                <!-- NOMBRE USUARIO -->

                <div class="grupo-formulario">

                    <label>

                        Nombre de usuario

                    </label>

                    <input type="text" name="nombre_usuario" required>

                </div>

                <!-- NOMBRE -->

                <div class="grupo-formulario">

                    <label>

                        Nombre

                    </label>

                    <input type="text" name="nombre">

                </div>

                <!-- APELLIDOS -->

                <div class="grupo-formulario">

                    <label>

                        Apellidos

                    </label>

                    <input type="text" name="apellidos">

                </div>

                <!-- EMAIL -->

                <div class="grupo-formulario">

                    <label>

                        Email

                    </label>

                    <input type="email" name="email" required>

                </div>

                <!-- CONTRASEÑA -->

                <div class="grupo-formulario">

                    <label>

                        Contraseña

                    </label>

                    <input type="password" name="contrasena" required>

                </div>

                <!-- TELEFONO -->

                <div class="grupo-formulario">

                    <label>

                        Teléfono

                    </label>

                    <input type="text" name="telefono">

                </div>

                <!-- LOCALIZACION -->

                <div class="grupo-formulario">

                    <label>

                        Localización

                    </label>

                    <input type="text" name="localizacion">

                </div>

                <!-- TIPO -->

                <div class="grupo-formulario">

                    <label>

                        Tipo de usuario

                    </label>

                    <select name="id_tipo" id="id_tipo" required>

                        <option value="2">

                            Usuario

                        </option>

                        <option value="1">

                            Administrador

                        </option>

                        <option value="3">

                            Refugio

                        </option>

                        <option value="4">

                            Refugio

                        </option>

                    </select>

                </div>

                <!-- ESTADO -->

                <!-- <div class="grupo-formulario">

                    <label>

                        Estado

                    </label>

                    <select name="estado" required>

                        <option value="activo">

                            Activo

                        </option>

                        <option value="inactivo">

                            Inactivo

                        </option>

                        <option value="bloqueado">

                            Bloqueado

                        </option>

                    </select>

                </div> -->

                <!-- PREMIUM -->

                <!-- <div class="grupo-formulario">

                    <label>

                        Premium

                    </label>

                    <select name="premium">

                        <option value="0">

                            No

                        </option>

                        <option value="1">

                            Sí

                        </option>

                    </select>

                </div> -->

                <!-- FOTO -->

                <div class="grupo-formulario">

                    <label>

                        Fotografía

                    </label>

                    <input type="file" name="fotografia" accept="image/*">

                </div>

                <!-- REFUGIO -->

                <div class="grupo-formulario" id="campo-refugio" style="display:none;">

                    <label>

                        Refugio asociado

                    </label>

                    <select name="id_refugio">

                        <?php foreach ($refugios as $refugio): ?>

                            <option value="<?= $refugio->getIdRefugio() ?>">

                                <?= htmlspecialchars(
                                    $refugio->getNombre()
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- BOTONES -->

                <div class="acciones-formulario">

                    <button type="submit" class="boton-guardar">

                        Crear usuario

                    </button>

                    <a href="/login" class="boton-volver">

                        Volver

                    </a>

                </div>

            </form>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

    <script>

        const tipoUsuario =
            document.getElementById('id_tipo');

        const campoRefugio =
            document.getElementById('campo-refugio');

        function toggleRefugio() {

            if (tipoUsuario.value == '3') {

                campoRefugio.style.display = 'block';

            } else {

                campoRefugio.style.display = 'none';
            }
        }

        tipoUsuario.addEventListener(
            'change',
            toggleRefugio
        );

        toggleRefugio();

    </script>

</body>

</html>