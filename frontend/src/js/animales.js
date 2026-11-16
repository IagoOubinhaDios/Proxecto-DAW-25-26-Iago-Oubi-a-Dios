document.addEventListener('DOMContentLoaded', () => {

    // Filtros AJAX de animales
    const formulario = document.getElementById('filtros-animales');
    const resultados = document.getElementById('resultados-animales');

    if (formulario && resultados) {

        formulario.addEventListener('submit', async (event) => {
            event.preventDefault();

            const parametros = new URLSearchParams(
                new FormData(formulario)
            );

            parametros.append('ajax', '1');

            try {
                const respuesta = await fetch('/animales?' + parametros.toString(), {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!respuesta.ok) {
                    throw new Error('Error al obtener los animales');
                }

                const animales = await respuesta.json();

                resultados.innerHTML = '<div class="tarjetas-grid"></div>';

                if (animales.length === 0) {
                    resultados.innerHTML =
                        '<p class="mensaje-vacio">No hay animales con esos filtros.</p>';
                    return;
                }

                animales.forEach(animal => {

                    const tarjeta = document.createElement('article');
                    tarjeta.classList.add('tarjeta-listado');

                    tarjeta.addEventListener('click', () => {
                        window.location.href = `/animales/${animal.id_animal}`;
                    });

                    // Fotografía
                    const imagenContenedor = document.createElement('div');
                    imagenContenedor.classList.add('imagen-contenedor');

                    const imagen = document.createElement('img');
                    const fotografia = (animal.fotografia || '').trim();

                    const fotoAnimal = fotografia
                        ? (
                            fotografia.startsWith('/')
                                ? fotografia
                                : '/uploads/animales/' +
                                fotografia.replace(/^\/+/, '').replace(/^animales\//, '')
                        )
                        : '/assets/img/LogoPawtnersFurever2.png';

                    imagen.src = fotoAnimal;
                    imagen.alt = animal.nombre;

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/LogoPawtnersFurever2.png';
                    };

                    imagenContenedor.appendChild(imagen);

                    // Nombre
                    const titulo = document.createElement('h2');
                    titulo.classList.add('nombre');
                    titulo.textContent = animal.nombre;

                    // Información
                    const informacion = document.createElement('div');

                    const especie = document.createElement('p');
                    especie.classList.add('detalle');
                    especie.textContent = animal.especie;

                    if (animal.raza) {
                        especie.textContent += ' - ' + animal.raza;
                    }

                    const edad = document.createElement('p');
                    edad.classList.add('detalle');
                    edad.textContent = 'Edad: ' + (animal.edad ?? '');

                    const sexo = document.createElement('p');
                    sexo.classList.add('detalle');
                    sexo.textContent = 'Sexo: ' + (animal.sexo ?? '');

                    informacion.append(especie, edad, sexo);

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
                resultados.textContent = 'No se pudieron cargar los animales.';
            }
        });
    }


    // Modificación de animal
    const formularioAnimal = document.querySelector('form.animal-card');

    if (formularioAnimal) {

        formularioAnimal.addEventListener('submit', async (event) => {
            event.preventDefault();

            const parametros = new FormData(formularioAnimal);
            parametros.append('ajax', '1');

            const boton = formularioAnimal.querySelector('button[type="submit"]');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Guardando...';
            }

            try {
                const respuesta = await fetch(formularioAnimal.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: parametros
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok || !resultado.success) {
                    throw new Error(
                        resultado.error || 'No se pudo actualizar el animal'
                    );
                }

                // Actualizar el nombre del animal
                const titulo = formularioAnimal.querySelector('.detalle-nombre');

                if (titulo) {
                    titulo.textContent = resultado.nombre;
                }

                // Actualizar la fotografía
                const imagen = formularioAnimal.querySelector('.imagen-animal');

                if (imagen) {
                    imagen.src = resultado.fotografia
                        ? (
                            resultado.fotografia.startsWith('/')
                                ? resultado.fotografia
                                : '/uploads/animales/' + resultado.fotografia.replace(/^animales\//, '')
                        )
                        : '/assets/img/LogoPawtnersFurever2.png';

                    imagen.onerror = () => {
                        imagen.onerror = null;
                        imagen.src = '/assets/img/LogoPawtnersFurever2.png';
                    };
                }

                // Mostrar confirmación
                let mensaje = formularioAnimal.querySelector('.success');

                if (!mensaje) {
                    mensaje = document.createElement('p');
                    mensaje.classList.add('success');
                    mensaje.setAttribute('aria-live', 'polite');
                    boton.parentElement.insertBefore(mensaje, boton);
                }

                mensaje.textContent = resultado.message;

            } catch (error) {
                console.error(error);

                let mensaje = formularioAnimal.querySelector('.errors');

                if (!mensaje) {
                    mensaje = document.createElement('p');
                    mensaje.classList.add('errors');
                    mensaje.setAttribute('aria-live', 'polite');
                    formularioAnimal.prepend(mensaje);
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


    // Crear animal
    const formularioCrear = document.getElementById('formulario-crear-animal');

    if (formularioCrear) {

        formularioCrear.addEventListener('submit', async (event) => {
            event.preventDefault();

            const boton = formularioCrear.querySelector('button[type="submit"]');
            const datos = new FormData(formularioCrear);

            datos.append('ajax', '1');

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Creando...';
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
                        resultado.error || 'No se pudo crear el animal'
                    ];

                    throw new Error(errores.join('\n'));
                }

                window.location.assign(resultado.redirect);

            } catch (error) {
                console.error(error);

                let mensaje = formularioCrear.querySelector('.errores-ajax');

                if (!mensaje) {
                    mensaje = document.createElement('div');
                    mensaje.classList.add('contenedor-errores', 'errores-ajax');
                    mensaje.setAttribute('role', 'alert');
                    formularioCrear.prepend(mensaje);
                }

                mensaje.textContent = error.message;

            } finally {
                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Guardar animal';
                }
            }
        });
    }


    // Eliminar animal
    const formularioEliminar = document.getElementById('formulario-eliminar-animal');

    if (formularioEliminar) {

        formularioEliminar.addEventListener('submit', async (event) => {
            event.preventDefault();

            const confirmar = confirm(
                '¿Estás seguro de que quieres eliminar este animal?'
            );

            if (!confirmar) {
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
                        resultado.error || 'No se pudo eliminar el animal'
                    );
                }

                window.location.assign(resultado.redirect);

            } catch (error) {
                console.error(error);

                let mensaje = formularioEliminar.querySelector('.errores-ajax');

                if (!mensaje) {
                    mensaje = document.createElement('p');
                    mensaje.classList.add('errores-ajax');
                    mensaje.setAttribute('role', 'alert');
                    formularioEliminar.appendChild(mensaje);
                }

                mensaje.textContent = error.message;

                if (boton) {
                    boton.disabled = false;
                    boton.textContent = 'Eliminar animal';
                }
            }
        });
    }

});
