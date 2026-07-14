<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    die("Error al cargar el perfil: " . $e->getMessage());
}

// La foto del gatito sigue siendo el comodín por defecto si no ha subido nada
$foto_perfil = !empty($usuario['foto']) ? $usuario['foto'] : 'https://cataas.com/cat/cute'; 
$_SESSION['foto'] = $foto_perfil; // Guardamos la foto en la sesión para la barra superior
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - PNK Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }
        .profile-left {
            flex: 1;
            min-width: 250px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        .profile-avatar {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f4f6f9;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .profile-role-badge {
            background-color: var(--color-secundario);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .profile-right { flex: 2; min-width: 300px; }
        .profile-right h3 {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        .profile-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .profile-form-grid label {
            font-size: 0.85rem;
            color: #555;
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
        }
        .profile-form-grid input, .profile-form-grid select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.95rem;
            color: #333;
        }
        .profile-form-full { grid-column: 1 / -1; }
        .btn-save {
            background-color: var(--color-secundario);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            float: right;
            margin-top: 25px;
            transition: 0.3s;
        }
        .btn-save:hover { background-color: #008f4c; }
    </style>
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <h2>PNK <span>Admin</span></h2>
        </div>
        <nav class="admin-nav">
            <!-- MAGIA: SOLO EL ADMIN VE ESTOS DOS BOTONES -->
            <?php 
            $rol_menu = strtolower(trim($_SESSION['rol'] ?? ''));
            if ($rol_menu === 'admin' || $rol_menu === 'administrador'): 
            ?>
                <a href="dashboard.php">📊 Resumen General</a>
                <a href="mantenedor-usuarios.php">📄 Administración de Usuarios</a>
            <?php endif; ?>
            
            <!-- ESTOS BOTONES LOS VEN TODOS (Gestor, Propietario y Admin) -->
            <a href="mantenedor-propiedades.php" class="active">🏡 Administración de Propiedades</a>
            <a href="perfil.php">👤 Mi Perfil</a>
        </nav>
        <div class="admin-sidebar-bottom">
            <a href="index.php" class="btn-sidebar">🏠 Volver al Inicio</a>
            <a href="logout.php" class="btn-sidebar btn-sidebar-logout">🚪 Cerrar Sesión</a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <h2>Mi Perfil</h2>
            <div class="admin-user-info">
                <div class="text-info">
                    <span class="role">🔑 <?php echo ucfirst(htmlspecialchars($usuario['rol'])); ?></span>
                    <span class="name"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                </div>
                <img src="<?php echo $_SESSION['foto'] ?? $foto_perfil; ?>" alt="Admin" class="admin-top-avatar">
            </div>
        </header>

        <section class="admin-content">
            <form action="procesar_perfil.php" method="POST" enctype="multipart/form-data" class="profile-container">
                
                <div class="profile-left">
                    <img src="<?php echo $foto_perfil; ?>" alt="Foto de perfil" class="profile-avatar">
                    <input type="file" name="foto" accept="image/*" style="font-size: 0.8rem; margin-top: 10px;">
                    <div class="profile-role-badge"><?php echo ucfirst(htmlspecialchars($usuario['rol'])); ?></div>
                </div>

                <div class="profile-right">
                    <h3>Datos Personales</h3>
                    <div class="profile-form-grid">
                        
                        <div>
                            <label>RUT</label>
                            <input type="text" value="<?php echo htmlspecialchars($usuario['rut'] ?? ''); ?>" readonly style="background-color: #f9f9f9;">
                        </div>

                        <div>
                            <label>Correo Electrónico</label>
                            <input type="email" value="<?php echo htmlspecialchars($usuario['correo']); ?>" readonly style="background-color: #f9f9f9;">
                        </div>

                        <div class="profile-form-full">
                            <label>Nombre Completo</label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
                        </div>

                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>">
                        </div>

                        <div>
                            <label>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" value="<?php echo htmlspecialchars($usuario['fecha_nacimiento'] ?? ''); ?>">
                        </div>

                        <div>
                            <label>Sexo</label>
                            <select name="sexo">
                                <option value="Masculino" <?php echo ($usuario['sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo ($usuario['sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                                <option value="Otro" <?php echo ($usuario['sexo'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                            </select>
                        </div>

                        <div>
                            <label>Nueva Contraseña (opcional)</label>
                            <input type="password" name="nueva_password" placeholder="Dejar en blanco para no cambiar">
                        </div>

                        <div class="profile-form-full">
                            <button type="submit" class="btn-save">Guardar Cambios</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>

    <script>
        // Script para previsualizar la imagen antes de subirla
        document.querySelector('input[name="foto"]').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cambia la imagen grande del perfil
                    document.querySelector('.profile-avatar').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>