<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Exitoso - PNK Inmobiliaria</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            max-width: 700px;
            margin: 80px auto;
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center; 
        }
        .success-container h1 {
            margin-bottom: 18px;
            color: var(--color-primario);
        }
        .success-container p {
            color: #4a4a4a;
            font-size: 1rem;
            margin-bottom: 24px;
        }
        .success-container a {
            display: inline-block;
            background: var(--color-secundario);
            color: #000;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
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
        <section class="success-container">
            <h1>¡Registro Exitoso!</h1>
            <p>Tu solicitud de registro ha sido recibida correctamente. Gracias por registrarte en PNK Inmobiliaria.</p>
            <a href="index.php">Volver al inicio</a>
        </section>
    </main>
</body>
</html>

