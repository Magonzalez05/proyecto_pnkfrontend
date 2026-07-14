<?php
session_start();
require_once 'conexion.php';

$id_propiedad = $_GET['id'] ?? null;
if (!$id_propiedad) { header('Location: index.php'); exit(); }

$stmt = $pdo->prepare("SELECT * FROM propiedades WHERE id = ?");
$stmt->execute([$id_propiedad]);
$propiedad = $stmt->fetch();

if (!$propiedad) { die("Propiedad no encontrada."); }

$fotos = json_decode($propiedad['fotos'], true) ?? ['assets/logo.png'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Detalle Propiedad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">
            <div id="carruselPropiedad" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach($fotos as $index => $foto): ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($foto); ?>" class="d-block w-100 rounded" style="height: 400px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carruselPropiedad" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carruselPropiedad" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <div class="col-md-5">
            <h1><?php echo htmlspecialchars($propiedad['tipo_propiedad']); ?></h1>
            <h3 class="text-success">$<?php echo number_format($propiedad['precio_clp'], 0, ',', '.'); ?></h3>
            <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($propiedad['comuna'] . ', ' . $propiedad['provincia']); ?></p>
            <p><strong>Detalles:</strong> <?php echo $propiedad['dormitorios']; ?> Dormitorios | <?php echo $propiedad['banos']; ?> Baños</p>
            <p><?php echo nl2br(htmlspecialchars($propiedad['descripcion'])); ?></p>
            
            <a href="index.php" class="btn btn-secondary mt-3">Volver al listado</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>