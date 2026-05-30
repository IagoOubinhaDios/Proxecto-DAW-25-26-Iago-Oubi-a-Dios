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

</head>

<body>

    <?php include "view/componentes/header.php"; ?>

    <h1>

        Mensajes recibidos

    </h1>

    <?php include "view/componentes/informacion.php"; ?>

    <main class="listado-mensajes">

        <div class="mensajes-grid">

            <?php if (empty($data)): ?>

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

                            <?= $row->getIdUsuarioManda() ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </main>

    <?php include "view/componentes/footer.php"; ?>

</body>

</html>