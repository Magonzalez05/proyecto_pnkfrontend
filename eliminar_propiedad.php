<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'] ?? null;
$id_usuario = $_SESSION['id_usuario'];
$rol = strtolower($_SESSION['rol'] ?? '');

if ($id) {
    try {
        // SEGURIDAD: Admin borra todo, Gestor solo lo suyo
        if ($rol === 'admin' || $rol === 'administrador') {
            $stmt = $pdo->prepare("DELETE FROM propiedades WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM propiedades WHERE id = ? AND id_gestor = ?");
            $stmt->execute([$id, $id_usuario]);
        }
        
        echo "<script>alert('Propiedad eliminada correctamente.'); window.location='mantenedor-propiedades.php';</script>";
        exit();
    } catch (PDOException $e) {
        echo "<script>alert('Error al eliminar.'); window.history.back();</script>";
    }
}
?>