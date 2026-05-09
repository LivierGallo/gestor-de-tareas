<?php
// Este archivo muestra todas las tareas guardadas en la base de datos dentro de una tabla.
// Desde aqui el usuario puede ver el listado completo, filtrar las tareas por estado
// o prioridad, buscar por titulo, editar cualquier tarea o eliminarla.
// Es la pagina mas completa del sitio porque concentra todas las operaciones del CRUD
// excepto crear, que tiene su propio formulario.

// Incluimos las funciones para poder leer datos de la base de datos
require_once 'includes/funciones.php';

// Traemos todas las tareas de la base de datos y las guardamos en $tareas
// $tareas es un arreglo donde cada elemento es una tarea con todos sus datos
$tareas = obtenerTareas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tareas - Gestor de Tareas</title>

    <!-- Cargamos Bootstrap desde internet para los estilos y componentes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Cargamos nuestros estilos personalizados -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- NAVBAR -->
<!-- Barra de navegacion que aparece en todas las paginas -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gestor de Tareas</a>

        <!-- Boton que solo aparece en celular para desplegar el menu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <!-- active resalta este enlace porque estamos en tareas.php -->
                    <a class="nav-link active" href="tareas.php">Mis Tareas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulario.php">Nueva Tarea</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ENCABEZADO -->
<!-- Titulo de la pagina y boton de nueva tarea alineados en los extremos -->
<div class="container mt-5 mb-4">
    <!-- d-flex y justify-content-between ponen el titulo a la izquierda y el boton a la derecha -->
    <!-- flex-wrap permite que en celular se acomoden uno debajo del otro -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1">Mis Tareas</h2>
            <p class="text-muted mb-0">Aqui puedes ver, editar y eliminar todas tus tareas.</p>
        </div>
        <a href="formulario.php" class="btn btn-primary">+ Nueva Tarea</a>
    </div>
</div>

<!-- FILTROS -->
<!-- Tres controles que permiten filtrar la tabla sin recargar la pagina -->
<!-- La logica de filtrado la maneja JavaScript en scripts.js -->
<div class="container mb-4">
    <div class="card border-0 shadow-sm p-3">
        <div class="row g-2 align-items-end">

            <!-- Filtro por estado: muestra todas, solo pendientes o solo completadas -->
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">Filtrar por estado</label>
                <select class="form-select" id="filtroEstado">
                    <option value="todos">Todos</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="completada">Completada</option>
                </select>
            </div>

            <!-- Filtro por prioridad: muestra todas, solo alta, media o baja -->
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">Filtrar por prioridad</label>
                <select class="form-select" id="filtroPrioridad">
                    <option value="todos">Todas</option>
                    <option value="alta">Alta</option>
                    <option value="media">Media</option>
                    <option value="baja">Baja</option>
                </select>
            </div>

            <!-- Buscador por titulo: filtra las filas segun lo que escribe el usuario -->
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">Buscar por titulo</label>
                <input type="text" class="form-control" id="buscarTitulo" placeholder="Escribe para buscar...">
            </div>

        </div>
    </div>
</div>

<!-- MENSAJE SI NO HAY TAREAS -->
<!-- empty() revisa si el arreglo $tareas esta vacio, es decir si no hay ninguna tarea guardada -->
<?php if (empty($tareas)): ?>
<div class="container">
    <div class="alert alert-info text-center" role="alert">
        No hay tareas registradas todavia. <a href="formulario.php" class="alert-link">Crea tu primera tarea aqui.</a>
    </div>
</div>

<?php else: ?>
<!-- Si si hay tareas mostramos la tabla completa -->

<!-- TABLA DE TAREAS -->
<div class="container mb-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <!-- table-responsive hace que la tabla tenga scroll horizontal en celular -->
            <!-- para que no se rompa el diseño en pantallas pequenas -->
            <div class="table-responsive">
                <table class="table tabla-tareas mb-0" id="tablaTareas">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titulo</th>
                            <th>Descripcion</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- foreach recorre el arreglo $tareas y por cada tarea genera una fila -->
                        <?php foreach ($tareas as $tarea): ?>

                        <!-- Guardamos el estado, prioridad y titulo en atributos data de la fila -->
                        <!-- JavaScript los lee para saber si mostrar u ocultar la fila al filtrar -->
                        <!-- strtolower convierte el titulo a minusculas para que el filtro no distinga mayusculas -->
                        <tr
                            data-estado="<?= htmlspecialchars($tarea['estado']) ?>"
                            data-prioridad="<?= htmlspecialchars($tarea['prioridad']) ?>"
                            data-titulo="<?= htmlspecialchars(strtolower($tarea['titulo'])) ?>"
                        >
                            <!-- Numero de ID de la tarea -->
                            <td class="align-middle"><?= $tarea['id'] ?></td>

                            <!-- Titulo en negritas -->
                            <td class="align-middle fw-semibold"><?= htmlspecialchars($tarea['titulo']) ?></td>

                            <!-- Descripcion con ancho maximo para que no rompa el diseño -->
                            <!-- El ?? '-' significa: si la descripcion esta vacia muestra un guion -->
                            <td class="align-middle text-muted" style="max-width:220px;">
                                <?= htmlspecialchars($tarea['descripcion'] ?? '-') ?>
                            </td>

                            <!-- Badge de prioridad con color segun su valor -->
                            <!-- badge-<?= $tarea['prioridad'] ?> genera una clase como badge-alta, badge-media o badge-baja -->
                            <!-- Esas clases estan definidas en estilos.css con sus colores correspondientes -->
                            <td class="align-middle">
                                <span class="badge-prioridad badge-<?= $tarea['prioridad'] ?>">
                                    <!-- ucfirst pone la primera letra en mayuscula, ejemplo: alta -> Alta -->
                                    <?= ucfirst($tarea['prioridad']) ?>
                                </span>
                            </td>

                            <!-- Badge de estado con color segun su valor, igual que la prioridad -->
                            <td class="align-middle">
                                <span class="badge-estado badge-<?= $tarea['estado'] ?>">
                                    <?= ucfirst($tarea['estado']) ?>
                                </span>
                            </td>

                            <!-- Fecha de creacion, white-space:nowrap evita que se parta en dos lineas -->
                            <td class="align-middle text-muted" style="white-space:nowrap;">
                                <?= $tarea['fecha_creacion'] ?>
                            </td>

                            <!-- Botones de accion para cada tarea -->
                            <td class="align-middle" style="white-space:nowrap;">

                                <!-- El boton Editar lleva al formulario pasando el ID de la tarea en la URL -->
                                <!-- formulario.php lo detecta y carga los datos de esa tarea para editarlos -->
                                <a href="formulario.php?id=<?= $tarea['id'] ?>"
                                   class="btn btn-sm btn-outline-primary btn-accion me-1">
                                   Editar
                                </a>

                                <!-- El boton Eliminar no borra de inmediato, primero abre el modal de confirmacion -->
                                <!-- Guardamos el ID y el titulo en atributos data para que JavaScript los pueda leer -->
                                <button
                                    class="btn btn-sm btn-outline-danger btn-accion btn-eliminar"
                                    data-id="<?= $tarea['id'] ?>"
                                    data-titulo="<?= htmlspecialchars($tarea['titulo']) ?>">
                                    Eliminar
                                </button>
                            </td>
                        </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Aqui JavaScript escribe el texto "Mostrando X de Y tareas" al aplicar los filtros -->
    <div class="mt-3 text-muted" id="contadorResultados"></div>
</div>

<?php endif; ?>

<!-- MODAL DE CONFIRMACION PARA ELIMINAR -->
<!-- Un modal es una ventana emergente que aparece encima del contenido de la pagina -->
<!-- Este modal esta oculto por defecto y JavaScript lo muestra cuando el usuario hace clic en Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Encabezado del modal con fondo rojo para indicar que es una accion peligrosa -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar eliminacion</h5>
                <!-- Boton X para cerrar el modal