<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $tipo = trim($_POST['tipo_propiedad']);
    $comuna = trim($_POST['comuna']);
    $provincia = trim($_POST['provincia']);
    $desc = trim($_POST['descripcion']);
    $precio = !empty($_POST['precio_clp']) ? (int)$_POST['precio_clp'] : 0;
    $banos = max(0, intval($_POST['banos'] ?? 0));
    $dormitorios = max(0, intval($_POST['dormitorios'] ?? 0));

    // 1. Obtener fotos actuales de la base de datos
    $stmt = $pdo->prepare("SELECT fotos FROM propiedades WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    $fotos = json_decode($row['fotos'], true) ?? [];

    // 2. Procesar fotos nuevas
    if (!empty($_FILES['fotos_nuevas']['name'][0])) {
        $uploadDir = 'uploads/propiedades/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        foreach ($_FILES['fotos_nuevas']['tmp_name'] as $key => $tmpName) {
            $ext = pathinfo($_FILES['fotos_nuevas']['name'][$key], PATHINFO_EXTENSION);
            $newFileName = uniqid('foto_', true) . '.' . $ext;
            if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                $fotos[] = $uploadDir . $newFileName;
            }
        }
    }

    // 3. Reordenar: Mover la seleccionada como principal al índice 0
    if (isset($_POST['principal']) && is_numeric($_POST['principal'])) {
        $idx = (int)$_POST['principal'];
        if (isset($fotos[$idx])) {
            $foto_principal = $fotos[$idx];
            array_splice($fotos, $idx, 1);
            array_unshift($fotos, $foto_principal);
        }
    }

    // 4. Guardar en BD
    $json_fotos = json_encode($fotos);
    $sql = "UPDATE propiedades SET tipo_propiedad=?, comuna=?, provincia=?, descripcion=?, precio_clp=?, fotos=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tipo, $comuna, $provincia, $desc, $precio, $json_fotos, $id]);

    echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>
          <script>Swal.fire('¡Éxito!', 'Propiedad actualizada.', 'success').then(()=>location.href='editar_propiedad.php?id=$id');</script></body></html>";
}
?>