<?php
// Este archivo se encarga de recibir los datos de una tarea nueva y guardarla en la base de datos.
// No se abre directamente en el navegador, JavaScript lo llama "por detras" de forma invisible
// cuando el usuario llena el formulario y hace clic en el boton "Crear Tarea".

// Incluimos el archivo de conexion para poder hablar con la base de datos
require_once '../includes/conexion.php';

// Le decimos al navegador que la respuesta que vamos a mandar es en formato JSON
// JSON es como un diccionario de datos que JavaScript puede leer facilmente
header('Content-Type: application/json');

// JavaScript nos manda los datos del formulario en formato JSON
// Con esto los leemos y los convertimos en un arreglo de PHP que podemos usar
$datos = json_decode(file_get_contents('php://input'), true);

// Sacamos cada dato del arreglo y le quitamos espacios de mas al inicio y al final
// El ?? '' significa: si ese dato no existe, usa una cadena vacia en su lugar
$titulo      = trim($datos['titulo'] ?? '');
$descripcion = trim($datos['descripcion'] ?? '');
$prioridad   = trim($datos['prioridad'] ?? '');
$estado      = trim($datos['estado'] ?? '');

// Revisamos que los campos obligatorios no esten vacios
// La descripcion no se revisa porque es opcional
if (empty($titulo) || empty($prioridad) || empty($estado)) {
    // Si falta algo, mandamos un mensaje de error en formato JSON y detenemos el script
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

// Obtenemos la fecha actual del servidor en formato año-mes-dia (ejemplo: 2024-05-08)
$fecha = date('Y-m-d');

// El try-catch sirve para intentar algo y si falla, atrapar el error sin que explote la pagina
try {
    // Abrimos la conexion a la base de datos usando la funcion que hicimos en conexion.php
    $pdo = obtenerConexion();

    // Preparamos la consulta SQL para insertar una nueva fila en la tabla tareas
    // Los signos de interrogacion son espacios en blanco que se rellenan despues con datos reales
    // Esto se hace asi para evitar ataques de inyeccion SQL (alguien que meta codigo malicioso)
    $stmt = $pdo->prepare(
        "INSERT INTO tareas (titulo, descripcion, prioridad, estado, fecha_creacion)
         VALUES (?, ?, ?, ?, ?)"
    );

    // Ejecutamos la consulta rellenando los espacios en blanco con los datos del usuario
    // El orden del arreglo debe coincidir con el orden de los signos de interrogacion
    $stmt->execute([$titulo, $descripcion, $prioridad, $estado, $fecha]);

    // Si todo salio bien, mandamos una respuesta de exito que JavaScript va a leer
    echo json_encode(['exito' => true, 'mensaje' => 'Tarea creada correctamente.']);

} catch (PDOException $e) {
    // Si algo fallo con la base de datos, mandamos el mensaje de error
    echo json_encode(['exito' => false, 'mensaje' => 'Error al guardar: ' . $e->getMessage()]);
}
?>