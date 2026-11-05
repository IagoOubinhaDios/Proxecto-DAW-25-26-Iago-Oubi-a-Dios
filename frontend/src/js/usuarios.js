
document.addEventListener('DOMContentLoaded', () => {

    // Mostrar/ocultar el campo refugio en el formulario de usuario
    const tipoUsuario = document.getElementById('id_tipo');
    const campoRefugio = document.getElementById('campo-refugio');

    if (tipoUsuario && campoRefugio) {

        function toggleRefugio() {
            campoRefugio.style.display =
                tipoUsuario.value === '3' ? 'flex' : 'none';
        }

        tipoUsuario.addEventListener('change', toggleRefugio);
        toggleRefugio();
    }


    // Filtros AJAX de usuarios
    const formulario = document.getElementById('filtros-usuarios');
    const resultados = document.getElementById('resultados-usuarios');

    if (formulario && resultados) {

        formulario.addEventListener('submit', async (event) => {
            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formulario)
            );

            parametros.append('ajax', '1');

            try {
                const respuesta = await fetch('/usuarios?' + parametros.toString(), {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!respuesta.ok) {
                    throw new Error('Error al obtener los usuarios');
                }

                const usuarios = await respuesta.json();

                resultados.innerHTML = '<div class="tarjetas-usuarios"></div>';

                if (usuarios.length === 0) {
                    resultados.innerHTML =
                        '<p class="sin-resultados">No se encontraron usuarios.</p>';
                    return;
                }

                usuarios.forEach(usuario => {
                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado');

                    // Fotografía
                    const imagenContenedor = document.createElement('div');
                    imagenContenedor.classList.add('imagen-contenedor');

                    const imagen = document.createElement('img');
                    const fotografia = (usuario.fotografia || '').trim();

                    const fotoUsuario = fotografia
                        ? (
                            fotografia.startsWith('/')
                                ? fotografia
                                : '/uploads/usuarios/' + fotografia.replace(/^\/+/, '')
                        )
                        : '/assets/img/UsuarioGenerico.png';

                    imagen.src = fotoUsuario;
                    imagen.alt = usuario.nombre_usuario;

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/UsuarioGenerico.png';
                    };

                    imagenContenedor.appendChild(imagen);

                    // Nombre de usuario
                    const titulo = document.createElement('h2');
                    titulo.classList.add('nombre');
                    titulo.textContent = usuario.nombre_usuario;

                    // Información
                    const informacion = document.createElement('div');
                    informacion.classList.add('usuario-info');

                    const nombre = document.createElement('p');
                    const etiquetaNombre = document.createElement('strong');
                    etiquetaNombre.textContent = 'Nombre:';
                    nombre.append(etiquetaNombre, ' ' + (usuario.nombre || ''));

                    const apellidos = document.createElement('p');
                    const etiquetaApellidos = document.createElement('strong');
                    etiquetaApellidos.textContent = 'Apellidos:';
                    apellidos.append(etiquetaApellidos, ' ' + (usuario.apellidos || ''));

                    const email = document.createElement('p');
                    const etiquetaEmail = document.createElement('strong');
                    etiquetaEmail.textContent = 'Email:';
                    email.append(etiquetaEmail, ' ' + (usuario.email || ''));

                    informacion.append(nombre, apellidos, email);

                    // Acciones
                    const acciones = document.createElement('div');
                    acciones.classList.add('acciones-usuario');

                    const perfil = document.createElement('a');
                    perfil.href = `/usuarios/${usuario.id_usuario}`;
                    perfil.textContent = 'Ver perfil';

                    acciones.appendChild(perfil);

                    const idSesion = Number(resultados.dataset.idSesion);

                    if (idSesion !== Number(usuario.id_usuario)) {
                        const mensaje = document.createElement('a');
                        mensaje.href = `/usuarios/${usuario.id_usuario}/mensajes/add`;
                        mensaje.textContent = 'Mensaje';

                        acciones.appendChild(mensaje);
                    }

                    tarjeta.append(
                        imagenContenedor,
                        titulo,
                        informacion,
                        acciones
                    );

                    resultados.querySelector('.tarjetas-usuarios')
                        .appendChild(tarjeta);
                });

            } catch (error) {
                console.error(error);
                resultados.textContent = 'No se pudieron cargar los usuarios.';
            }
        });
    }


    // Modificación AJAX del perfil de usuario
    const formularioUsuario = document.querySelector('form.usuario-card');

    if (formularioUsuario) {

        formularioUsuario.addEventListener('submit', async (event) => {
            event.preventDefault();

            const parametros = new FormData(formularioUsuario);
            parametros.append('ajax', '1');

            const boton = formularioUsuario.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {
                const respuesta = await fetch(formularioUsuario.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: parametros
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el usuario'
                    );
                }

                // Actualizar el título del perfil
                const titulo = formularioUsuario.querySelector('.usuario-info h1');

                if (titulo) {
                    titulo.textContent = resultado.nombre_usuario;
                }

                // Actualizar la fotografía
                const imagen = formularioUsuario.querySelector('.usuario-imagen img');

                if (imagen) {
                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/usuarios/' + resultado.fotografia
                        )
                        : '/assets/img/UsuarioGenerico.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/UsuarioGenerico.png';
                    };
                }

                // Mostrar confirmación
                let mensaje = formularioUsuario.querySelector('.success');

                if (!mensaje) {
                    mensaje = document.createElement('p');
                    mensaje.classList.add('success');
                    mensaje.setAttribute('aria-live', 'polite');
                    boton.parentElement.insertBefore(mensaje, boton);
                }

                mensaje.textContent = resultado.message;

            } catch (error) {
                console.error(error);

                let mensaje = formularioUsuario.querySelector('.errors');

                if (!mensaje) {
                    mensaje = document.createElement('p');
                    mensaje.classList.add('errors');
                    mensaje.setAttribute('aria-live', 'polite');
                    formularioUsuario.prepend(mensaje);
                }

                mensaje.textContent = error.message;

            } finally {
                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Modificar';
                }
            }
        });
    }

});



