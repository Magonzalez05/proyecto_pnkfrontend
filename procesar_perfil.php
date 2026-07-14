<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: perfil.php');
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$sexo = trim($_POST['sexo'] ?? '');
$nueva_password = $_POST['nueva_password'] ?? '';

// SOLUCIÓN: Si la fecha viene vacía, la guardamos como NULL para que MySQL no se enoje
$fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : null;

// 1. Procesar la imagen si se subió una nueva
$ruta_foto = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/perfiles/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $tmpName = $_FILES['foto']['tmp_name'];
    $fileName = basename($_FILES['foto']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $validExts = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($fileExt, $validExts)) {
        $newFileName = uniqid('avatar_', true) . '.' . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $destination)) {
            $ruta_foto = $destination;
            $_SESSION['foto'] = $ruta_foto; // Actualizamos la sesión
        }
    }
}

// 2. Preparar la consulta SQL
try {
    if (!empty($nueva_password)) {
        $hashed_password = password_hash($nueva_password, PASSWORD_BCRYPT);
        if ($ruta_foto) {
            $sql = "UPDATE usuarios SET nombre_completo = ?, telefono = ?, fecha_nacimiento = ?, sexo = ?, password = ?, foto = ? WHERE id = ?";
            $params = [$nombre, $telefono, $fecha_nacimiento, $sexo, $hashed_password, $ruta_foto, $id_usuario];
        } else {
            $sql = "UPDATE usuarios SET nombre_completo = ?, telefono = ?, fecha_nacimiento = ?, sexo = ?, password = ? WHERE id = ?";
            $params = [$nombre, $telefono, $fecha_nacimiento, $sexo, $hashed_password, $id_usuario];
        }
    } else {
        if ($ruta_foto) {
            $sql = "UPDATE usuarios SET nombre_completo = ?, telefono = ?, fecha_nacimiento = ?, sexo = ?, foto = ? WHERE id = ?";
            $params = [$nombre, $telefono, $fecha_nacimiento, $sexo, $ruta_foto, $id_usuario];
        } else {
            $sql = "UPDATE usuarios SET nombre_completo = ?, telefono = ?, fecha_nacimiento = ?, sexo = ? WHERE id = ?";
            $params = [$nombre, $telefono, $fecha_nacimiento, $sexo, $id_usuario];
        }
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $_SESSION['nombre'] = $nombre;

    echo "<script>alert('¡Perfil actualizado con éxito!'); window.location='perfil.php';</script>";

} catch (PDOException $e) {
    // AHORA VEREMOS EL ERROR REAL DE MYSQL
    $errorReal = addslashes($e->getMessage());
    echo "<script>alert('Error de MySQL: " . $errorReal . "'); window.location='perfil.php';</script>";
}
?>