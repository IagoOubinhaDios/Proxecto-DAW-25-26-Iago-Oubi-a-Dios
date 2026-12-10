
document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // ELIMINAR ENFERMEDAD DE UN ANIMAL
    // --------------------------------------------------

    document.addEventListener('submit', async (event) => {

        const formulario = event.target.closest('.formulario-quitar-enfermedad');

        if (!formulario) return;

        event.preventDefault();

        const boton = formulario.querySelector('button[type="submit"]');
        const tarjeta = formulario.closest('.tarjeta-enfermedad-animal');
        const resultados = document.getElementById('resultados-enfermedades-animal');

        if (!tarjeta || !resultados) {
            mostrarMensaje('errors', 'No se encontró el contenedor de enfermedades.');
            return;
        }

        // Evitar envíos repetidos
        if (boton.disabled) return;

        boton.disabled = true;

        try {

            const parametros = new FormData(formulario);

            const resultado = await realizarPeticion(
                formulario.action,
                {
                    method: 'POST',
                    body: parametros
                }
            );

            if (!resultado.success) {
                mostrarMensaje(
                    'errors',
                    resultado.error ?? 'No se pudo quitar la enfermedad.'
                );
                return;
            }

            // Eliminar tarjeta del DOM
            tarjeta.remove();

            // Comprobar si quedan enfermedades dentro del contenedor
            const tarjetasRestantes = resultados.querySelectorAll(
                '.tarjeta-enfermedad-animal'
            );

            if (tarjetasRestantes.length === 0) {

                const grid = resultados.querySelector('.tarjetas-grid');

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
                error.message || 'Se ha producido un error al quitar la enfermedad.'
            );

        } finally {

            boton.disabled = false;

        }

    });


    document.addEventListener('submit', async function (event) {
        const formulario = event.target.closest('.enfermedad-animal-card');

        if (!formulario) {
            return;
        }

        event.preventDefault();

        const boton = formulario.querySelector('button[type="submit"]');

        try {
            if (boton) {
                boton.disabled = true;
            }

            const datos = new FormData(formulario);

            const resultado = await realizarPeticion(
                formulario.action,
                {
                    method: 'POST',
                    body: datos
                }
            );

            if (!resultado.success) {
                mostrarMensaje(
                    'errors',
                    resultado.error || 'No se pudo actualizar la enfermedad'
                );
                return;
            }

            // Obtenemos la nueva enfermedad seleccionada.
            const idEnfermedadNueva = resultado.id_enfermedad;

            // Actualizamos la URL del formulario y del navegador.
            const nuevaUrl = new URL(
                formulario.action,
                window.location.origin
            );

            nuevaUrl.pathname = nuevaUrl.pathname.replace(
                /\/\d+$/,
                '/' + idEnfermedadNueva
            );

            formulario.action = nuevaUrl.pathname;

            window.history.replaceState(
                null,
                '',
                nuevaUrl.pathname
            );

            mostrarMensaje(
                'success',
                resultado.message || 'Enfermedad actualizada correctamente'
            );

        } catch (error) {
            const mensaje = error.errors && error.errors.length
                ? error.errors.join('. ')
                : error.message;

            mostrarMensaje('errors', mensaje);

        } finally {
            if (boton) {
                boton.disabled = false;
            }
        }
    });


});