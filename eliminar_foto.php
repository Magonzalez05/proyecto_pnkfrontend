<?php
session_start();
require_once 'conexion.php';

$id = $_GET['id'];
$index = $_GET['index'];

$stmt = $pdo->prepare("SELECT fotos FROM propiedades WHERE id = ?");
$stmt->execute([$id]);
$prop = $stmt->fetch();
$fotos = json_decode($prop['fotos'], true);

if (isset($fotos[$index])) {
    // Borrar archivo físico del servidor
    if (file_exists($fotos[$index])) {
        unlink($fotos[$index]);
    }
    // Quitar del array
    array_splice($fotos, $index, 1);
    
    // Guardar nuevo array en BD
    $fotos_json = json_encode($fotos);
    $stmt = $pdo->prepare("UPDATE propiedades SET fotos = ? WHERE id = ?");
    $stmt->execute([$fotos_json, $id]);
}

header("Location: editar_propiedad.php?id=$id");
?>