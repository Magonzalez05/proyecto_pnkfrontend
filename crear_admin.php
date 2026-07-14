<?php
require_once 'conexion.php';

// Datos del administrador principal
$rut = '11.111.111-1';
$nombre = 'Administrador Principal';
$correo = 'admin@pnkinmobiliaria.com';
$password_plana = 'Admin123!'; 
$rol = 'admin';

// Encriptar la contraseña (¡Obligatorio para que funcione tu procesar_login.php!)
$password_hashed = password_hash($password_plana, PASSWORD_BCRYPT);

try {
    $sql = "INSERT INTO usuarios (rut, nombre_completo, correo, password, rol) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rut, $nombre, $correo, $password_hashed, $rol]);
    
    echo "<h1>¡Administrador creado con éxito!</h1>";
    echo "<p><strong>Correo:</strong> $correo</p>";
    echo "<p><strong>Contraseña:</strong> $password_plana</p>";
    echo "<a href='index.php'>Ir al Login</a>";
    
} catch (PDOException $e) {
    echo "Error al crear administrador (quizás ya existe): " . $e->getMessage();
} 
?>