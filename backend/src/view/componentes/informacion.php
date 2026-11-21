
<?php
$mensajeFlash = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
?>

<div id="mensajes-pagina">

    <?php if (!empty($data['success']) || $mensajeFlash): ?>

        <div class="success">
            <?= htmlspecialchars($data['success'] ?? $mensajeFlash, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($data['errores'])): ?>

        <?php foreach ($data['errores'] as $error): ?>

            <div class="errors">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
