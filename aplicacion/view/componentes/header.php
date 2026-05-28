<header class="cabecera">

    <!-- LOGO + TÍTULO -->
    <div class="branding" onclick="window.location.href='index.php'">

        <img class="logo" src="view/img/LogoPawtnersFurever.png" alt="Logo PawtnersFurever">

        <div class="titulo-app">
            PawtnersFurever
        </div>

    </div>

    <!-- MENÚ USUARIO -->
    <div class="menu-usuario">

        <button type="button" class="boton-usuario" id="botonUsuario">

            <img class="icono-usuario" src="<?= $_SESSION['usuario']['fotografia'] != null
                && $_SESSION['usuario']['fotografia'] != ''
                ? 'uploads/' . $_SESSION['usuario']['fotografia']
                : 'view/img/UsuarioGenerico.png?v=' . time() ?>" alt="Usuario">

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

            <?php if ($_SESSION['usuario']['tipo'] != 2): ?>
                <a
                    href="index.php?controller=AnimalController&action=index&id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?>">
                    Animales
                </a>
            <?php else: ?>
                <a href="index.php?controller=AnimalController&action=index">
                    Animales
                </a>
            <?php endif; ?>

            <a href="index.php?controller=RefugioController&action=index">
                Refugios
            </a>

            <?php if ($_SESSION['usuario']['tipo'] != 2): ?>
                <a
                    href="index.php?controller=AdopcionController&action=listarAdopcionesRefugio&id_refugio=<?= $_SESSION['usuario']['id_refugio'] ?>">
                    Adopciones
                </a>

                <a 
                    href="index.php?controller=EnfermedadController&action=index">
                    Enfermedades
                </a>
            <?php endif; ?>

            <?php if ($_SESSION['usuario']['tipo'] != 3): ?>

                <a href="index.php?controller=FavoritoController&action=index&id_usuario=<?= $_SESSION['usuario']['id'] ?>">
                    Favoritos
                </a>

            <?php endif; ?>

            <a href="index.php?controller=MensajeController&action=index&id_usuario=<?= $_SESSION['usuario']['id'] ?>">
                Mensajes
            </a>

            <a class="cerrar-sesion" href="index.php?controller=AuthController&action=logout">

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