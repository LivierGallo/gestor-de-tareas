# Gestor de Tareas

Aplicacion web desarrollada como proyecto final de la materia Programacion Web.
La idea es simple: un sistema donde puedes anotar tus tareas, ponerles una prioridad,
marcarlas como pendientes o completadas, editarlas cuando algo cambie y eliminarlas
cuando ya no las necesites. Todo se guarda en una base de datos real para que la
informacion no se pierda al cerrar el navegador.

---

## Descripcion del proyecto

El proyecto tiene tres paginas principales:

- **Inicio**: muestra un resumen con el total de tareas, cuantas estan pendientes,
  cuantas completadas y cuantas son de alta prioridad. Los numeros se actualizan
  solos cada vez que se agrega, edita o elimina una tarea.

- **Mis Tareas**: muestra todas las tareas en una tabla. Desde aqui puedes filtrarlas
  por estado o prioridad, buscarlas por titulo, editarlas o eliminarlas. Al eliminar
  aparece una ventana de confirmacion para evitar borrados accidentales.

- **Nueva Tarea / Editar Tarea**: un formulario que sirve para dos cosas. Si lo abres
  normal, crea una tarea nueva. Si llegas desde el boton Editar de la tabla, carga
  los datos de esa tarea para que los puedas modificar.

Las tareas tienen estos campos:
- Titulo (obligatorio)
- Descripcion (opcional)
- Prioridad: alta, media o baja
- Estado: pendiente o completada
- Fecha de creacion (se asigna automaticamente)

---

## Tecnologias utilizadas

- **HTML5**: estructura de las paginas
- **CSS3**: estilos personalizados que complementan a Bootstrap
- **Bootstrap 5.3**: framework de diseño para que la pagina se vea bien en celular y escritorio
- **JavaScript**: interactividad, validacion del formulario y filtros de la tabla sin recargar la pagina
- **PHP 8**: lenguaje del servidor que procesa los datos y se comunica con la base de datos
- **SQLite**: base de datos que guarda todas las tareas en un archivo llamado database.db
- **PDO**: herramienta de PHP para conectarse a SQLite de forma segura
- **XAMPP**: entorno local que permite ejecutar PHP y servir el proyecto desde tu computadora

---

## Instrucciones de ejecucion

Sigue estos pasos en orden para poder correr el proyecto en tu computadora:

**1. Instalar XAMPP**
Si no lo tienes, descargalo desde https://www.apachefriends.org e instalalo.
Durante la instalacion deja todas las opciones por defecto.

**2. Copiar el proyecto**
Copia la carpeta `proyecto_final` dentro de esta ubicacion en tu computadora:

C:\xampp\htdocs\projects\

**3. Iniciar Apache**
Abre el XAMPP Control Panel y haz clic en el boton Start que esta en la fila de Apache.
Cuando el fondo se ponga verde y aparezca un numero de puerto, Apache esta corriendo.

**4. Crear la base de datos**
Abre tu navegador y entra a esta URL una sola vez para crear la tabla en la base de datos:

http://localhost/projects/proyecto_final/includes/crear_tabla.php

Debes ver el mensaje: `Tabla creada correctamente (o ya existia).`
Despues de esto ya no necesitas volver a entrar a esta URL.

**5. Abrir el proyecto**
Entra a la pagina principal del proyecto:

http://localhost/projects/proyecto_final/

Desde ahi puedes navegar a todas las secciones usando el menu de arriba.

---

## Funcionalidades

- Crear tareas nuevas con titulo, descripcion, prioridad y estado
- Ver todas las tareas organizadas en una tabla
- Filtrar la tabla por estado y por prioridad sin recargar la pagina
- Buscar tareas por titulo mientras escribes
- Editar cualquier tarea existente
- Eliminar tareas con ventana de confirmacion para evitar errores
- Ver un resumen en la pagina de inicio con el conteo actualizado de tareas

