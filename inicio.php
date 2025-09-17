<?php
// 🔎 Mostrar errores en pantalla para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); // <-- Siempre debe estar de primero

require __DIR__ . '/config/conexion.php';

$mensaje = "";

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? null)) {
        $mensaje = "❌ Token CSRF inválido.";
    } else {
        $id_documento = intval($_POST['id_documento'] ?? 0);
        $nombre       = trim($_POST['nombre'] ?? '');

        if ($id_documento === 0 || $nombre === '') {
            $mensaje = "❌ Debes llenar todos los campos.";
        } else {
            // Buscar usuario en la BD
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_documento = ? AND nombre = ?");
            if (!$stmt) {
                die("❌ Error en la consulta: " . $conn->error);
            }

            $stmt->bind_param("is", $id_documento, $nombre);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $_SESSION['usuario'] = $result->fetch_assoc();
                $mensaje = "✅ Inicio de sesión exitoso. <a href='sufragio.php'>Ir a votar</a>";
            } else {
                $mensaje = "❌ Usuario o documento incorrectos. <a href='registrarse.php'>Registrarse aquí</a>";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
</head>
<body>
    <h1>Inicio de Sesión</h1>

    <?php if ($mensaje): ?>
        <p><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <form action="inicio.php" method="post">
        <label for="id_documento">Documento:</label>
        <input type="number" name="id_documento" id="id_documento" required><br><br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <button type="submit">Ingresar</button>
    </form>
</body>
</html>
<?php
// Cerrar conexión