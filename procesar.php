<?php

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "seguridad_app");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Capturar datos del formulario
$nombre = htmlspecialchars(trim($_POST['nombre']));
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$password = htmlspecialchars(trim($_POST['password']));
$edad = filter_var($_POST['edad'], FILTER_VALIDATE_INT);
$fecha = $_POST['fecha_registro'];

// VALIDACIÓN BÁSICA
if (empty($nombre) || empty($email) || empty($password) || empty($edad) || empty($fecha)) {
    echo "Todos los campos son obligatorios";
    exit();
    if (!$email) {
    echo "Email no válido";
    exit();
}

if (!$edad) {
    echo "Edad no válida";
    exit();
}
}

// CONSULTA PREPARADA (evita SQL Injection)
$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, edad, fecha_registro) VALUES (?, ?, ?, ?, ?)");

// Vincular parámetros
$stmt->bind_param("sssis", $nombre, $email, $password, $edad, $fecha);

// Ejecutar
if ($stmt->execute()) {
    echo "Registro guardado correctamente";
} else {
    echo "Error al guardar";
}

// Cerrar conexión
$stmt->close();
$conexion->close();

?>