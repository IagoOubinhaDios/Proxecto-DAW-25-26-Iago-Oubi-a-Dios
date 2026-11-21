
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
    // FILTRADO DE ENFERMEDADES
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-enfermedades');
    const resultados = document.getElementById('resultados-enfermedades');

    if (formularioFiltros && resultados) {

        formularioFiltros.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formularioFiltros)
            );

            parametros.set('ajax', '1');

            try {

                const respuesta = await fetch(
                    '/enfermedades?' + parametros.toString(),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const enfermedades = await respuesta.json();

                if (!respuesta.ok || !Array.isArray(enfermedades)) {
                    throw new Error(
                        enfermedades.error || 'No se pudieron cargar las enfermedades'
                    );
                }

                resultados.innerHTML = '';

                if (enfermedades.length === 0) {

                    resultados.innerHTML =
                        '<p class="mensaje-vacio">No hay enfermedades con esos filtros.</p>';

                    return;
                }

                const tarjetas = document.createElement('div');
                tarjetas.classList.add('tarjetas-grid');

                enfermedades.forEach(enfermedad => {

                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado', 'sin-imagen');

                    tarjeta.addEventListener('click', () => {
                        window.location.href =
                            '/enfermedades/' + enfermedad.id_enfermedad;
                    });

                    // Nombre

                    const nombre = document.createElement('h2');
                    nombre.classList.add('nombre');
                    nombre.textContent = enfermedad.nombre || 'Sin nombre';

                    // Descripción

                    const descripcion = document.createElement('p');
                    descripcion.classList.add('detalle');
                    descripcion.textContent = enfermedad.descripcion || '';

                    // Tratamiento

                    const tratamiento = document.createElement('p');
                    tratamiento.classList.add('detalle');

                    const etiquetaTratamiento = document.createElement('strong');
                    etiquetaTratamiento.textContent = 'Tratamiento:';

                    tratamiento.appendChild(etiquetaTratamiento);

                    tratamiento.appendChild(
                        document.createTextNode(
                            ' ' + (enfermedad.tratamiento || 'Sin tratamiento')
                        )
                    );

                    // Contagiosa

                    const contagiosa = document.createElement('p');
                    contagiosa.classList.add('detalle');

                    const etiquetaContagiosa = document.createElement('strong');
                    etiquetaContagiosa.textContent = 'Contagiosa:';

                    contagiosa.appendChild(etiquetaContagiosa);

                    contagiosa.appendChild(
                        document.createTextNode(
                            ' ' + (
                                Number(enfermedad.contagiosa) === 1
                                    ? 'Sí'
                                    : 'No'
                            )
                        )
                    );

                    tarjeta.appendChild(nombre);
                    tarjeta.appendChild(descripcion);
                    tarjeta.appendChild(tratamiento);
                    tarjeta.appendChild(contagiosa);

                    tarjetas.appendChild(tarjeta);
                });

                resultados.appendChild(tarjetas);

            } catch (error) {

                console.error(error);

                resultados.innerHTML = '';

                mostrarMensaje('errors', error.message);
            }
        });

        // Limpiar filtros y actualizar los resultados sin recargar.

        formularioFiltros.addEventListener('reset', () => {
            setTimeout(() => {
                formularioFiltros.requestSubmit();
            }, 0);
        });
    }


    // --------------------------------------------------
    // MODIFICACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioEnfermedad = document.querySelector('form.enfermedad-card');

    if (formularioEnfermedad) {

        formularioEnfermedad.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioEnfermedad);
            parametros.set('ajax', '1');

            const boton = formularioEnfermedad.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {

                const respuesta = await fetch(formularioEnfermedad.action, {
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
                        : resultado.error || 'No se pudo modificar la enfermedad';

                    throw new Error(errores);
                }

                // Actualizar los campos.

                const nombre = formularioEnfermedad.querySelector('.detalle-nombre');
                const descripcion = formularioEnfermedad.querySelector('[name="descripcion"]');
                const tratamiento = formularioEnfermedad.querySelector('[name="tratamiento"]');
                const contagiosa = formularioEnfermedad.querySelector('[name="contagiosa"]');

                if (nombre) {
                    nombre.value = resultado.nombre;
                }

                if (descripcion) {
                    descripcion.value = resultado.descripcion;
                }

                if (tratamiento) {
                    tratamiento.value = resultado.tratamiento;
                }

                if (contagiosa) {
                    contagiosa.value = String(resultado.contagiosa);
                }

                // Mostrar confirmación.

                mostrarMensaje(
                    'success',
                    resultado.message || 'Enfermedad actualizada correctamente'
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
    // CREACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-enfermedad');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new FormData(formularioCrear);
            parametros.set('ajax', '1');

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
                        : resultado.error || 'No se pudo crear la enfermedad';

                    throw new Error(errores);
                }

                window.location.href = resultado.redirect || '/enfermedades';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Guardar enfermedad';
                }
            }
        });
    }


    // --------------------------------------------------
    // ELIMINACIÓN DE ENFERMEDAD
    // --------------------------------------------------

    const formularioEliminar = document.getElementById('formulario-eliminar-enfermedad');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {

            event.preventDefault();

            if (!confirm('¿Estás seguro de que deseas eliminar esta enfermedad?')) {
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
                        resultado.error || 'No se pudo eliminar la enfermedad'
                    );
                }

                window.location.href = resultado.redirect || '/enfermedades';

            } catch (error) {

                console.error(error);

                mostrarMensaje('errors', error.message);

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar enfermedad';
                }
            }
        });
    }

});
