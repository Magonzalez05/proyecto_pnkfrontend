<?php
session_start();
require_once 'conexion.php';

// Validar que sea Admin (ahora acepta 'admin' o 'administrador')
$rol_sesion = strtolower(trim($_SESSION['rol'] ?? ''));
if (!isset($_SESSION['id_usuario']) || ($rol_sesion !== 'admin' && $rol_sesion !== 'administrador')) {
    die("Error: No tienes permisos de Administrador para ver esta página. Tu rol actual es: " . htmlspecialchars($rol_sesion));
}

$id_usuario = $_GET['id'] ?? null;
if (!$id_usuario) {
    die("Error: No se envió el ID del usuario a editar.");
}

// Procesar el formulario cuando guardes cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_update = $_POST['id_usuario'];
    $nombre = trim($_POST['nombre_completo']);
    $rut = trim($_POST['rut']);
    $correo = trim($_POST['correo']);
    $rol_nuevo = $_POST['rol'];
    $estado = $_POST['estado'];

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo = ?, rut = ?, correo = ?, rol = ?, estado = ? WHERE id = ?");
        $stmt->execute([$nombre, $rut, $correo, $rol_nuevo, $estado, $id_update]);
        
        echo "<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body>
              <script>
                  document.addEventListener('DOMContentLoaded', function() {
                      Swal.fire('¡Actualizado!', 'Los datos han sido guardados.', 'success')
                      .then(() => { window.location.href = 'mantenedor-usuarios.php'; });
                  });
              </script></body></html>";
        exit();
    } catch (PDOException $e) {
        die("Error al actualizar: " . $e->getMessage());
    }
}

// Buscar los datos para mostrarlos
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id_usuario]);
    $usuario_edit = $stmt->fetch();
    
    if (!$usuario_edit) {
        die("Error: Usuario no encontrado en la base de datos.");
    }
} catch (PDOException $e) {
    die("Error de base de datos.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Editar Usuario - PNK Admin</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .edit-form label { font-weight: bold; margin-top: 10px; display: block; color: #333; }
        .edit-form input, .edit-form select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background-color: #00a859; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 20px; }
        .btn-back { background-color: #666; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; text-align: center; width: 100%; margin-top: 10px; box-sizing: border-box; }
    </style>
</head>
<body class="admin-layout" style="padding: 40px; background-color: #f4f6f9; font-family: sans-serif;">
    <div style="max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #333; margin-bottom: 20px; text-align: center;">✏️ Editar Usuario</h2>
        
        <form class="edit-form" method="POST" action="editar_usuario.php?id=<?php echo $usuario_edit['id']; ?>">
            <input type="hidden" name="id_usuario" value="<?php echo $usuario_edit['id']; ?>">
            
            <label>Nombre Completo</label>
            <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($usuario_edit['nombre_completo']); ?>" required>
            
            <label>RUT</label>
            <input type="text" name="rut" value="<?php echo htmlspecialchars($usuario_edit['rut']); ?>" required>
            
            <label>Correo Electrónico</label>
            <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario_edit['correo']); ?>" required>
            
            <label>Rol</label>
            <select name="rol" required>
                <option value="Gestor" <?php if($usuario_edit['rol'] == 'Gestor') echo 'selected'; ?>>Gestor</option>
                <option value="Propietario" <?php if($usuario_edit['rol'] == 'Propietario') echo 'selected'; ?>>Propietario</option>
                <option value="Admin" <?php if($usuario_edit['rol'] == 'Admin') echo 'selected'; ?>>Admin</option>
            </select>

            <label>Estado de Acceso</label>
            <select name="estado" required>
                <option value="aprobado" <?php if(strtolower($usuario_edit['estado']) == 'aprobado' || strtolower($usuario_edit['estado']) == 'activo') echo 'selected'; ?>>Aprobado (Activo)</option>
                <option value="pendiente" <?php if(strtolower($usuario_edit['estado']) == 'pendiente') echo 'selected'; ?>>Pendiente (En Revisión)</option>
                <option value="rechazado" <?php if(strtolower($usuario_edit['estado']) == 'rechazado') echo 'selected'; ?>>Rechazado (Bloqueado)</option>
            </select>

            <button type="submit" class="btn-save">Guardar Cambios</button>
            <a href="mantenedor-usuarios.php" class="btn-back">Volver a la tabla</a>
        </form>
    </div>
</body>
</html>