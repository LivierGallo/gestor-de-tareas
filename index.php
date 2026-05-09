<?php
// Este es el archivo principal del sitio, es lo primero que ve el usuario al entrar.
// Su funcion es mostrar una pagina de bienvenida con un resumen visual del estado
// actual de las tareas: cuantas hay en total, cuantas estan pendientes, cuantas
// completadas y cuantas son de alta prioridad. Esos numeros se leen en tiempo real
// desde la base de datos cada vez que alguien entra a esta pagina.

// Incluimos las funciones para poder leer datos de la base de datos
require_once 'includes/funciones.php';

// Llamamos a la funcion que cuenta las tareas y guardamos los resultados en $conteo
// $conteo es un arreglo que contiene: total, pendientes, completadas y alta
$conteo = contarTareas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas</title>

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
                <!-- active resalta este enlace porque estamos en index.php -->
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tareas.php">Mis Tareas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulario.php">Nueva Tarea</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<!-- Bloque grande de bienvenida con fondo degradado que aparece al inicio de la pagina -->
<section class="hero-section">
    <div class="container text-center">
        <h1>Gestor de Tareas</h1>
        <p class="mb-4">Organiza, prioriza y completa tus tareas de forma sencilla.</p>
        <!-- Dos botones principales para las acciones mas comunes -->
        <a href="formulario.php" class="btn btn-primary btn-lg me-2">Nueva Tarea</a>
        <a href="tareas.php" class="btn btn-outline-light btn-lg">Ver Todas</a>
    </div>
</section>

<!-- TARJETAS DE RESUMEN -->
<!-- Cuatro tarjetas que muestran numeros reales leidos desde la base de datos -->
<div class="container mb-5">
    <h4 class="mb-4 fw-semibold">Resumen general</h4>

    <!-- row g-4 crea una fila con espacio entre las tarjetas -->
    <div class="row g-4">

        <!-- Cada tarjeta ocupa todo el ancho en celular, la mitad en tablet y un cuarto en escritorio -->

        <!-- TARJETA: Total de tareas -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-resumen p-4">
                <!-- d-flex y justify-content-between ponen el numero y el icono en extremos opuestos -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <!-- Mostramos el numero que trajo contarTareas() desde la base de datos -->
                        <div class="numero text-dark"><?= $conteo['total'] ?></div>
                        <div class="etiqueta">Total de tareas</div>
                    </div>
                    <!-- &#128203; es el codigo HTML del icono de clipboard -->
                    <div class="icono-card text-secondary">&#128203;</div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Tareas pendientes -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-resumen p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="numero text-warning"><?= $conteo['pendientes'] ?></div>
                        <div class="etiqueta">Pendientes</div>
                    </div>
                    <!-- &#9201; es el icono de reloj -->
                    <div class="icono-card text-warning">&#9201;</div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Tareas completadas -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-resumen p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="numero text-success"><?= $conteo['completadas'] ?></div>
                        <div class="etiqueta">Completadas</div>
                    </div>
                    <!-- &#10003; es el icono de palomita -->
                    <div class="icono-card text-success">&#10003;</div>
                </div>
            </div>
        </div>

        <!-- TARJETA: Tareas de alta prioridad que siguen pendientes -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-resumen p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="numero text-danger"><?= $conteo['alta'] ?></div>
                        <div class="etiqueta">Alta prioridad</div>
                    </div>
                    <!-- &#9888; es el icono de advertencia -->
                    <div class="icono-card text-danger">&#9888;</div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- SECCION INFORMATIVA -->
<!-- Tres tarjetas que explican las funciones principales del sistema -->
<div class="container mb-5">
    <div class="row g-4">

        <!-- TARJETA: Crear tareas -->
        <div class="col-md-4">
            <!-- h-100 hace que todas las tarjetas tengan la misma altura sin importar su contenido -->
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <div style="font-size:2rem;" class="mb-3 text-primary">&#43;</div>
                <h5 class="fw-bold">Crear tareas</h5>
                <p class="text-muted">Agrega nuevas tareas con titulo, descripcion, prioridad y estado en segundos.</p>
                <!-- mt-auto empuja el boton hasta abajo para que quede alineado con los otros -->
                <a href="formulario.php" class="btn btn-sm btn-outline-primary mt-auto">Crear ahora</a>
            </div>
        </div>

        <!-- TARJETA: Editar tareas -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <!-- &#9998; es el icono de lapiz -->
                <div style="font-size:2rem;" class="mb-3 text-success">&#9998;</div>
                <h5 class="fw-bold">Editar y actualizar</h5>
                <p class="text-muted">Modifica cualquier tarea cuando cambien tus prioridades o necesites corregir informacion.</p>
                <a href="tareas.php" class="btn btn-sm btn-outline-success mt-auto">Ver tareas</a>
            </div>
        </div>

        <!-- TARJETA: Eliminar tareas -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <!-- &#128465; es el icono de bote de basura -->
                <div style="font-size:2rem;" class="mb-3 text-danger">&#128465;</div>
                <h5 class="fw-bold">Eliminar tareas</h5>
                <p class="text-muted">Elimina las tareas que ya no necesitas para mantener tu lista limpia y organizada.</p>
                <a href="tareas.php" class="btn btn-sm btn-outline-danger mt-auto">Gestionar</a>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<!-- Pie de pagina que aparece en todas las paginas -->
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