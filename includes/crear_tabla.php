<?php
// Este archivo crea la tabla "tareas" dentro de la base de datos por primera vez.
// Solo se ejecuta una vez al inicio del proyecto entrando a su URL en el navegador.
// Despues de eso ya no es necesario volver a ejecutarlo porque la tabla ya existe.
// Si se ejecuta de nuevo no pasa nada malo, simplemente no hace nada porque
// la instruccion IF NOT EXISTS revisa si la tabla ya existe antes de crearla.

// Incluimos la conexion para poder hablar con la base de datos
require_once 'conexion.php';

// Abrimos la conexion usando la funcion que definimos en conexion.php
$pdo = obtenerConexion();

// Escribimos la instruccion SQL que crea la tabla
// Una tabla es como una hoja de Excel: tiene columnas y cada fila es un registro
//Los guiones -- son comentarios de SQL y por eso los use 
$sql = "CREATE TABLE IF NOT EXISTS tareas (

    -- id es el numero unico que identifica cada tarea
    -- AUTOINCREMENT significa que la base de datos lo asigna sola, empieza en 1 y va subiendo
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    -- titulo es el nombre de la tarea, no puede estar vacio (NOT NULL)
    titulo TEXT NOT NULL,

    -- descripcion es opcional, por eso no tiene NOT NULL
    descripcion TEXT,

    -- prioridad solo puede ser alta, media o baja
    -- si no se especifica, la base de datos pone media por defecto
    prioridad TEXT NOT NULL DEFAULT 'media',

    -- estado indica si la tarea esta pendiente o completada
    -- si no se especifica, la base de datos pone pendiente por defecto
    estado TEXT NOT NULL DEFAULT 'pendiente',

    -- fecha_creacion guarda el dia en que se creo la tarea
    -- la llenamos desde PHP con la fecha actual al momento de crear la tarea
    fecha_creacion TEXT NOT NULL
)";

// Ejecutamos la instruccion SQL para que la base de datos cree la tabla
$pdo->exec($sql);

// Mostramos un mensaje en el navegador para confirmar que todo salio bien
echo "Tabla creada correctamente (o ya existia).";
?>