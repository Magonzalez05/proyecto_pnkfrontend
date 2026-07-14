<?php
session_start();
require_once 'conexion.php';

// 1. Capturar filtros
$ubicacion = strtolower(trim($_GET['ubicacion'] ?? ''));
$provincia_busqueda = strtolower(trim($_GET['provincia'] ?? ''));
$tipo = strtolower(trim($_GET['tipo'] ?? ''));
$precio_max = trim($_GET['precio_max'] ?? '');

// 2. Base de datos
try {
    $stmt = $pdo->query("SELECT * FROM propiedades ORDER BY id DESC");
    $propiedades_db = $stmt->fetchAll();
} catch (PDOException $e) { $propiedades_db = []; }

$propiedades_mostrar = [];
foreach ($propiedades_db as $prop) {
    $pasa = true;
    if ($ubicacion !== '' && strpos(strtolower(($prop['comuna']??'').' '.($prop['descripcion']??'')), $ubicacion) === false) $pasa = false;
    if ($provincia_busqueda !== '' && strpos(strtolower($prop['provincia']??''), $provincia_busqueda) === false) $pasa = false;
    if ($tipo !== '' && strtolower($prop['tipo_propiedad']) !== $tipo) $pasa = false;
    if ($precio_max !== '' && $prop['precio_clp'] > (int)$precio_max) $pasa = false;
    if ($pasa) $propiedades_mostrar[] = $prop;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>PNK Inmobiliaria - Encuentra tu hogar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="inicio">
    <div class="top-bar">
        <?php if (isset($_SESSION['id_usuario'])): ?>
            <div class="user-logged-in" style="text-align: right; padding-right: 30px;">
                <span style="color: white;">Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></span>
                <a href="dashboard.php" style="color: #00a859; margin-left:15px;">⚙️ Panel</a>
                <a href="logout.php" style="color: #ff6b6b; margin-left:15px;">Cerrar Sesión</a>
            </div>
        <?php else: ?>
            <form class="login-form" method="POST" action="procesar_login.php">
                <input name="correo" type="email" placeholder="Email" required>
                <input name="password" type="password" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
            </form>
        <?php endif; ?>
    </div>

    <header class="main-header">
        <div class="logo"><h1>PNK Inmobiliaria</h1></div>
        <nav class="navigation">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="#propiedades">Propiedades</a></li>
                <li><a href="#contacto">Contacto</a></li>
                <li><a href="registro-gestor.php">Registro Gestor</a></li>
                <li><a href="registro-propietario.php">Registro Propietario</a></li>
                <li><a href="dashboard.php">Panel Admin</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-container">
            <h1>El Hogar Perfecto para tu Familia</h1>
            <a href="#propiedades" class="btn-hero">Buscar Propiedades</a>
        </div>
    </section>

    <form method="GET" action="index.php#propiedades" style="display: flex; gap: 10px; justify-content: center; padding: 20px; flex-wrap: wrap;">
        <input name="ubicacion" type="text" placeholder="Comuna..." value="<?php echo htmlspecialchars($ubicacion); ?>">
        <select name="provincia">
            <option value="">Provincia...</option>
            <option value="Elqui" <?php if($provincia_busqueda=='elqui') echo 'selected';?>>Elqui</option>
            <option value="Limarí" <?php if($provincia_busqueda=='limarí') echo 'selected';?>>Limarí</option>
        </select>
        <select name="tipo">
            <option value="">Tipo...</option>
            <option value="Casa" <?php if($tipo=='casa') echo 'selected';?>>Casa</option>
            <option value="Departamento" <?php if($tipo=='departamento') echo 'selected';?>>Departamento</option>
        </select>
        <input name="precio_max" type="number" placeholder="Precio Max" value="<?php echo htmlspecialchars($precio_max); ?>">
        <button type="submit">Buscar</button>
    </form>

    <section id="propiedades" class="properties-grid">
        <?php foreach ($propiedades_mostrar as $prop): 
            $fotos = json_decode($prop['fotos'], true);
            $foto = (!empty($fotos)) ? $fotos[0] : 'assets/logo.png';
        ?>
            <div class="property-card">
                <img src="<?php echo htmlspecialchars($foto); ?>" alt="Propiedad">
                <div class="property-info">
                    <h3><?php echo htmlspecialchars($prop['tipo_propiedad']); ?></h3>
                    <p>📍 <?php echo htmlspecialchars($prop['comuna'].', '.$prop['provincia']); ?></p>
                    <p class="price">$<?php echo number_format($prop['precio_clp'], 0, ',', '.'); ?></p>
                    <a href="detalle_propiedad.php?id=<?php echo $prop['id']; ?>" class="btn-ver-mas">Ver Detalle Completo</a>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section id="contacto" class="contact-section">
        <h2>Contacto</h2>
        <p>Correo: contacto@pnk-inmobiliaria.cl | Teléfono: +56 9 1234 5678</p>
    </section>

    <footer class="site-footer">
        <p>&copy; 2024 PNK Inmobiliaria. Todos los derechos reservados.</p>
    </footer>
</body>
</html>