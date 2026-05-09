<?php
// Este archivo crea la conexion a la base de datos SQLite.
// No guarda ni lee datos por si solo, solo abre la "puerta" para que otros
// archivos puedan comunicarse con la base de datos.
// Cada vez que un archivo necesite hablar con la base de datos, incluye este
// archivo y llama a la funcion obtenerConexion() para obtener esa conexion lista para usar.

function obtenerConexion() {

    // __DIR__ es una variable especial de PHP que contiene la ruta de la carpeta
    // donde esta este archivo. A partir de ahi subimos una carpeta con /../
    // y entramos a la carpeta db donde esta el archivo de la base de datos.
    // Esto es util porque no importa en que computadora se ejecute el proyecto,
    // la ruta siempre se va a calcular correctamente de forma automatica.
    $ruta = __DIR__ . '/../db/database.db';

    // Intentamos abrir la conexion. Si algo falla, el catch lo atrapa
    try {
        // PDO es la herramienta de PHP para hablar con bases de datos
        // Le indicamos que es una base de datos SQLite y le pasamos la ruta del archivo
        $pdo = new PDO('sqlite:' . $ruta);

        // Le decimos que si hay un error nos lo muestre claramente en lugar de fallar en silencio
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Le decimos que cuando leamos datos los devuelva como un arreglo asociativo
        // es decir que podamos acceder a los datos por nombre de columna, ejemplo: $tarea['titulo']
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Devolvemos la conexion lista para que el archivo que la pidio pueda usarla
        return $pdo;

    } catch (PDOException $e) {
        // Si no se pudo conectar, detenemos todo y mostramos el error
        // die() detiene la ejecucion del script completamente
        die('Error de conexion: ' . $e->getMessage());
    }
}
?>