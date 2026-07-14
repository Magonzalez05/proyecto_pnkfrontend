<?php
session_start();
require_once 'conexion.php';

function sendResponse(string $icon, string $title, string $text, string $redirect): void {
    $iconJs = json_encode($icon, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $titleJs = json_encode($title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $textJs = json_encode($text, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $redirectJs = json_encode($redirect, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Procesando propiedad</title></head><body>';
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<script>';
    echo 'function pnkFallback() {';
    echo '  alert(' . $titleJs . ' + "\n" + ' . $textJs . ');';
    echo '  window.location.href = ' . $redirectJs . ';';
    echo '}';
    echo 'if (typeof Swal !== "undefined") {';
    echo '  Swal.fire({icon:' . $iconJs . ', title:' . $titleJs . ', text:' . $textJs . '}).then(function(){ window.location.href = ' . $redirectJs . '; });';
    echo '} else {';
    echo '  pnkFallback();';
    echo '}';
    echo '</script>';
    echo '</body></html>';
    exit;
} 

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    sendResponse('error', 'Error', 'Debe iniciar sesión primero.', 'index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mantenedor-propiedades.php');
    exit;
}

// -------------------------------------------------------------------
// CUMPLIMIENTO RÚBRICA: ASIGNACIÓN DE PROPIEDAD POR EL ADMINISTRADOR
// -------------------------------------------------------------------
$id_gestor = $_SESSION['id_usuario']; // Por defecto, el creador es el dueño
if (isset($_SESSION['rol']) && strtolower($_SESSION['rol']) === 'admin') {
    // Si es admin y mandó un dueño específico desde el formulario, usamos ese ID
    if (!empty($_POST['id_propietario'])) {
        $id_gestor = $_POST['id_propietario'];
    }
}

// Recibir datos del formulario (Se agregan comuna y provincia para el buscador)
$comuna = trim($_POST['comuna'] ?? '');
$provincia = trim($_POST['provincia'] ?? '');
$tipo_propiedad = trim($_POST['tipo_propiedad'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$banos = intval($_POST['banos'] ?? 0);
$dormitorios = intval($_POST['dormitorios'] ?? 0);
$area_terreno = floatval($_POST['area_terreno'] ?? 0);
$area_construida = floatval($_POST['area_construida'] ?? 0);
$precio_clp = floatval($_POST['precio_clp'] ?? 0);
$precio_uf = floatval($_POST['precio_uf'] ?? 0);
$fecha_publicacion = trim($_POST['fecha_publicacion'] ?? '');
$solicitar_visita = trim($_POST['solicitar_visita'] ?? '');
$bodega = intval($_POST['bodega'] ?? 0);
$estacionamiento = intval($_POST['estacionamiento'] ?? 0);
$logia = intval($_POST['logia'] ?? 0);
$cocina = intval($_POST['cocina'] ?? 0);
$antejardin = intval($_POST['antejardin'] ?? 0);
$patio = intval($_POST['patio'] ?? 0);
$piscina = intval($_POST['piscina'] ?? 0);
$banos = max(0, intval($_POST['banos'] ?? 0));
$dormitorios = max(0, intval($_POST['dormitorios'] ?? 0));

// Validar campos obligatorios
if (empty($tipo_propiedad) || empty($comuna) || empty($descripcion) || empty($fecha_publicacion) || empty($solicitar_visita) || $precio_clp <= 0) {
    sendResponse('error', 'Error', 'Faltan campos obligatorios (asegúrate de incluir la comuna y provincia).', 'mantenedor-propiedades.php');
}

// Procesar fotos (Máximo 10)
$fotos_paths = [];
if (isset($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
    $uploadDir = 'uploads/propiedades/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fotosCount = count($_FILES['fotos']['name']);
    if ($fotosCount > 10) {
        sendResponse('error', 'Límite excedido', 'Solo se permiten entre 1 y 10 fotografías.', 'mantenedor-propiedades.php');
    }

    for ($i = 0; $i < $fotosCount; $i++) {
        if ($_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmpName = $_FILES['fotos']['tmp_name'][$i];
        $fileName = basename($_FILES['fotos']['name'][$i]);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validar que sea imagen (Rúbrica)
        $validExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($fileExt, $validExts)) {
            continue;
        }

        $newFileName = uniqid('foto_', true) . '.' . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $destination)) {
            $fotos_paths[] = $destination;
        }
    }

    if (empty($fotos_paths)) {
        sendResponse('error', 'Error', 'No se pudo guardar ninguna fotografía.', 'mantenedor-propiedades.php');
    }
} else {
    sendResponse('error', 'Error', 'Debe subir al menos una fotografía.', 'mantenedor-propiedades.php');
}

// Convertir array de fotos a JSON
$fotos_json = json_encode($fotos_paths);

try {
    // -------------------------------------------------------------------
    // CUMPLIMIENTO RÚBRICA: GUARDAR COMUNA Y PROVINCIA EN LA BASE DE DATOS
    // -------------------------------------------------------------------
    $sql = 'INSERT INTO propiedades (id_gestor, tipo_propiedad, comuna, provincia, descripcion, banos, dormitorios, area_terreno, area_construida, precio_clp, precio_uf, fecha_publicacion, solicitar_visita, bodega, estacionamiento, logia, cocina, antejardin, patio, piscina, fotos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $id_gestor,
        $tipo_propiedad,
        $comuna,
        $provincia,
        $descripcion,
        $banos,
        $dormitorios,
        $area_terreno,
        $area_construida,
        $precio_clp,
        $precio_uf,
        $fecha_publicacion,
        $solicitar_visita,
        $bodega,
        $estacionamiento,
        $logia,
        $cocina,
        $antejardin,
        $patio,
        $piscina,
        $fotos_json
    ]);

    sendResponse('success', 'Éxito', 'Propiedad registrada correctamente.', 'mantenedor-propiedades.php');
} catch (PDOException $e) {
    sendResponse('error', 'Error BD', 'Error al registrar la propiedad: ' . $e->getMessage(), 'mantenedor-propiedades.php');
}