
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

        contenedor.innerHTML = '';

        const mensaje = document.createElement('div');
        mensaje.classList.add(tipo);
        mensaje.setAttribute('aria-live', 'polite');
        mensaje.textContent = texto;

        contenedor.appendChild(mensaje);
    }


    // --------------------------------------------------
    // FILTROS DE ADOPCIONES
    // --------------------------------------------------

    const formularioFiltros = document.getElementById('filtros-adopciones');
    const resultados = document.getElementById('resultados-adopciones');

    if (formularioFiltros && resultados) {

        formularioFiltros.addEventListener('submit', async (event) => {

            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formularioFiltros)
            );

            parametros.append('ajax', '1');

            try {

                const respuesta = await fetch('/adopciones?' + parametros.toString(), {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!respuesta.ok) {
                    throw new Error('Error al obtener las solicitudes de adopción');
                }

                const adopciones = await respuesta.json();

                resultados.innerHTML = '<div class="tarjetas-grid"></div>';

                if (!Array.isArray(adopciones) || adopciones.length === 0) {

                    resultados.innerHTML =
                        '<p class="mensaje-vacio">No hay solicitudes de adopción con esos filtros.</p>';

                    return;
                }

                adopciones.forEach(adopcion => {

                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado');

                    tarjeta.addEventListener('click', () => {
                        window.location.href = `/adopciones/${adopcion.id_adopcion}`;
                    });

                    // Fotografía

                    const imagenContenedor = document.createElement('div');
                    imagenContenedor.classList.add('imagen-contenedor');

                    const imagen = document.createElement('img');

                    const fotografia = (adopcion.fotografia || '').trim();

                    const fotoAnimal = fotografia
                        ? (
                            fotografia.startsWith('/')
                                ? fotografia
                                : '/uploads/animales/' +
                                fotografia.replace(/^\/+/, '').replace(/^animales\//, '')
                        )
                        : '/assets/img/LogoPawtnersFurever2.png';

                    imagen.src = fotoAnimal;
                    imagen.alt = adopcion.animal_nombre || 'Animal';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/LogoPawtnersFurever2.png';
                    };

                    imagenContenedor.appendChild(imagen);

                    // Nombre del animal

                    const titulo = document.createElement('h2');
                    titulo.classList.add('nombre');
                    titulo.textContent = adopcion.animal_nombre || 'Animal';

                    // Información

                    const informacion = document.createElement('div');

                    const especie = document.createElement('p');
                    especie.classList.add('detalle');
                    especie.textContent = adopcion.especie || '';

                    if (adopcion.raza) {
                        especie.textContent += ' - ' + adopcion.raza;
                    }

                    const solicitante = document.createElement('p');
                    solicitante.classList.add('detalle');

                    const etiquetaSolicitante = document.createElement('strong');
                    etiquetaSolicitante.textContent = 'Solicitante: ';

                    solicitante.append(
                        etiquetaSolicitante,
                        document.createTextNode(
                            (adopcion.nombre || '') + ' ' + (adopcion.apellidos || '')
                        )
                    );

                    const estado = document.createElement('p');
                    estado.classList.add('detalle');

                    const etiquetaEstado = document.createElement('strong');
                    etiquetaEstado.textContent = 'Estado: ';

                    estado.append(
                        etiquetaEstado,
                        document.createTextNode(adopcion.estado_nombre || 'Ver detalles')
                    );

                    informacion.append(especie, solicitante, estado);

                    tarjeta.append(
                        imagenContenedor,
                        titulo,
                        informacion
                    );

                    resultados.querySelector('.tarjetas-grid')
                        .appendChild(tarjeta);

                });

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', 'No se pudieron cargar las solicitudes de adopción.');

            }

        });

        // Limpiar filtros y volver a mostrar todas las solicitudes.

        formularioFiltros.addEventListener('reset', () => {
            setTimeout(() => formularioFiltros.requestSubmit(), 0);
        });

    }


    // --------------------------------------------------
    // CREAR SOLICITUD DE ADOPCIÓN
    // --------------------------------------------------

    const formularioCrear = document.getElementById('formulario-crear-adopcion');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {

            event.preventDefault();

            const boton = formularioCrear.querySelector('button[type="submit"]');

            const datos = new FormData(formularioCrear);
            datos.append('ajax', '1');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Enviando...';
            }

            try {

                const respuesta = await fetch(formularioCrear.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: datos
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {

                    const errores = resultado.errors || [
                        resultado.error || 'No se pudo enviar la solicitud de adopción'
                    ];

                    throw new Error(errores.join('\n'));
                }

                window.location.assign(resultado.redirect);

            } catch (error) {

                console.error(error);
                mostrarMensaje('errors', error.message);

            } finally {

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Enviar solicitud';
                }

            }

        });

    }


    // --------------------------------------------------
    // ACTUALIZAR ESTADO DE LA ADOPCIÓN
    // --------------------------------------------------

    document.addEventListener('submit', async (event) => {

        const formulario = event.target.closest(
            'form[action*="/adopciones/"][action*="/estado/"]'
        );

        if (!formulario) return;

        event.preventDefault();

        const idEstado = Number(
            formulario.action.match(/\/estado\/(\d+)$/)?.[1]
        );

        // Confirmar aceptación o denegación.

        const mensajesConfirmacion = {
            '2': '¿Estás seguro de que quieres aceptar esta adopción?',
            '3': '¿Estás seguro de que quieres denegar esta adopción?',
            '4': '¿Estás seguro de que quieres cancelar esta adopción?'
        };

        if (mensajesConfirmacion[idEstado]) {
            const confirmar = confirm(mensajesConfirmacion[idEstado]);

            if (!confirmar) {
                return;
            }
        }

        const boton = formulario.querySelector('button[type="submit"]');

        if (boton?.disabled) return;

        if (boton) {
            boton.disabled = true;
            boton.textContent = 'Actualizando...';
        }

        try {

            const datos = new FormData(formulario);
            datos.append('ajax', '1');

            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: datos
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok || !resultado.success) {
                throw new Error(
                    resultado.error || 'No se pudo actualizar el estado de la adopción'
                );
            }

            // Actualizar el estado mostrado.

            const elementoEstado = document.querySelector('[data-adopcion-estado]');

            if (elementoEstado) {
                elementoEstado.textContent = resultado.estado_nombre;
            }

            // Eliminar los botones de estado anteriores.

            document.querySelectorAll(
                'form[action*="/adopciones/"][action*="/estado/"]'
            ).forEach(form => form.remove());

            // Si se ha aceptado, añadir la opción de cancelar.

            if (Number(resultado.id_estado) === 2) {

                const contenedorAcciones = document.querySelector('.detalle-acciones');

                if (contenedorAcciones) {

                    const nuevaAccion = document.createElement('form');

                    const urlBase = formulario.action.replace(
                        /\/estado\/\d+$/,
                        ''
                    );

                    nuevaAccion.method = 'POST';
                    nuevaAccion.action = `${urlBase}/estado/4`;

                    const metodo = document.createElement('input');
                    metodo.type = 'hidden';
                    metodo.name = '_method';
                    metodo.value = 'PATCH';

                    const nuevoBoton = document.createElement('button');
                    nuevoBoton.type = 'submit';
                    nuevoBoton.className = 'detalle-boton detalle-boton-peligro';
                    nuevoBoton.textContent = 'Cancelar adopción';

                    nuevaAccion.append(metodo, nuevoBoton);

                    const formularioEliminar = contenedorAcciones.querySelector(
                        '.formulario-eliminar-adopcion'
                    );

                    if (formularioEliminar) {
                        contenedorAcciones.insertBefore(
                            nuevaAccion,
                            formularioEliminar
                        );
                    } else {
                        const enlaceVolver = contenedorAcciones.querySelector('a');

                        if (enlaceVolver) {
                            contenedorAcciones.insertBefore(nuevaAccion, enlaceVolver);
                        } else {
                            contenedorAcciones.appendChild(nuevaAccion);
                        }
                    }

                }

            }

            mostrarMensaje(
                'success',
                resultado.message || 'Estado actualizado correctamente'
            );

        } catch (error) {

            console.error(error);
            mostrarMensaje('errors', error.message);

        } finally {

            if (boton) {
                boton.disabled = false;
                boton.textContent = 'Actualizar';
            }

        }

    });


    // --------------------------------------------------
    // ELIMINAR SOLICITUD DE ADOPCIÓN
    // --------------------------------------------------

    document.addEventListener('submit', async (event) => {

        const formulario = event.target.closest('.formulario-eliminar-adopcion');

        if (!formulario) return;

        event.preventDefault();

        const confirmar = confirm(
            '¿Estás seguro de que quieres eliminar esta solicitud de adopción?'
        );

        if (!confirmar) return;

        const boton = formulario.querySelector('button[type="submit"]');

        if (boton?.disabled) return;

        if (boton) {
            boton.disabled = true;
            boton.textContent = 'Eliminando...';
        }

        try {

            const datos = new FormData(formulario);
            datos.append('ajax', '1');

            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: datos
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok || !resultado.success) {
                throw new Error(
                    resultado.error || 'No se pudo eliminar la adopción'
                );
            }

            window.location.assign(resultado.redirect);

        } catch (error) {

            console.error(error);
            mostrarMensaje('errors', error.message);

            if (boton) {
                boton.disabled = false;
                boton.textContent = 'Eliminar adopción';
            }

        }

    });

});

