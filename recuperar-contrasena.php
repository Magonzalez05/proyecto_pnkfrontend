<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - PNK Inmobiliaria</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0; }
        .login-extra { font-size: 0.85rem; margin-top: 6px; }
        .social-links a { color: white; margin: 0 6px; text-decoration: none; }
    </style>
</head>
<body id="recuperar-contrasena">
    <div class="top-bar"> 
        <form id="form-login" class="login-form" method="POST" action="procesar_login.php" role="form" aria-label="Login">
            <label class="sr-only" for="login-email">Correo electrónico</label>
            <input id="login-email" name="correo" type="email" placeholder="Email" aria-label="Correo electrónico" required>
            <label class="sr-only" for="login-pass">Contraseña</label>
            <input id="login-pass" name="password" type="password" placeholder="Contraseña" aria-label="Contraseña" required>
            <button type="submit">Iniciar Sesión</button>
            <div class="login-extra"><a href="recuperar-contrasena.php" aria-label="Recuperar Contraseña">Recuperar Contraseña</a></div>
        </form>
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
            <h2>Recuperar Contraseña</h2>
            <form class="register-form" method="POST" action="#" aria-label="Formulario de recuperación de contraseña">
                <label for="email-recuperacion">Correo Electrónico</label>
                <input id="email-recuperacion" type="email" placeholder="correo@ejemplo.com" required>

                <p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>

                <button type="submit">Enviar enlace de recuperación</button>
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
</body>
</html>

