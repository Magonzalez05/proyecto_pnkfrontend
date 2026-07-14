<?php
session_start();
require_once 'conexion.php';

// 1. Verificar si tiene sesión iniciada
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit();
}

// 2. RESTRICCIÓN ESTRICTA DE ROL (Más flexible)
$rol_actual = strtolower(trim($_SESSION['rol'] ?? ''));
if (strpos($rol_actual, 'admin') === false) {
    header('Location: mantenedor-propiedades.php');
    exit();
}

// Consultar todos los usuarios incluyendo su "estado"
try {
    $stmt = $pdo->query("SELECT id, nombre_completo, rol, rut, certificado_pdf, estado FROM usuarios ORDER BY id DESC");
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Usuarios - PNK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <h2>PNK <span>Admin</span></h2>
        </div>
        <nav class="admin-nav">
            <?php 
            // Normalizamos el rol: quitamos espacios y lo pasamos a minúsculas
            $rol_menu = strtolower(trim($_SESSION['rol'] ?? ''));
            
            // Verificamos si contiene 'admin' para asegurar que funcione con "Admin", "admin" o "ADMIN"
            if (strpos($rol_menu, 'admin') !== false): 
            ?>
                <a href="dashboard.php">📊 Resumen General</a>
                <a href="mantenedor-usuarios.php">📄 Administración de Usuarios</a>
            <?php endif; ?>
            
            <a href="mantenedor-propiedades.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'mantenedor-propiedades.php') ? 'active' : ''; ?>">🏡 Administración de Propiedades</a>
            <a href="perfil.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'perfil.php') ? 'active' : ''; ?>">👤 Mi Perfil</a>
        </nav>
        <div class="admin-sidebar-bottom">
            <a href="index.php" class="btn-sidebar">🏠 Volver al Inicio</a>
            <a href="logout.php" class="btn-sidebar btn-sidebar-logout">🚪 Cerrar Sesión</a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <h2>Administración de Usuarios</h2>
            <div class="admin-user-info">
                <div class="text-info">
                    <span class="role">🔑 <?php echo ucfirst(htmlspecialchars($_SESSION['rol'] ?? '')); ?></span>
                    <span class="name"><?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?></span>
                </div>
                <img src="<?php echo $_SESSION['foto'] ?? 'https://cataas.com/cat/cute'; ?>" alt="Admin" class="admin-top-avatar">
            </div>
        </header>

        <section class="admin-content">
            <div class="crud-list-container">
                <div class="admin-header-actions">
                    <div>
                        <h3>Control de Accesos</h3>
                        <p style="color: #666; font-size: 0.9rem;">Aprueba o rechaza a los nuevos Gestores y Propietarios registrados.</p>
                    </div>
                </div>

                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>RUT</th>
                            <th>Documento</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): 
                            // Lógica de colores según estado
                            $estado = strtolower($user['estado'] ?? 'pendiente');
                            
                            if ($estado === 'aprobado' || $estado === 'activo') {
                                $clase_estado = 'badge-activo'; // Verde (si tienes esa clase en tu CSS)
                                $texto_estado = 'Activo';
                                $color_fondo = '#00a859';
                            } elseif ($estado === 'rechazado') {
                                $clase_estado = 'badge-admin'; // Rojo
                                $texto_estado = 'Rechazado';
                                $color_fondo = '#dc3545';
                            } else {
                                $clase_estado = 'badge-pendiente'; // Amarillo
                                $texto_estado = 'Pendiente';
                                $color_fondo = '#ffc107';
                            }
                        ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td style="font-weight: bold; text-transform: uppercase;"><?php echo htmlspecialchars($user['nombre_completo']); ?></td>
                                
                                <td>
                                    <span class="badge" style="background-color: <?php echo ($user['rol'] == 'Admin') ? '#dc3545' : '#00a859'; ?>; padding: 5px 10px; border-radius: 12px; color: white; font-weight: bold;">
                                        <?php echo ucfirst(htmlspecialchars($user['rol'])); ?>
                                    </span>
                                </td>
                                
                                <td><?php echo htmlspecialchars($user['rut'] ?? 'N/A'); ?></td>
                                
                                <td>
                                    <?php if (!empty($user['certificado_pdf'])): ?>
                                        <a href="<?php echo htmlspecialchars($user['certificado_pdf']); ?>" target="_blank" style="color: #007acc; text-decoration: none;">📄 Ver</a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge" style="background-color: <?php echo $color_fondo; ?>; color: <?php echo ($texto_estado == 'Pendiente') ? '#333' : 'white'; ?>; padding: 5px 10px; border-radius: 12px; font-weight: bold;">
                                        <?php echo $texto_estado; ?>
                                    </span>
                                </td>
                                
                                <td style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <?php if ($estado === 'pendiente' && $user['rol'] !== 'Admin'): ?>
                                        <a href="aprobar_usuario.php?id=<?php echo $user['id']; ?>&accion=aprobar" style="background-color: #28a745; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">✅</a>
                                        <a href="aprobar_usuario.php?id=<?php echo $user['id']; ?>&accion=rechazar" style="background-color: #dc3545; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">❌</a>
                                    <?php endif; ?>
                                    
                                    <a href="editar_usuario.php?id=<?php echo $user['id']; ?>" style="background-color: #333; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: bold;">🔍 Ver/Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>