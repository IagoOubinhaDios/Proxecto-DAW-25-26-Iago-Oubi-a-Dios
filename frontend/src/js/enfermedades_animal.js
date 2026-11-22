
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // GESTIÓN DE MENSAJES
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
    // ELIMINAR ENFERMEDAD DE UN ANIMAL
    // --------------------------------------------------

    document.addEventListener('submit', async (event) => {

        const formulario = event.target.closest('.formulario-quitar-enfermedad');

        if (!formulario) return;

        event.preventDefault();

        const boton = formulario.querySelector('button[type="submit"]');
        const tarjeta = formulario.closest('.tarjeta-enfermedad-animal');

        if (!tarjeta) {
            mostrarMensaje('errors', 'No se encontró la tarjeta de la enfermedad.');
            return;
        }

        // Evitar envíos repetidos
        if (boton.disabled) return;

        boton.disabled = true;

        try {

            const parametros = new FormData(formulario);
            parametros.set('ajax', '1');

            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: parametros
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok || !resultado.success) {
                mostrarMensaje(
                    'errors',
                    resultado.error ?? 'No se pudo quitar la enfermedad.'
                );
                return;
            }

            // Eliminar tarjeta del DOM
            tarjeta.remove();

            // Comprobar si quedan enfermedades
            const tarjetasRestantes = document.querySelectorAll(
                '.tarjeta-enfermedad-animal'
            );

            if (tarjetasRestantes.length === 0) {

                const grid = document.querySelector('.tarjetas-grid');

                if (grid) {

                    const mensajeVacio = document.createElement('p');
                    mensajeVacio.classList.add('mensaje-vacio');
                    mensajeVacio.textContent =
                        'Este animal no tiene enfermedades registradas ahora mismo.';

                    grid.replaceWith(mensajeVacio);
                }
            }

            mostrarMensaje(
                'success',
                resultado.message ?? 'Enfermedad eliminada correctamente.'
            );

        } catch (error) {

            console.error('Error al quitar enfermedad:', error);

            mostrarMensaje(
                'errors',
                'Se ha producido un error al quitar la enfermedad.'
            );

        } finally {

            boton.disabled = false;

        }

    });

});


