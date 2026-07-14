<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$rol = strtolower($_SESSION['rol'] ?? 'gestor');

// 1. RESTRICCIÓN DE ACCESO
if ($rol === 'admin' || $rol === 'administrador') {
    $stmt = $pdo->query("SELECT * FROM propiedades ORDER BY id DESC");
    $propiedades = $stmt->fetchAll();
    
    $stmtUsuarios = $pdo->query("SELECT id, nombre_completo, rut FROM usuarios WHERE estado IN ('aprobado', 'activo', 'Activo') AND rol NOT IN ('admin', 'Admin')");
    $lista_propietarios = $stmtUsuarios->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM propiedades WHERE id_gestor = ? ORDER BY id DESC");
    $stmt->execute([$id_usuario]);
    $propiedades = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Propiedades - PNK</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .prop-img-min { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        .text-green { color: #00a859; font-weight: bold; }
    </style>
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <h2>PNK <span>Admin</span></h2>
        </div>
        <nav class="admin-nav">
            <?php 
            $rol_menu = strtolower(trim($_SESSION['rol'] ?? ''));
            if (strpos($rol_menu, 'admin') !== false): 
            ?>
                <a href="dashboard.php">📊 Resumen General</a>
                <a href="mantenedor-usuarios.php">📄 Administración de Usuarios</a>
            <?php endif; ?>
            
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
            <h2>Panel de Control</h2>
            <div class="admin-user-info">
                <span class="role">🔑 <?php echo ucfirst(htmlspecialchars($_SESSION['rol'] ?? 'Usuario')); ?></span>
                <span class="name"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?></span>
            </div>
        </header>

        <section class="admin-content">
            <div class="crud-list-container" style="margin-bottom: 30px;">
                <h3>➕ Publicar Nueva Propiedad</h3>
                <form id="form-propiedad" class="register-form" method="POST" action="procesar_propiedad.php" enctype="multipart/form-data">
                    
                    <?php 
                    $rol_check = strtolower(trim($_SESSION['rol'] ?? ''));
                    if (strpos($rol_check, 'admin') !== false): 
                    ?>
                        <label style="font-weight: bold; color: var(--color-secundario);">Asignar a Propietario/Gestor *</label>
                        <select name="id_propietario" required>
                            <option value="">Seleccione el dueño de esta propiedad...</option>
                            <?php if (!empty($lista_propietarios)): ?>
                                <?php foreach ($lista_propietarios as $dueño): ?>
                                    <option value="<?php echo $dueño['id']; ?>">
                                        <?php echo htmlspecialchars($dueño['nombre_completo'] . ' (' . $dueño['rut'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    <?php endif; ?>

                    <label>Provincia *</label>
                    <select name="provincia" required>
                        <option value="">Seleccione...</option>
                        <option value="Elqui">Elqui</option>
                        <option value="Limarí">Limarí</option>
                        <option value="Choapa">Choapa</option>
                    </select>

                    <label>Comuna o Sector *</label>
                    <input type="text" name="comuna" placeholder="Ej: La Serena, Peñuelas..." required>

                    <label>Tipo de propiedad</label>
                    <select name="tipo_propiedad" required>
                        <option value="">Seleccione un tipo</option>
                        <option value="Casa">Casa</option>
                        <option value="Departamento">Departamento</option>
                        <option value="Terreno">Terreno</option>
                        <option value="Local Comercial">Local Comercial</option>
                    </select>

                    <label>Fotografías (1 a 10 imágenes)</label>
                    <input name="fotos[]" type="file" multiple accept="image/*" required>

                    <label>Descripción</label>
                    <textarea name="descripcion" placeholder="Descripción detallada" required></textarea>

                    <label>Baños</label>
                    <input name="banos" type="number" min="0" required>

                    <label>Dormitorios</label>
                    <input name="dormitorios" type="number" min="0" required>

                    <label>Área terreno (m²)</label>
                    <input name="area_terreno" type="number" min="0" value="0">

                    <label>Área construida (m²)</label>
                    <input name="area_construida" type="number" min="0" value="0">

                    <label>Precio CLP</label>
                    <input name="precio_clp" type="number" min="0" required>

                    <label>Fecha de publicación</label>
                    <input name="fecha_publicacion" type="date" required>

                    <label>Solicitar visita</label>
                    <select name="solicitar_visita" required>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>

                    <button type="submit" class="btn-dark" style="grid-column: 1 / -1;">Guardar Propiedad</button>
                </form>
            </div>

            <div class="crud-list-container">
                <h3>Listado de Propiedades</h3>
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Cód</th>
                            <th>Foto</th>
                            <th>Tipo</th>
                            <th>Dorm / Baños</th>
                            <th>Precio CLP</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($propiedades)): ?>
                            <tr><td colspan="6">No hay propiedades registradas aún.</td></tr>
                        <?php else: ?>
                            <?php foreach ($propiedades as $prop): 
                                $fotos = json_decode($prop['fotos'], true);
                                $foto_principal = (!empty($fotos) && is_array($fotos)) ? $fotos[0] : 'assets/logo.png';
                                $codigo = 'P' . str_pad($prop['id'], 6, '0', STR_PAD_LEFT);
                            ?>
                                <tr>
                                    <td style="color: #666;"><?php echo $codigo; ?></td>
                                    <td><img src="<?php echo htmlspecialchars($foto_principal); ?>" class="prop-img-min" alt="Foto"></td>
                                    <td style="font-weight: bold;"><?php echo htmlspecialchars($prop['tipo_propiedad']); ?></td>
                                    <td><?php echo $prop['dormitorios']; ?>D / <?php echo $prop['banos']; ?>B</td>
                                    <td class="text-green">$<?php echo number_format($prop['precio_clp'], 0, ',', '.'); ?></td>
                                    <td style="display: flex; gap: 5px;">
                                        <a href="editar_propiedad.php?id=<?php echo $prop['id']; ?>" class="btn-dark" style="padding: 6px 12px; font-size: 0.8rem; text-decoration: none; border-radius: 4px;">✏️ Editar</a>
                                        <button type="button" onclick="confirmarEliminacion(<?php echo $prop['id']; ?>)" style="background-color: #dc3545; color: white; padding: 6px 12px; font-size: 0.8rem; border: none; border-radius: 4px; cursor: pointer;">🗑️ Eliminar</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function confirmarEliminacion(idPropiedad) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará la propiedad permanentemente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar_propiedad.php?id=' + idPropiedad;
                }
            });
        }
    </script>
</body>
</html>