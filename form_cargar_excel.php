<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario'])) {
    die("❌ Acceso no válido. <a href='inicio.php'>Inicia sesión</a>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Excel</title>
</head>
<body>
    <h1>Cargar archivo Excel</h1>
    <form action="cargar_excel.php" method="post" enctype="multipart/form-data">
        <label for="archivo">Selecciona un archivo Excel:</label><br><br>
        <input type="file" name="archivo" id="archivo" accept=".xlsx, .xls" required><br><br>
        <button type="submit">Subir y Cargar</button>
    </form>
</body>
</html>
