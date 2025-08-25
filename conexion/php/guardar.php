<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre     = trim($_POST["nombre"]);
    $apellido   = trim($_POST["apellido"]);
    $gmail      = trim($_POST["gmail"]);
    $contraseña = trim($_POST["contraseña"]);
    $telefono   = trim($_POST["telefono"]);
    $dni        = trim($_POST["dni"]);

    // Verificar que todos los campos estén completos
    if ($nombre && $apellido && $gmail && $contraseña && $telefono && $dni) {
        // Encriptar la contraseña antes de guardar
        $hash = password_hash($contraseña, PASSWORD_DEFAULT);

        // Preparar y ejecutar la consulta
        $stmt = $conn->prepare("INSERT INTO alumnos (nombre, apellido, gmail, contraseña, telefono, dni) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nombre, $apellido, $gmail, $hash, $telefono, $dni);

        if ($stmt->execute()) {
            echo "Registro guardado con éxito.";
        } else {
            echo "Error al guardar: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Completa todos los campos.";
    }
}

$conn->close();
?>
