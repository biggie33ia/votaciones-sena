<?php
require __DIR__ . '/config/conexion.php';

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
</head>
<body>
    <h1>Registro de usuario</h1>
    <form method="post" action="registro.php">
        <label for="id_documento">Documento:</label>
        <input type="number" id="id_documento" name="id_documento" required><br><br>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="ficha">Ficha:</label>
        <input type="number" id="ficha" name="ficha" required><br><br>

        <label for="programa">Programa:</label>
        <input type="text" id="programa" name="programa" required><br><br>

        <!-- Token oculto -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <button type="submit">Registrarse</button>
    </form>
</body>
</html>
<?php
// Procesar el formulario   