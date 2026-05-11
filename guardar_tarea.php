<?php
// Activar errores para depurar
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

if ($_POST) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    // Consulta simple
    $sql = "INSERT INTO tareas (titulo, descripcion) VALUES ('$titulo', '$descripcion')";

    if (mysqli_query($conexion, $sql)) {
        echo "¡Tarea guardada con éxito!";
        echo "<br><a href='index.html'>Volver al formulario</a>";
    } else {
        // Si hay un error en el SQL, esto te dirá cuál es
        echo "Error de SQL: " . mysqli_error($conexion);
    }
} else {
    echo "No se recibieron datos.";
}
?>