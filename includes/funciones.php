<?php
// Este archivo agrupa todas las funciones que leen datos de la base de datos.
// En lugar de escribir las mismas consultas SQL una y otra vez en cada pagina,
// las definimos aqui una sola vez y las llamamos desde cualquier archivo que las necesite.
// Por ejemplo, index.php y tareas.php ambos necesitan leer tareas, y en lugar de
// repetir el codigo en cada uno, simplemente llaman a las funciones de este archivo.

// Incluimos la conexion para que las funciones puedan hablar con la base de datos
require_once __DIR__ . '/conexion.php';


// Esta funcion devuelve todas las tareas que existen en la base de datos
// Las ordena por fecha de creacion de la mas reciente a la mas antigua
function obtenerTareas() {
    $pdo = obtenerConexion();

    // SELECT * significa "trae todas las columnas de cada tarea"
    // ORDER BY fecha_creacion DESC ordena de mas reciente a mas antigua
    $stmt = $pdo->query("SELECT * FROM tareas ORDER BY fecha_creacion DESC");

    // fetchAll() convierte todos los resultados en un arreglo de PHP que podemos recorrer
    return $stmt->fetchAll();
}


// Esta funcion busca y devuelve una sola tarea segun su ID
// La usamos en formulario.php para cargar los datos de la tarea que se quiere editar
function obtenerTareaPorId($id) {
    $pdo = obtenerConexion();

    // Usamos prepare() en lugar de query() porque necesitamos pasar el ID como dato variable
    // Esto evita ataques de inyeccion SQL igual que en los archivos de acciones
    $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id = ?");
    $stmt->execute([$id]);

    // fetch() devuelve solo una fila, que es la tarea con ese ID
    return $stmt->fetch();
}


// Esta funcion cuenta las tareas agrupadas por diferentes criterios
// La usamos en index.php para mostrar los numeros en las tarjetas de resumen
function contarTareas() {
    $pdo = obtenerConexion();

    // COUNT(*) cuenta cuantas filas hay que cumplan con la condicion
    // fetchColumn() devuelve solo el primer valor del resultado, que es ese numero

    // Contamos el total de tareas sin importar estado ni prioridad
    $total = $pdo->query("SELECT COUNT(*) FROM tareas")->fetchColumn();

    // Contamos solo las tareas que estan pendientes
    $pendientes = $pdo->query("SELECT COUNT(*) FROM tareas WHERE estado = 'pendiente'")->fetchColumn();

    // Contamos solo las tareas que estan completadas
    $completadas = $pdo->query("SELECT COUNT(*) FROM tareas WHERE estado = 'completada'")->fetchColumn();

    // Contamos las tareas que tienen prioridad alta y ademas siguen pendientes
    $alta = $pdo->query("SELECT COUNT(*) FROM tareas WHERE prioridad = 'alta' AND estado = 'pendiente'")->fetchColumn();

    // compact() toma los nombres de las variables y las empaca en un solo arreglo
    // Es lo mismo que escribir: return ['total' => $total, 'pendientes' => $pendientes, ...]
    return compact('total', 'pendientes', 'completadas', 'alta');
}
?>