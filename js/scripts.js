// Este archivo contiene toda la interactividad del sitio.
// Se carga en todas las paginas pero cada seccion del codigo revisa primero
// si los elementos que necesita existen en la pagina actual antes de ejecutarse.
// Por ejemplo, el codigo del formulario solo corre si encuentra el boton "Guardar",
// y el codigo de los filtros solo corre si encuentra la tabla de tareas.
// Asi un solo archivo sirve para todas las paginas sin causar errores.

// Esperamos a que toda la pagina termine de cargar antes de ejecutar cualquier cosa
// Esto es importante porque si el codigo corre antes de que existan los elementos
// en la pagina, no los va a encontrar y va a dar error
document.addEventListener('DOMContentLoaded', function () {


    // =========================================================
    // CONTADORES DE CARACTERES EN EL FORMULARIO
    // =========================================================
    // Estos contadores muestran cuantos caracteres ha escrito el usuario
    // y cuantos le quedan disponibles, por ejemplo "23 / 100"

    // Buscamos el campo de titulo y el campo de descripcion en la pagina
    const inputTitulo = document.getElementById('titulo');
    const inputDesc   = document.getElementById('descripcion');

    // Solo ejecutamos este bloque si el campo de titulo existe en la pagina actual
    // porque este codigo solo aplica en formulario.php
    if (inputTitulo) {
        const contadorTitulo = document.getElementById('contadorTitulo');

        // Mostramos el conteo inicial, util cuando se edita una tarea que ya tiene texto
        contadorTitulo.textContent = inputTitulo.value.length + ' / 100';

        // Cada vez que el usuario escribe algo en el campo, actualizamos el contador
        inputTitulo.addEventListener('input', function () {
            contadorTitulo.textContent = this.value.length + ' / 100';
        });
    }

    // Hacemos lo mismo para el campo de descripcion
    if (inputDesc) {
        const contadorDesc = document.getElementById('contadorDesc');
        contadorDesc.textContent = inputDesc.value.length + ' / 300';

        inputDesc.addEventListener('input', function () {
            contadorDesc.textContent = this.value.length + ' / 300';
        });
    }


    // =========================================================
    // VALIDACION Y ENVIO DEL FORMULARIO (CREAR / EDITAR)
    // =========================================================
    // Este bloque se encarga de revisar que el formulario este bien llenado
    // y de mandar los datos al servidor cuando el usuario hace clic en guardar.
    // Funciona tanto para crear una tarea nueva como para editar una existente.

    // Buscamos el boton de guardar en la pagina
    const btnGuardar = document.getElementById('btnGuardar');

    // Solo ejecutamos este bloque si el boton existe, es decir si estamos en formulario.php
    if (btnGuardar) {

        // Cuando el usuario hace clic en el boton de guardar ejecutamos esta funcion
        btnGuardar.addEventListener('click', function () {

            // Obtenemos referencias a todos los campos del formulario
            const titulo      = document.getElementById('titulo');
            const prioridad   = document.getElementById('prioridad');
            const estado      = document.getElementById('estado');
            const alertaError = document.getElementById('alertaError');

            // tareaId solo existe cuando estamos editando una tarea, no cuando la estamos creando
            // Si este elemento existe sabemos que es una edicion, si no existe es una creacion
            const tareaIdEl = document.getElementById('tareaId');

            // Limpiamos cualquier error que haya quedado de un intento anterior
            alertaError.classList.add('d-none');
            alertaError.textContent = '';
            titulo.classList.remove('is-invalid');
            prioridad.classList.remove('is-invalid');
            estado.classList.remove('is-invalid');

            // Usamos estas variables para ir acumulando si hay errores y cuales son
            let hayError = false;
            let mensajes = [];

            // Revisamos que el titulo no este vacio
            // trim() elimina espacios al inicio y al final para que " " no cuente como texto
            if (titulo.value.trim() === '') {
                // is-invalid es una clase de Bootstrap que pone el campo en rojo
                titulo.classList.add('is-invalid');
                mensajes.push('El titulo es obligatorio.');
                hayError = true;
            }

            // Revisamos que el usuario haya seleccionado una prioridad
            if (prioridad.value === '' || prioridad.value === null) {
                prioridad.classList.add('is-invalid');
                mensajes.push('Debes seleccionar una prioridad.');
                hayError = true;
            }

            // Revisamos que el usuario haya seleccionado un estado
            if (estado.value === '' || estado.value === null) {
                estado.classList.add('is-invalid');
                mensajes.push('Debes seleccionar un estado.');
                hayError = true;
            }

            // Si encontramos algun error mostramos los mensajes y detenemos todo
            if (hayError) {
                // join(' ') une todos los mensajes de error en un solo texto separado por espacios
                alertaError.textContent = mensajes.join(' ');
                alertaError.classList.remove('d-none');

                // Hacemos scroll automatico para que el usuario vea el mensaje de error
                alertaError.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // return detiene la ejecucion aqui, no se manda nada al servidor
                return;
            }

            // Si llegamos aqui es porque no hay errores, preparamos los datos para mandarlos
            const datos = {
                titulo:      titulo.value.trim(),
                descripcion: document.getElementById('descripcion').value.trim(),
                prioridad:   prioridad.value,
                estado:      estado.value
            };

            // Si tareaId existe en la pagina es porque estamos editando una tarea existente
            // En ese caso agregamos el ID a los datos para que editar.php sepa cual tarea modificar
            const esEdicion = tareaIdEl !== null;
            if (esEdicion) {
                // parseInt convierte el texto del campo a un numero entero
                datos.id = parseInt(tareaIdEl.value);
            }

            // Segun si es edicion o creacion, elegimos a cual archivo PHP mandar los datos
            const url = esEdicion
                ? 'acciones/editar.php'
                : 'acciones/crear.php';

            // Deshabilitamos el boton para que el usuario no lo presione dos veces seguidas
            btnGuardar.disabled = true;
            btnGuardar.textContent = 'Guardando...';

            // fetch es la forma en que JavaScript manda datos al servidor sin recargar la pagina
            // Le decimos la URL a donde mandar los datos, el metodo POST y los datos en formato JSON
            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos) // JSON.stringify convierte el objeto de JS a texto JSON
            })
            // Cuando el servidor responde, convertimos esa respuesta de texto JSON a objeto de JS
            .then(function (respuesta) {
                return respuesta.json();
            })
            // Con la respuesta ya convertida revisamos si todo salio bien o hubo un error
            .then(function (resultado) {
                if (resultado.exito) {
                    // Si salio bien redirigimos a tareas.php pasando el mensaje de exito en la URL
                    // encodeURIComponent convierte caracteres especiales para que quepan en una URL
                    window.location.href = 'tareas.php?mensaje=' +
                        encodeURIComponent(resultado.mensaje);
                } else {
                    // Si el servidor reporto un error lo mostramos y volvemos a activar el boton
                    alertaError.textContent = resultado.mensaje;
                    alertaError.classList.remove('d-none');
                    btnGuardar.disabled = false;
                    btnGuardar.textContent = esEdicion ? 'Guardar Cambios' : 'Crear Tarea';
                }
            })
            // Este catch atrapa errores de red, por ejemplo si el servidor no responde
            .catch(function () {
                alertaError.textContent = 'Ocurrio un error de conexion. Intenta de nuevo.';
                alertaError.classList.remove('d-none');
                btnGuardar.disabled = false;
                btnGuardar.textContent = esEdicion ? 'Guardar Cambios' : 'Crear Tarea';
            });
        });
    }


    // =========================================================
    // MENSAJE DE EXITO EN TAREAS.PHP
    // =========================================================
    // Cuando se crea, edita o elimina una tarea, el servidor manda un mensaje en la URL
    // Este bloque lo detecta, crea una alerta verde y la muestra en la pagina
    // Luego limpia el mensaje de la URL para que no aparezca si el usuario recarga la pagina

    // URLSearchParams nos permite leer los parametros que vienen en la URL
    // Por ejemplo de tareas.php?mensaje=Tarea creada, extrae "Tarea creada"
    const params  = new URLSearchParams(window.location.search);
    const mensaje = params.get('mensaje');

    // Solo hacemos esto si realmente hay un mensaje en la URL
    if (mensaje) {
        // Creamos un elemento div nuevo que sera la alerta verde
        const alerta = document.createElement('div');

        // Le asignamos las clases de Bootstrap para que se vea como una alerta verde con boton X
        alerta.className = 'alert alert-success alert-dismissible fade show container mt-3';
        alerta.setAttribute('role', 'alert');

        // Ponemos el mensaje dentro de la alerta y agregamos el boton para cerrarla
        alerta.innerHTML = mensaje +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';

        // Buscamos el contenedor principal de la pagina para insertar la alerta antes de el
        const encabezado = document.querySelector('.container.mt-5');
        if (encabezado) {
            encabezado.parentNode.insertBefore(alerta, encabezado);
        }

        // Limpiamos el parametro de la URL sin recargar la pagina
        // Asi si el usuario recarga, la alerta no vuelve a aparecer
        window.history.replaceState({}, document.title, 'tareas.php');
    }


    // =========================================================
    // MODAL DE CONFIRMACION PARA ELIMINAR
    // =========================================================
    // Cuando el usuario hace clic en "Eliminar" en la tabla, no borramos la tarea de inmediato
    // Primero mostramos un modal de confirmacion para evitar borrados accidentales
    // Si el usuario confirma, mandamos el ID al servidor para que elimine la tarea

    // Buscamos todos los botones de eliminar que existen en la tabla
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');

    // Le ponemos un evento de clic a cada boton de eliminar
    botonesEliminar.forEach(function (btn) {
        btn.addEventListener('click', function () {

            // Leemos el ID y el titulo de la tarea desde los atributos data del boton
            // Estos atributos los pusimos en tareas.php al generar la tabla con PHP
            const id     = this.getAttribute('data-id');
            const titulo = this.getAttribute('data-titulo');

            // Ponemos el titulo de la tarea en el modal para que el usuario sepa cual va a borrar
            document.getElementById('tituloEliminar').textContent = '"' + titulo + '"';

            // Buscamos el boton de confirmar dentro del modal
            const btnConfirmar = document.getElementById('btnConfirmarEliminar');

            // Clonamos el boton y lo reemplazamos por el clon para limpiar eventos anteriores
            // Esto evita que si el usuario abre el modal varias veces se acumulen eventos
            // y se intente eliminar varias tareas a la vez con un solo clic
            const btnNuevo = btnConfirmar.cloneNode(true);
            btnConfirmar.parentNode.replaceChild(btnNuevo, btnConfirmar);

            // Le ponemos el evento de clic al boton nuevo de confirmar
            btnNuevo.addEventListener('click', function () {

                // Mandamos el ID de la tarea a eliminar.php usando fetch
                fetch('acciones/eliminar.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: parseInt(id) })
                })
                .then(function (respuesta) {
                    return respuesta.json();
                })
                .then(function (resultado) {
                    if (resultado.exito) {
                        // Si se elimino correctamente redirigimos con el mensaje de exito
                        window.location.href = 'tareas.php?mensaje=' +
                            encodeURIComponent(resultado.mensaje);
                    }
                });
            });

            // Mostramos el modal de confirmacion usando Bootstrap
            const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
            modal.show();
        });
    });


    // =========================================================
    // FILTROS DE LA TABLA EN TAREAS.PHP
    // =========================================================
    // Esta seccion permite al usuario filtrar las tareas de la tabla en tiempo real
    // sin tener que recargar la pagina. Cuando el usuario cambia un filtro o escribe
    // en el buscador, la funcion aplicarFiltros revisa cada fila de la tabla y decide
    // si mostrarla u ocultarla segun los criterios seleccionados.

    // Buscamos los tres controles de filtro y la tabla
    const filtroEstado    = document.getElementById('filtroEstado');
    const filtroPrioridad = document.getElementById('filtroPrioridad');
    const buscarTitulo    = document.getElementById('buscarTitulo');
    const tabla           = document.getElementById('tablaTareas');

    // Solo ejecutamos este bloque si la tabla existe, es decir si estamos en tareas.php
    // y ademas hay tareas para mostrar
    if (tabla) {
        const contadorResultados = document.getElementById('contadorResultados');

        // Esta funcion revisa cada fila de la tabla y la muestra u oculta segun los filtros
        function aplicarFiltros() {
            // Obtenemos todas las filas del cuerpo de la tabla
            const filas = tabla.querySelectorAll('tbody tr');

            // Leemos los valores actuales de los tres filtros
            const valorEstado = filtroEstado.value;
            const valorPrior  = filtroPrioridad.value;

            // toLowerCase convierte el texto a minusculas para que la busqueda no distinga
            // entre mayusculas y minusculas, por ejemplo "TAREA" y "tarea" dan el mismo resultado
            const valorBuscar = buscarTitulo.value.toLowerCase().trim();

            // Contador de filas que pasan todos los filtros
            let visibles = 0;

            // Revisamos cada fila de la tabla una por una
            filas.forEach(function (fila) {

                // Leemos los atributos data de cada fila que pusimos en tareas.php con PHP
                const estado    = fila.getAttribute('data-estado');
                const prioridad = fila.getAttribute('data-prioridad');
                const titulo    = fila.getAttribute('data-titulo');

                // Revisamos si la fila pasa cada uno de los tres filtros
                // Si el filtro esta en "todos" dejamos pasar cualquier valor
                const pasaEstado  = valorEstado === 'todos' || estado === valorEstado;
                const pasaPrior   = valorPrior  === 'todos' || prioridad === valorPrior;

                // includes revisa si el titulo de la fila contiene el texto que escribio el usuario
                const pasaBuscar  = titulo.includes(valorBuscar);

                // Si la fila pasa los tres filtros la mostramos, si no la ocultamos
                if (pasaEstado && pasaPrior && pasaBuscar) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });

            // Actualizamos el texto que muestra cuantas tareas se estan viendo
            contadorResultados.textContent =
                'Mostrando ' + visibles + ' de ' + filas.length + ' tareas.';
        }

        // Ejecutamos aplicarFiltros cada vez que el usuario cambia alguno de los filtros
        filtroEstado.addEventListener('change', aplicarFiltros);
        filtroPrioridad.addEventListener('change', aplicarFiltros);

        // 'input' se dispara con cada letra que el usuario escribe en el buscador
        buscarTitulo.addEventListener('input', aplicarFiltros);

        // Ejecutamos los filtros una vez al cargar la pagina para mostrar el contador inicial
        aplicarFiltros();
    }

});