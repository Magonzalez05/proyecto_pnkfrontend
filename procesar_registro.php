<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit(); }

$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';

// VALIDACIÓN FECHA FUTURA
if (!empty($fecha_nacimiento) && strtotime($fecha_nacimiento) > time()) {
    echo "<script>alert('Error: La fecha de nacimiento no puede ser futura.'); window.history.back();</script>";
    exit();
}

// 1. Recibir datos - Ahora busca cualquier nombre común que hayas usado en tu HTML
$rut = trim($_POST['rut'] ?? '');
$nombre = trim($_POST['nombre_completo'] ?? $_POST['nombre'] ?? ''); // Busca 'nombre_completo' o 'nombre'
$correo = trim($_POST['correo'] ?? $_POST['email'] ?? '');      // Busca 'correo' o 'email'
$password = $_POST['password'] ?? $_POST['contrasena'] ?? '';  // Busca 'password' o 'contrasena'
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';

// Debug: Si quieres ver qué está recibiendo, descomenta la siguiente línea (solo para probar)
// var_dump($_POST); exit; 

// 2. Validación básica
if (empty($rut) || empty($nombre) || empty($correo) || empty($password)) {
    // Si sigue fallando, es porque el name del HTML es distinto a estos.
    echo "<script>alert('Error: Campos obligatorios vacíos. Revisa los name=\"...\" en tu HTML.'); window.history.back();</script>";
    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>";
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Solicitud enviada correctamente!',
                    text: 'Tu cuenta ha sido creada exitosamente. Un administrador revisará tus datos y aprobará tu acceso muy pronto.',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#00a859'
                }).then(() => { 
                    window.location.href = 'index.php'; 
                });
            });
          </script></body></html>";
    exit();
}

$password_encriptada = password_hash($password, PASSWORD_BCRYPT);

try {
    $sql = "INSERT INTO usuarios (rut, nombre_completo, correo, password, rol, estado, fecha_nacimiento) VALUES (?, ?, ?, ?, ?, 'pendiente', ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rut, $nombre, $correo, $password_encriptada, $rol, $fecha_nacimiento]);

    echo "<script>alert('Solicitud enviada. Un admin revisará tu cuenta.'); window.location='index.php';</script>";
} catch (PDOException $e) {
    echo "<script>alert('Error en base de datos.'); window.history.back();</script>";
}
?>