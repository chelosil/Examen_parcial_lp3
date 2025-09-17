<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

// Función para redireccionar
function redirect($url, $params = []) {
    $queryString = http_build_query($params);
    if (!empty($queryString)) {
        $url .= "?" . $queryString;
    }
    header("Location: $url");
    exit;
}

// Lógica para INSERTAR contacto
if (isset($_POST['Insertar'])) {
    if (isset($_POST['nombre']) && isset($_POST['telefono']) && isset($_POST['mensaje'])) {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $mensaje = $_POST['mensaje'];
        
        $query = mysqli_query($conexion, "INSERT INTO contactos (nombre, telefono, mensaje, fecha) 
                                         VALUES ('$nombre', '$telefono', '$mensaje', NOW())") 
                or die('Error: ' . mysqli_error($conexion));
        
        if ($query) {
            // Redirigir a la página de bienvenida con el nombre
            redirect('bienvenida.php', ['nombre' => $nombre]);
        } else {
            redirect('index.html', ['message' => 'Error al insertar contacto']);
        }
    } else {
        redirect('index.html', ['message' => 'Faltan datos requeridos']);
    }
}

// Lógica para MODIFICAR contacto
elseif (isset($_POST['EnviarEditar'])) {
    if (isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['telefono']) && isset($_POST['mensaje'])) {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $mensaje = $_POST['mensaje'];
        
        $query = mysqli_query($conexion, "UPDATE contactos SET nombre='$nombre', telefono='$telefono', 
                                         mensaje='$mensaje' WHERE id=$id") 
                or die('Error: ' . mysqli_error($conexion));
        
        if ($query) {
            redirect('index.html', ['message' => 'Contacto modificado correctamente']);
        } else {
            redirect('index.html', ['message' => 'Error al modificar contacto']);
        }
    } else {
        redirect('index.html', ['message' => 'Faltan datos requeridos']);
    }
}

// Lógica para ELIMINAR contacto  
elseif (isset($_POST['EnviarBorrar'])) {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        
        $query = mysqli_query($conexion, "DELETE FROM contactos WHERE id=$id") 
                or die('Error: ' . mysqli_error($conexion));
        
        if ($query) {
            redirect('index.html', ['message' => 'Contacto eliminado correctamente']);
        } else {
            redirect('index.html', ['message' => 'Error al eliminar contacto']);
        }
    } else {
        redirect('index.html', ['message' => 'Falta el ID del contacto']);
    }
}

// Si no hay acción válida
else {
    redirect('index.html', ['message' => 'Acción no válida']);
}

// Cerrar conexión
mysqli_close($conexion);
?>