<!DOCTYPE html>
<?php
session_start();
// (aquí sigue el resto de tu código PHP si tienes conexión a la base de datos)
?>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Propietario - PNK Inmobiliaria</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Visually hidden but accessible */
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0; }
        .login-extra { font-size: 0.85rem; margin-top: 6px; }
        .social-links a { color: white; margin: 0 6px; text-decoration: none; }
    </style>
</head> 
<body id="registro-propietario">
    <!-- BARRA SUPERIOR DINÁMICA -->
    <div class="top-bar">
        <?php if (isset($_SESSION['id_usuario'])): ?>
            <div class="user-logged-in" style="display: flex; justify-content: flex-end; align-items: center; gap: 20px; width: 100%; padding-right: 30px;">
                <span style="color: white; font-size: 0.95rem;">
                    Bienvenido/a, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>
                </span>
                <a href="dashboard.php" style="background-color: var(--color-secundario); color: white; padding: 6px 15px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 0.9rem; transition: 0.3s;">
                    ⚙️ Ir a mi Panel
                </a>
                <a href="logout.php" style="color: #ff6b6b; text-decoration: none; font-size: 0.9rem; font-weight: bold; transition: 0.3s;">
                    Cerrar Sesión
                </a>
            </div>
        <?php else: ?>
            <form id="form-login" class="login-form" method="POST" action="procesar_login.php" role="form">
                <input id="login-email" name="correo" type="email" placeholder="Email" required>
                <input id="login-pass" name="password" type="password" placeholder="Contraseña" required>
                <button type="submit">Iniciar Sesión</button>
                <div class="login-extra"><a href="recuperar-contrasena.php">Recuperar Contraseña</a></div>
            </form>
        <?php endif; ?>
    </div>

    <header class="main-header">
        <div class="logo">
            <a href="index.php" aria-label="Inicio">
                <img src="assets/logo.png" alt="PNK Inmobiliaria" class="site-logo">
            </a>
        </div>
        <nav class="navigation">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php#propiedades">Propiedades</a></li>
                <li><a href="index.php#contacto">Contacto</a></li>
                <li><a href="registro-gestor.php">Registro Gestor</a></li>
                <li><a href="registro-propietario.php">Registro Propietario</a></li>
                <li><a href="dashboard.php">Panel Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="register-container">
            <h2>Registrarme como PROPIETARIO</h2>
            <form class="register-form" method="POST" action="procesar_registro.php">
            <input type="hidden" name="rol" value="Propietario">
            
            <label for="rut-propietario">RUT</label>
            <input id="rut-propietario" name="rut" type="text" placeholder="Ej: 12345678-9" required>

            <label for="nombre-propietario">Nombre Completo</label>
            <input id="nombre-propietario" name="nombre_completo" type="text" placeholder="Nombre y Apellidos" required>

            <label for="fecha-nacimiento-propietario">Fecha de Nacimiento</label>
            <input id="fecha-nacimiento-propietario" name="fecha_nacimiento" type="date" required>

            <label for="correo-propietario">Correo Electrónico</label>
            <input id="correo-propietario" name="correo" type="email" placeholder="correo@ejemplo.com" required>

            <label for="contraseña-propietario">Contraseña</label>
            <input id="contraseña-propietario" name="password" type="password" placeholder="Ingrese su contraseña" required>

            <label for="sexo-propietario">Sexo</label>
            <select id="sexo-propietario" name="sexo" required>
                <option value="">Seleccione una opción</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
                <option value="otro">Otro</option>
            </select>

            <label for="telefono-propietario">Teléfono Móvil</label>
            <input id="telefono-propietario" name="telefono" type="tel" placeholder="+56 9 XXXX XXXX" required>

            <label for="numero-propiedad">Nº de la propiedad según registro de Bienes Raíces</label>
            <input id="numero-propiedad" name="n_propiedad" type="text" placeholder="Ej: 123456-78" required>

            <button type="submit">Registrarse</button>
        </form>
        </section>
    </main>

    <footer class="site-footer" style="background:var(--color-primario);color:#fff;padding:24px 12px;">
        <div class="footer-top" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
            <div class="footer-brand">
                <a href="index.php" aria-label="Inicio">
                    <img src="assets/logo.png" alt="PNK Inmobiliaria" class="site-logo">
                </a>
            </div>
        </div>

        <div class="footer-bottom" style="margin-top:20px;display:flex;flex-wrap:wrap;justify-content:center;gap:10px;align-items:center;border-top:1px solid rgba(255,255,255,0.3);padding-top:16px;">
            <span>Registro Propietario</span>
            <span>|</span>
            <span class="social-links">
                <a href="https://www.linkedin.com" aria-label="LinkedIn" target="_blank" rel="noopener" style="color:#fff;text-decoration:none;">LinkedIn</a>
                <a href="https://www.instagram.com" aria-label="Instagram" target="_blank" rel="noopener" style="color:#fff;text-decoration:none;">Instagram</a>
            </span>
        </div>

        <p style="text-align:center;margin-top:16px;">&copy; 2024 PNK Inmobiliaria. Todos los derechos reservados.</p>
    </footer>
    <script>
        document.getElementById('form-propietario')?.addEventListener('submit', function(event) {
            event.preventDefault();
            window.location.href = 'registro-exitoso.php';
        });
    </script>
</body>
</html>

