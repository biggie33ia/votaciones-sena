<?php
session_start(); // <-- INICIO DE SESIÓN AL PRINCIPIO

require __DIR__ . '/config/conexion.php';

$mensaje = "";

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Paso 1: verificar login desde inicio.php
if (!isset($_SESSION['usuario'])) {
    die("❌ Acceso no válido. <a href='inicio.php'>Inicia sesión</a>");
}

$usuario = $_SESSION['usuario'];

// Paso 2: procesar voto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['votar'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? null)) {
        $mensaje = "❌ Token CSRF inválido.";
    } else {
        $id_documento = $usuario['id_documento'];
        $opcion       = trim($_POST['opcion'] ?? '');

        if ($opcion === '') {
            $mensaje = "❌ Debes seleccionar una opción válida.";
        } else {
            // Verificar si ya votó
            $stmt = $conn->prepare("SELECT * FROM yavotaron WHERE doc = ?");
            $stmt->bind_param("i", $id_documento);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $mensaje = "❌ Ya has votado. No puedes votar de nuevo.";
            } else {
                // Registrar en yavotaron
                $stmt = $conn->prepare("INSERT INTO yavotaron (doc) VALUES (?)");
                $stmt->bind_param("i", $id_documento);
                $stmt->execute();
                $stmt->close();

                // Incrementar contador de la opción
                $stmt = $conn->prepare("UPDATE opciones SET contador = contador + 1 WHERE nombre = ?");
                $stmt->bind_param("s", $opcion);
                if ($stmt->execute()) {
                    $mensaje = "✅ Voto registrado con éxito. <a href='resultados.php'>Ver resultados</a>";
                } else {
                    $mensaje = "❌ Error al registrar el voto.";
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de votación</title>
</head>
<body>
    <h1>Sistema de votación</h1>

    <?php if ($mensaje): ?>
        <p><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <h2>
        Bienvenido <?php echo htmlspecialchars($usuario['nombre']); ?> 
        (Documento: <?php echo $usuario['id_documento']; ?>)<br>
        Programa: <?php echo htmlspecialchars($usuario['programa']); ?>
    </h2>

    <h3>Seleccione su candidato:</h3>
    <form method="post">
        <?php
        $res = $conn->query("SELECT nombre FROM opciones");
        while ($row = $res->fetch_assoc()):
        ?>
            <input type="radio" id="opcion_<?php echo htmlspecialchars($row['nombre']); ?>" 
                   name="opcion" value="<?php echo htmlspecialchars($row['nombre']); ?>" required>
            <label for="opcion_<?php echo htmlspecialchars($row['nombre']); ?>">
                <?php echo htmlspecialchars($row['nombre']); ?>
            </label><br>
        <?php endwhile; ?>

        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <button type="submit" name="votar">Votar</button>
    </form>
</body>
</html>
<?php
// Cerrar conexión  