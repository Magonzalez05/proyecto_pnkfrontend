<?php
session_start();
require_once 'conexion.php';

// Solo el admin puede hacer esto
if (!isset($_SESSION['id_usuario']) || strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: index.php");
    exit();
}

$id_usuario = $_GET['id'] ?? null;
$accion = $_GET['accion'] ?? null;

if ($id_usuario && $accion) {
    $nuevo_estado = ($accion === 'aprobar') ? 'aprobado' : 'rechazado';
    
    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
        $stmt->execute([$nuevo_estado, $id_usuario]);
    } catch (PDOException $e) {
        die("Error al cambiar estado.");
    }
}

// Redirigir de vuelta a la tabla
header("Location: mantenedor-usuarios.php");
exit();
?>