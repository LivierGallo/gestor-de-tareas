<?php
// Este archivo recibe el ID de una tarea y la borra de la base de datos.
// No se abre directamente en el navegador, JavaScript lo llama cuando el usuario
// confirma que quiere eliminar una tarea en el modal de confirmacion de tareas.php.

// Incluimos el archivo de conexion para poder hablar con la base de datos
require_once '../includes/conexion.php';

// Le decimos al navegador que la respuesta que vamos a mandar es en formato JSON
header('Content-Type: application/json');

// Leemos los datos que JavaScript nos manda y los convertimos en un arreglo de PHP
$datos = json_decode(file_get_contents('php://input'), true);

// Sacamos el ID de la tarea que se quiere eliminar y lo convertimos a numero entero
// El (int) es para asegurarnos de que sea un numero y no otra cosa
$id = (int)($datos['id'] ?? 0);

// Revisamos que el ID sea un numero valido mayor a 0
// Si no lo es, algo salio mal y no tiene sentido intentar borrar nada
if ($id <= 0) {
    echo json_encode(['exito' => false, 'mensaje' => 'ID invalido.']);
    exit;
}

// El try-catch sirve para intentar algo y si falla, atrapar el error sin que explote la pagina
try {
    // Abrimos la conexion a la base de datos
    $pdo = obtenerConexion();

    // Preparamos la consulta SQL para eliminar la tarea
    // DELETE FROM tareas borra filas de la tabla tareas
    // El WHERE id = ? es muy importante: sin el se borrarian TODAS las tareas de la tabla
    // Solo queremos borrar la que tenga ese ID especifico
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = ?");

    // Ejecutamos la consulta pasando el ID de la tarea que se va a eliminar
    $stmt->execute([$id]);

    // Si todo salio bien, mandamos una respuesta de exito que JavaScript va a leer
    echo json_encode(['exito' => true, 'mensaje' => 'Tarea eliminada correctamente.']);

} catch (PDOException $e) {
    // Si algo fallo con la base de datos, mandamos el mensaje de error
    echo json_encode(['exito' => false, 'mensaje' => 'Error al eliminar: ' . $e->getMessage()]);
}
?>