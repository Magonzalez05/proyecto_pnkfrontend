<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || !isset($_GET['id'])) {
    header('Location: mantenedor-propiedades.php');
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM propiedades WHERE id = ?");
$stmt->execute([$id]);
$prop = $stmt->fetch();

// Debajo de $prop = $stmt->fetch();
if ($_SESSION['rol'] !== 'admin' && $prop['id_gestor'] !== $_SESSION['id_usuario']) {
    die("Acceso denegado.");
}

if (!$prop) { die("Propiedad no encontrada."); }

$fotos = json_decode($prop['fotos'], true) ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Editar Propiedad - PNK</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .gallery-edit { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .photo-item { border: 2px solid #ddd; padding: 5px; text-align: center; }
        .photo-item img { width: 100%; height: 100px; object-fit: cover; }
        .btn-back { display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body style="padding: 20px;">
    <div style="max-width: 600px; margin: auto;">
        <!-- BOTÓN VOLVER -->
        <a href="mantenedor-propiedades.php" class="btn-back">⬅ Volver al listado</a>
        
        <h2>Editar Propiedad (Cód: P<?php echo str_pad($prop['id'], 6, '0', STR_PAD_LEFT); ?>)</h2>
        
        <form method="POST" action="procesar_edicion.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $prop['id']; ?>">
            
            <div class="gallery-edit">
                <?php foreach ($fotos as $index => $foto): ?>
                    <div class="photo-item">
                        <img src="<?php echo htmlspecialchars($foto); ?>">
                        <label><input type="radio" name="principal" value="<?php echo $index; ?>" <?php if($index==0) echo 'checked'; ?>> Principal</label>
                        <br>
                        <a href="eliminar_foto.php?id=<?php echo $id; ?>&index=<?php echo $index; ?>" style="color:red; font-size: 0.8rem;">Eliminar</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <label>Agregar más fotos</label>
            <input type="file" name="fotos_nuevas[]" multiple accept="image/*">
            
            <label>Tipo de Propiedad</label>
            <input type="text" name="tipo_propiedad" value="<?php echo htmlspecialchars($prop['tipo_propiedad']); ?>" required>
            
            <label>Precio CLP</label>
            <input type="number" name="precio_clp" value="<?php echo $prop['precio_clp']; ?>" required>
            
            <label>Descripción</label>
            <textarea name="descripcion" required><?php echo htmlspecialchars($prop['descripcion']); ?></textarea>
            
            <button type="submit" style="margin-top:20px; width:100%; padding: 10px; background: #333; color: white;">Guardar Cambios</button>
            
            <!-- BOTÓN VOLVER ABAJO -->
            <a href="mantenedor-propiedades.php" style="display:block; text-align:center; margin-top:15px; color: #666;">Cancelar y volver al listado</a>
        </form>
    </div>
</body>
</html>