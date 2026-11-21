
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
    // FILTRADO DE REFUGIOS
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-refugios');
    const resultados = document.getElementById('resultados-refugios');

    if (formularioFiltros && resultados) {

        formularioFiltros.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formularioFiltros)
            );

            parametros.append('ajax', '1');

            try {

                const respuesta = await fetch(
                    '/refugios?' + parametros.toString(),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const refugios = await respuesta.json();

                if (!respuesta.ok || !Array.isArray(refugios)) {
                    throw new Error(
                        refugios.error || 'No se pudieron cargar los refugios'
                    );
                }

                resultados.innerHTML = '';

                const tarjetas = document.createElement('div');
                tarjetas.classList.add('tarjetas-grid');

                if (refugios.length === 0) {

                    resultados.innerHTML =
                        '<p class="detalle-vacio">No se encontraron refugios.</p>';

                    return;
                }

                refugios.forEach(refugio => {

                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado');

                    tarjeta.addEventListener('click', () => {
                        window.location.href =
                            '/refugios/' + refugio.id_refugio;
                    });

                    // Fotografía

                    const contenedorImagen = document.createElement('div');
                    contenedorImagen.classList.add('imagen-contenedor');

                    const imagen = document.createElement('img');

                    imagen.src = refugio.fotografia
                        ? (
                            refugio.fotografia.startsWith('/')
                                ? refugio.fotografia
                                : '/uploads/refugios/' + refugio.fotografia
                        )
                        : '/assets/img/Refugio.png';

                    imagen.alt = refugio.nombre || 'Refugio';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/Refugio.png';
                    };

                    contenedorImagen.appendChild(imagen);

                    // Nombre

                    const nombre = document.createElement('h2');
                    nombre.classList.add('nombre');
                    nombre.textContent = refugio.nombre || 'Sin nombre';

                    // Ubicación

                    const ubicacion = document.createElement('p');
                    ubicacion.classList.add('detalle');

                    ubicacion.textContent = refugio.ciudad || '';

                    if (refugio.provincia) {
                        ubicacion.textContent +=
                            ' (' + refugio.provincia + ') - ' +
                            (refugio.comunidad || '');
                    }

                    // Teléfono

                    const telefono = document.createElement('p');
                    telefono.classList.add('detalle');

                    const etiquetaTelefono = document.createElement('strong');
                    etiquetaTelefono.textContent = 'Teléfono:';

                    telefono.appendChild(etiquetaTelefono);

                    telefono.appendChild(
                        document.createTextNode(
                            ' ' + (refugio.telefono || 'No disponible')
                        )
                    );

                    // Email

                    const email = document.createElement('p');
                    email.classList.add('detalle');

                    const etiquetaEmail = document.createElement('strong');
                    etiquetaEmail.textContent = 'Email:';

                    email.appendChild(etiquetaEmail);

                    email.appendChild(
                        document.createTextNode(' ' + (refugio.email || ''))
                    );

                    tarjeta.appendChild(contenedorImagen);
                    tarjeta.appendChild(nombre);
                    tarjeta.appendChild(ubicacion);
                    tarjeta.appendChild(telefono);
                    tarjeta.appendChild(email);

                    tarjetas.appendChild(tarjeta);
                });

                resultados.appendChild(tarjetas);

            } catch (error) {

                console.error(error);

                resultados.innerHTML = '';

                mostrarMensaje('errors', error.message);
            }
        });
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioRefugio = document.querySelector('form.refugio-card');

    if (formularioRefugio) {

        formularioRefugio.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioRefugio);
            parametros.append('ajax', '1');

            const boton = formularioRefugio.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const respuesta = await fetch(formularioRefugio.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: parametros
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el refugio'
                    );
                }

                // Actualizar el nombre del refugio.

                const titulo = formularioRefugio.querySelector('.detalle-nombre');

                if (titulo) {
                    if (titulo.tagName === 'INPUT') {
                        titulo.value = resultado.nombre;
                    } else {
                        titulo.textContent = resultado.nombre;
                    }
                }

                // Actualizar la fotografía.

                const imagen = formularioRefugio.querySelector('.imagen-refugio');

                if (imagen) {

                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/refugios/' + resultado.fotografia
                        )
                        : '/assets/img/Refugio.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/Refugio.png';
                    };
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Refugio actualizado correctamente'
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
    // CREACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-refugio');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioCrear);
            parametros.append('ajax', '1');

            const boton = formularioCrear.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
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
                        : resultado.error || 'No se pudo crear el refugio';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect || '/refugios';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Crear';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE REFUGIO
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-refugio');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar este refugio?')) {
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
                        resultado.error || 'No se pudo eliminar el refugio'
                    );
                }

                window.location.href = resultado.redirect || '/refugios';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar';
                }
            }
        });
    }

});

