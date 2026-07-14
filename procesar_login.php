<?php
session_start();
require_once 'conexion.php';

// Validar que los datos vengan del formulario POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$correo = trim($_POST['correo'] ?? '');
$password = $_POST['password'] ?? '';

// Función para mostrar SweetAlert y redirigir
function mostrarAlerta($icono, $titulo, $texto, $redireccion) {
    echo "<!DOCTYPE html><html lang='es'><head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head><body style='background-color: #f4f6f9;'>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '{$icono}',
                title: '{$titulo}',
                text: '{$texto}',
                confirmButtonColor: '#00a859'
            }).then(() => {
                window.location.href = '{$redireccion}';
            });
        });
    </script>";
    echo "</body></html>";
    exit();
}

if (empty($correo) || empty($password)) {
    mostrarAlerta('warning', 'Campos vacíos', 'Por favor, ingresa tu correo y contraseña.', 'index.php');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ? LIMIT 1");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        
        // VALIDACIÓN DE ESTADO
        if (isset($usuario['estado']) && strtolower($usuario['estado']) !== 'aprobado') {
            mostrarAlerta('info', 'Cuenta en Revisión', 'Un administrador debe aprobar tu solicitud antes de poder ingresar.', 'index.php');
        }

        // SESIÓN APROBADA
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre_completo'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['foto'] = !empty($usuario['foto']) ? $usuario['foto'] : 'https://cataas.com/cat/cute';
        
        header('Location: dashboard.php');
        exit();

    } else {
        mostrarAlerta('error', 'Acceso Denegado', 'El correo o la contraseña son incorrectos.', 'index.php');
    }

} catch (PDOException $e) {
    mostrarAlerta('error', 'Error del Servidor', 'No nos pudimos conectar a la base de datos.', 'index.php');
}
?>