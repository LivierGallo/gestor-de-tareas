<?php
// Este archivo sirve para dos cosas en una: crear tareas nuevas y editar tareas existentes.
// Si se abre normal (formulario.php) muestra el formulario vacio para crear una tarea.
// Si se abre con un ID en la URL (formulario.php?id=3) carga los datos de esa tarea
// y los pone en el formulario para que el usuario los pueda modificar.
// PHP decide cual de los dos modos usar segun si viene o no un ID en la URL.

require_once 'includes/funciones.php';

// Estas dos variables controlan el modo en que se abre el formulario
$esEdicion = false; // Por defecto asumimos que es creacion
$tarea = null;      // Por defecto no hay tarea cargada

// Revisamos si en la URL viene un parametro llamado "id"
// isset() revisa si existe y is_numeric() revisa que sea un numero
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    // Buscamos la tarea en la base de datos usando ese ID
    // El (int) convierte el valor a numero entero por seguridad
    $tarea = obtenerTareaPorId((int)$_GET['id']);

    // Si la tarea existe en la base de datos activamos el modo edicion
    // Si no existe (ID inventado) nos quedamos en modo creacion
    if ($tarea) {
        $esEdicion = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- El titulo de la pestana del navegador cambia segun el modo -->
    <title><?= $esEdicion ? 'Editar Tarea' : 'Nueva Tarea' ?> - Gestor de Tareas</title>

    <!-- Cargamos Bootstrap desde internet para los estilos y componentes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Cargamos nuestros estilos personalizados -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- NAVBAR -->
<!-- Es el mismo navbar que aparece en todas las paginas para mantener consistencia -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gestor de Tareas</a>

        <!-- Este boton solo aparece en pantallas pequenas como celular -->
        <!-- Al hacer clic despliega el menu que en pantallas grandes siempre esta visible -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tareas.php">Mis Tareas</a>
                </li>
                <li class="nav-item">
                    <!-- active resalta este enlace en el navbar para indicar en que pagina estamos -->
                    <a class="nav-link active" href="formulario.php">Nueva Tarea</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<div class="container mt-5 mb-5">
    <!-- justify-content-center centra el formulario horizontalmente en la pagina -->
    <div class="row justify-content-center">
        <!-- En celular ocupa todo el ancho, en tablet 8 columnas, en escritorio 6 columnas -->
        <div class="col-12 col-md-8 col-lg-6">

            <!-- MIGAS DE PAN -->
            <!-- Son los enlaces de navegacion que muestran en que parte del sitio estamos -->
            <!-- Ejemplo: Inicio > Mis Tareas > Nueva Tarea -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="tareas.php">Mis Tareas</a></li>
                    <!-- El ultimo elemento no es un enlace, muestra donde estamos ahora -->
                    <li class="breadcrumb-item active">
                        <?= $esEdicion ? 'Editar Tarea' : 'Nueva Tarea' ?>
                    </li>
                </ol>
            </nav>

            <!-- TARJETA DEL FORMULARIO -->
            <div class="card card-formulario">

                <!-- El encabezado de la tarjeta cambia segun el modo -->
                <div class="card-header bg-dark text-white">
                    <?= $esEdicion ? 'Editar Tarea' : 'Crear Nueva Tarea' ?>
                </div>

                <div class="card-body p-4">

                    <!-- Esta alerta esta oculta por defecto (d-none) -->
                    <!-- JavaScript la hace visible y le pone texto cuando hay errores de validacion -->
                    <div id="alertaError" class="alert alert-danger d-none" role="alert"></div>

                    <!-- CAMPO TITULO -->
                    <div id="campoTitulo" class="mb-3">
                        <label for="titulo" class="form-label fw-semibold">
                            Titulo <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="titulo"
                            name="titulo"
                            maxlength="100"
                            placeholder="Escribe el titulo de la tarea"
                            <?php
                            // Si es edicion ponemos el titulo actual de la tarea en el campo
                            // htmlspecialchars convierte caracteres especiales para evitar problemas
                            // Si es creacion el campo queda vacio
                            ?>
                            value="<?= $esEdicion ? htmlspecialchars($tarea['titulo']) : '' ?>"
                        >
                        <!-- Este mensaje lo muestra Bootstrap cuando JavaScript marca el campo como invalido -->
                        <div class="invalid-feedback">El titulo es obligatorio.</div>
                        <!-- Este contador lo actualiza JavaScript mientras el usuario escribe -->
                        <div class="form-text text-end" id="contadorTitulo">0 / 100</div>
                    </div>

                    <!-- CAMPO DESCRIPCION -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-semibold">Descripcion</label>
                        <!-- textarea es un campo de texto de varias lineas -->
                        <textarea
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            rows="3"
                            maxlength="300"
                            placeholder="Describe la tarea (opcional)"
                        ><?= $esEdicion ? htmlspecialchars($tarea['descripcion']) : '' ?></textarea>
                        <div class="form-text text-end" id="contadorDesc">0 / 300</div>
                    </div>

                    <!-- CAMPO PRIORIDAD -->
                    <div class="mb-3">
                        <label for="prioridad" class="form-label fw-semibold">
                            Prioridad <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="prioridad" name="prioridad">

                            <!-- Esta opcion solo aparece en modo creacion para forzar al usuario a elegir -->
                            <!-- disabled evita que se pueda seleccionar de nuevo una vez que se cambia -->
                            <option value="" disabled <?= !$esEdicion ? 'selected' : '' ?>>
                                Selecciona una prioridad
                            </option>

                            <!-- En modo edicion, la opcion que coincide con la prioridad actual
                                 recibe el atributo selected para que aparezca seleccionada -->
                            <option value="alta"  <?= $esEdicion && $tarea['prioridad'] === 'alta'  ? 'selected' : '' ?>>Alta</option>
                            <option value="media" <?= $esEdicion && $tarea['prioridad'] === 'media' ? 'selected' : '' ?>>Media</option>
                            <option value="baja"  <?= $esEdicion && $tarea['prioridad'] === 'baja'  ? 'selected' : '' ?>>Baja</option>
                        </select>
                        <div class="invalid-feedback">Selecciona una prioridad.</div>
                    </div>

                    <!-- CAMPO ESTADO -->
                    <div class="mb-4">
                        <label for="estado" class="form-label fw-semibold">
                            Estado <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="" disabled <?= !$esEdicion ? 'selected' : '' ?>>
                                Selecciona un estado
                            </option>
                            <option value="pendiente"  <?= $esEdicion && $tarea['estado'] === 'pendiente'  ? 'selected' : '' ?>>Pendiente</option>
                            <option value="completada" <?= $esEdicion && $tarea['estado'] === 'completada' ? 'selected' : '' ?>>Completada</option>
                        </select>
                        <div class="invalid-feedback">Selecciona un estado.</div>
                    </div>

                    <!-- CAMPO OCULTO CON EL ID -->
                    <!-- Este campo solo existe en modo edicion -->
                    <!-- Es invisible para el usuario pero JavaScript lo lee para saber que tarea editar -->
                    <?php if ($esEdicion): ?>
                        <input type="hidden" id="tareaId" value="<?= $tarea['id'] ?>">
                    <?php endif; ?>

                    <!-- BOTONES -->
                    <!-- d-grid hace que los botones ocupen todo el ancho disponible -->
                    <div class="d-grid gap-2">
                        <!-- El texto del boton cambia segun el modo -->
                        <button type="button" class="btn btn-primary btn-lg" id="btnGuardar">
                            <?= $esEdicion ? 'Guardar Cambios' : 'Crear Tarea' ?>
                        </button>
                        <!-- El boton cancelar regresa a la lista de tareas sin guardar nada -->
                        <a href="tareas.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">Gestor de Tareas &mdash; Proyecto Final Programacion Web</p>
    </div>
</footer>

<!-- JavaScript de Bootstrap necesario para que funcionen componentes como el navbar en celular -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Nuestro archivo de JavaScript con toda la interactividad -->
<script src="js/scripts.js"></script>
</body>
</html>