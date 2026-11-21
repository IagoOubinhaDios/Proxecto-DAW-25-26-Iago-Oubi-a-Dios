
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // MOSTRAR MENSAJES
    // --------------------------------------------------

    function mostrarMensaje(tipo, texto) {

        const contenedor = document.getElementById('mensajes-pagina');

        if (!contenedor) {
            console.error('No se encontró el contenedor de mensajes');
            return;
        }

        // Eliminar cualquier mensaje anterior.
        contenedor.innerHTML = '';

        const mensaje = document.createElement('div');
        mensaje.classList.add(tipo);
        mensaje.setAttribute('aria-live', 'polite');
        mensaje.textContent = texto;

        contenedor.appendChild(mensaje);
    }


    // --------------------------------------------------
    // FILTRADO DE COMENTARIOS
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-comentarios');
    const resultados = document.getElementById('resultados-comentarios');

    if (formularioFiltros && resultados) {

        formularioFiltros.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formularioFiltros)
            );

            parametros.set('ajax', '1');

            try {

                const respuesta = await fetch(
                    formularioFiltros.action + '?' + parametros.toString(),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const comentarios = await respuesta.json();

                if (!respuesta.ok || !Array.isArray(comentarios)) {
                    throw new Error(
                        comentarios.error || 'No se pudieron cargar los comentarios'
                    );
                }

                resultados.innerHTML = '';

                if (comentarios.length === 0) {

                    resultados.innerHTML =
                        '<p class="mensaje-vacio">No hay comentarios con esos filtros.</p>';

                    return;
                }

                const tarjetas = document.createElement('div');
                tarjetas.classList.add('tarjetas-grid', 'tarjetas-mensajes');

                comentarios.forEach(comentario => {

                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado');

                    tarjeta.addEventListener('click', () => {
                        window.location.href =
                            formularioFiltros.dataset.baseUrl + '/' +
                            comentario.id_comentario;
                    });

                    // Usuario

                    const usuario = document.createElement('p');
                    usuario.classList.add('detalle');

                    const etiquetaUsuario = document.createElement('strong');
                    etiquetaUsuario.textContent = 'Usuario:';

                    usuario.appendChild(etiquetaUsuario);

                    usuario.appendChild(
                        document.createTextNode(
                            ' ' + (comentario.nombre_usuario || 'Usuario desconocido')
                        )
                    );

                    // Puntuación

                    const puntuacion = document.createElement('p');
                    puntuacion.classList.add('detalle');

                    const etiquetaPuntuacion = document.createElement('strong');
                    etiquetaPuntuacion.textContent = 'Puntuación:';

                    puntuacion.appendChild(etiquetaPuntuacion);

                    puntuacion.appendChild(
                        document.createTextNode(
                            ' ' + (
                                comentario.puntuacion !== null
                                    ? comentario.puntuacion
                                    : 'Sin puntuación'
                            )
                        )
                    );

                    // Contenido

                    const contenido = document.createElement('p');
                    contenido.classList.add('detalle');
                    contenido.textContent = comentario.contenido || '';

                    tarjeta.appendChild(usuario);
                    tarjeta.appendChild(puntuacion);
                    tarjeta.appendChild(contenido);

                    tarjetas.appendChild(tarjeta);
                });

                resultados.appendChild(tarjetas);

            } catch (error) {

                console.error(error);

                resultados.innerHTML = '';

                mostrarMensaje('errors', error.message);
            }
        });

        // Limpiar filtros sin recargar la página.

        formularioFiltros.addEventListener('reset', () => {
            setTimeout(() => {
                formularioFiltros.requestSubmit();
            }, 0);
        });
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioComentario = document.querySelector('form.comentario-card');

    if (formularioComentario) {

        formularioComentario.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioComentario);
            parametros.set('ajax', '1');

            const boton = formularioComentario.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const respuesta = await fetch(formularioComentario.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: parametros
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {

                    const errores = resultado.errors
                        ? resultado.errors.join(', ')
                        : resultado.error || 'No se pudo modificar el comentario';

                    throw new Error(errores);
                }

                // Actualizar el contenido y la puntuación.

                const contenido = formularioComentario.querySelector('[name="contenido"]');
                const puntuacion = formularioComentario.querySelector('[name="puntuacion"]');

                if (contenido) {
                    contenido.value = resultado.contenido;
                }

                if (puntuacion) {
                    puntuacion.value = resultado.puntuacion;
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Comentario actualizado correctamente'
                );

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Modificar';
                }
            }
        });
    }


    // --------------------------------------------------
    // CREACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-comentario');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioCrear);
            parametros.set('ajax', '1');

            const boton = formularioCrear.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Publicando...';
            }

            try {

                const respuesta = await fetch(formularioCrear.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: parametros
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {

                    const errores = resultado.errors
                        ? resultado.errors.join(', ')
                        : resultado.error || 'No se pudo publicar el comentario';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect;

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Publicar comentario';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE COMENTARIO
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-comentario');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar este comentario?')) {
                return;
            }

            const boton = formularioEliminar.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Eliminando...';
            }

            try {

                const url = new URL(
                    formularioEliminar.action,
                    window.location.origin
                );

                url.searchParams.set('ajax', '1');

                const respuesta = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo eliminar el comentario'
                    );
                }

                window.location.href = resultado.redirect;

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar comentario';
                }
            }
        });
    }

});
