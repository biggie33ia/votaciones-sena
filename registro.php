<?php
session_start(); // Inicia sesión al principio

require __DIR__ . '/config/conexion.php';

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Procesar el registro solo si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? null)) {
        die("❌ Token CSRF inválido.");
    }

    // Recibir datos del formulario
    $id_documento = intval($_POST['id_documento'] ?? 0);
    $nombre       = trim($_POST['nombre'] ?? '');
    $ficha        = intval($_POST['ficha'] ?? 0);
    $programa     = trim($_POST['programa'] ?? '');

    // Validar campos obligatorios
    if ($id_documento === 0 || $nombre === '' || $ficha === 0 || $programa === '') {
        die("❌ Todos los campos son obligatorios.");
    }

    // Verificar si ya existe ese documento
    $stmt = $conn->prepare("SELECT id_documento FROM usuarios WHERE id_documento = ?");
    $stmt->bind_param("i", $id_documento);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        die("❌ Este documento ya está registrado.");
    }
    $stmt->close();

    // Insertar nuevo usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (id_documento, nombre, ficha, programa) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $id_documento, $nombre, $ficha, $programa);

    if ($stmt->execute()) {
        echo "✅ Usuario registrado con éxito. <a href='inicio.php'>Iniciar sesión</a>";
    } else {
        echo "❌ Error al registrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de votantes</title>
</head>
<body>
    <h1>Registro de votantes</h1>

    <form method="post">
        <label for="id_documento">Número de documento:</label>
        <input type="number" id="id_documento" name="id_documento" required><br><br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="ficha">Número de ficha:</label>
        <input type="number" id="ficha" name="ficha" required><br><br>

        <label for="programa">Programa:</label>
        <input type="text" id="programa" name="programa" required><br><br>

        <!-- Token CSRF oculto -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <button type="submit">Registrarse</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="inicio.php">Inicia sesión aquí</a></p>
</body>
</html>
<?php
// Cerrar conexión