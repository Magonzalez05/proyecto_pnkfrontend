<?php
session_start();
// Si no hay sesión iniciada, pa' fuera
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit();
}

// Opcional: Aquí podrías hacer consultas a la base de datos para obtener los números reales
// Por ahora, pondremos números estáticos como en tu imagen
$total_propietarios = 2;
$total_gestores = 3;
$total_clientes = 2;
$usuarios_activos = 1;
$total_propiedades = 9;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - PNK Inmobiliaria</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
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
            <h2>Panel de Control</h2>
            <div class="admin-user-info">
                <span class="role">🔑 <?php echo ucfirst(htmlspecialchars($_SESSION['rol'] ?? 'Usuario')); ?></span>
                <span class="name"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Administrador Principal'); ?></span>
            </div>
        </header>

        <section class="admin-content">
            <div class="stats-grid">
                
                <div class="stat-card">
                    <h3>PROPIETARIOS</h3>
                    <p><?php echo $total_propietarios; ?></p>
                </div>

                <div class="stat-card">
                    <h3>GESTORES FREE</h3>
                    <p><?php echo $total_gestores; ?></p>
                </div>

                <div class="stat-card blue">
                    <h3>CLIENTES GENERALES</h3>
                    <p><?php echo $total_clientes; ?></p>
                </div>

                <div class="stat-card cyan">
                    <h3>USUARIOS ACTIVOS</h3>
                    <p><?php echo $usuarios_activos; ?></p>
                </div>

                <div class="stat-card yellow">
                    <h3>TOTAL PROPIEDADES</h3>
                    <p><?php echo $total_propiedades; ?></p>
                </div>

            </div>
        </section>
    </main>

</body>
</html>