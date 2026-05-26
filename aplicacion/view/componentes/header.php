<header class="cabecera">

    <!-- LOGO -->
    <img class="logo"
        src="view/img/LogoPawtnersFurever.png"
        alt="Logo PawtnersFurever">

    <!-- TÍTULO -->
    <div class="titulo-app">
        PawtnersFurever
    </div>

    <!-- MENÚ USUARIO -->
    <div class="menu-usuario">

        <button type="button"
            class="boton-usuario"
            id="botonUsuario">

            <img class="icono-usuario"
                src="<?= $_SESSION['usuario']['fotografia'] != null
                    && $_SESSION['usuario']['fotografia'] != ''
                    ? $_SESSION['usuario']['fotografia']
                    : 'view/img/UsuarioGenerico.png' ?>"
                alt="Usuario">

        </button>

        <div class="dropdown-usuario" id="dropdownUsuario">

            <div class="usuario-info">

                <strong>
                    <?= $_SESSION['usuario']['nombre_usuario'] ?>
                </strong>

                <span>
                    <?= $_SESSION['usuario']['email'] ?>
                </span>

            </div>

            <a href="index.php?controller=UsuarioController&action=show&id=<?= $_SESSION['usuario']['id'] ?>">
                Perfil
            </a>

            <a href="index.php?controller=NotificacionController&action=index">
                Notificaciones
            </a>

            <?php if ($_SESSION['usuario']['tipo'] == 2): ?>

                <a href="index.php?controller=FavoritoController&action=index&id_usuario=<?= $_SESSION['usuario']['id'] ?>">
                    Favoritos
                </a>

            <?php endif; ?>

            <?php if ($_SESSION['usuario']['tipo'] == 3): ?>

                <a href="index.php?controller=MensajeController&action=index&id_usuario=<?= $_SESSION['usuario']['id'] ?>">
                    Mensajes
                </a>

            <?php endif; ?>

            <a class="cerrar-sesion"
                href="index.php?controller=AuthController&action=logout">

                Cerrar sesión

            </a>

        </div>

    </div>

</header>

<script>

    const botonUsuario = document.getElementById('botonUsuario');
    const dropdownUsuario = document.getElementById('dropdownUsuario');

    botonUsuario.addEventListener('click', function (e) {

        e.stopPropagation();

        dropdownUsuario.classList.toggle('activo');

    });

    document.addEventListener('click', function () {

        dropdownUsuario.classList.remove('activo');

    });

</script>