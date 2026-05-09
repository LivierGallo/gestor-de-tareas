<?php
// Este archivo se encarga de recibir los datos modificados de una tarea y actualizarlos
// en la base de datos. Funciona de manera muy similar a crear.php pero en lugar de
// agregar una fila nueva, modifica una fila que ya existe.

// La diferencia clave con crear.php es que aqui necesitamos el ID de la tarea
// para saber cual fila de la base de datos hay que modificar. Sin el ID no
// sabriamos que tarea actualizar y podriamos modificar la tarea equivocada.

// Incluimos el archivo de conexion para poder hablar con la base de datos
require_once '../includes/conexion.php';

// Le decimos al navegador que la respuesta que vamos a mandar es en formato JSON
header('Content-Type: application/json');

// Leemos los datos que JavaScript nos manda y los convertimos en un arreglo de PHP
$datos = json_decode(file_get_contents('php://input'), true);

// Sacamos el ID de la tarea que se va a editar y lo convertimos a numero entero
// El (int) es para asegurarnos de que sea un numero y no otra cosa
$id          = (int)($datos['id'] ?? 0);
$titulo      = trim($datos['titulo'] ?? '');
$descripcion = trim($datos['descripcion'] ?? '');
$prioridad   = trim($datos['prioridad'] ?? '');
$estado      = trim($datos['estado'] ?? '');

// Revisamos que el ID sea valido (mayor a 0) y que los campos obligatorios no esten vacios
// Si el ID es 0 o negativo significa que algo salio mal y no debemos continuar
if ($id <= 0 || empty($titulo) || empty($prioridad) || empty($estado)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Faltan campos obligatorios.']);
    exit;
}

// Definimos cuales son los unicos valores validos para prioridad y estado
// Esto es para evitar que alguien mande datos raros a proposito
$valoresPrioridad = ['alta', 'media', 'baja'];
$valoresEstado    = ['pendiente', 'completada'];

// Revisamos que lo que mando el usuario este dentro de los valores permitidos
if (!in_array($prioridad, $valoresPrioridad) || !in_array($estado, $valoresEstado)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Valores invalidos.']);
    exit;
}

// El try-catch sirve para intentar algo y si falla, atrapar el error sin que explote la pagina
try {
    // Abrimos la conexion a la base de datos
    $pdo = obtenerConexion();

    // Preparamos la consulta SQL para actualizar la tarea
    // UPDATE modifica filas que ya existen, a diferencia de INSERT que agrega filas nuevas
    // SET indica que columnas se van a cambiar y con que valores
    // WHERE id = ? es muy importante: le dice a la base de datos que solo modifique
    // la tarea que tenga ese ID especifico. Sin el WHERE se modificarian TODAS las tareas
    $stmt = $pdo->prepare(
        "UPDATE tareas
         SET titulo = ?, descripcion = ?, prioridad = ?, estado = ?
         WHERE id = ?"
    );

    // Ejecutamos la consulta con los datos nuevos
    // Nota que el ID va al final porque en la consulta el WHERE id = ? esta al final
    $stmt->execute([$titulo, $descripcion, $prioridad, $estado, $id]);

    // Si todo salio bien, mandamos una respuesta de exito que JavaScript va a leer
    echo json_encode(['exito' => true, 'mensaje' => 'Tarea actualizada correctamente.']);

} catch (PDOException $e) {
    // Si algo fallo con la base de datos, mandamos el mensaje de error
    echo json_encode(['exito' => false, 'mensaje' => 'Error al actualizar: ' . $e->getMessage()]);
}
?>