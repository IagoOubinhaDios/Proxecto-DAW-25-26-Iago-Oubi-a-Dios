<?php
use model\UsuarioModel;
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Lista de mensajes

    </title>

    <link rel="stylesheet" href="/view/css/lista_mensajes.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/layout.css?v=<?= time() ?>">

    <link rel="stylesheet" href="/view/css/informacion.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/view/css/general.css?v=<?= time() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet"></body>

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>

        MENSAJES RECIBIDOS

    </h1>

    <?php include "view/componentes/informacion.php"; ?>

    <main class="listado-mensajes">

        <div class="mensajes-grid">

            <?php if (empty($data['mensajes'])): ?>

                <div class="sin-resultados">

                    No tienes mensajes

                </div>

            <?php else: ?>

                <?php foreach ($data['mensajes'] as $row): ?>

                    <div class="mensaje-card" onclick="window.location.href='/mensajes/show/<?= $row->getIdMensaje() ?>'">

                        <div class="mensaje-contenido">

                            <?= nl2br(htmlspecialchars(
                                $row->getContenido()
                            )) ?>

                        </div>

                        <div class="mensaje-info">

                            <strong>
                                Fecha:
                            </strong>

                            <?= htmlspecialchars(
                                $row->getFechaEnvio()
                            ) ?>

                        </div>

                        <div class="mensaje-info">

                            <strong>
                                Usuario:
                            </strong>

                            <?= UsuarioModel::get($row->getIdUsuarioManda())->getNombreUsuario() ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>