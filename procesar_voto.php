<?php
session_start(); // <-- INICIO DE SESIÓN AL PRINCIPIO

require __DIR__ . '/config/conexion.php';

// Verificar sesión activa
if (!isset($_SESSION['usuario'])) {
    die("❌ Acceso no válido. <a href='inicio.php'>Inicia sesión</a>");
}

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Consultar opciones de votación
$sql = "SELECT id, nombre_opcion FROM opciones";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Votación</title>
</head>
<body>
    <h1>Bienvenido, votante <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></h1>
    <h2>Seleccione su candidato:</h2>

    <form method="post" action="guardar_voto.php">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <input type="radio" id="opcion_<?php echo $row['id']; ?>" name="opcion" value="<?php echo $row['id']; ?>" required>
                <label for="opcion_<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['nombre_opcion']); ?>
                </label><br>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay opciones disponibles.</p>
        <?php endif; ?>

        <!-- Token oculto -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <button type="submit">Votar</button>
    </form>
</body>
</html>
<?php
// Cerrar conexión  