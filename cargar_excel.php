<?php
session_start();
require __DIR__ . '/config/conexion.php';

// Importar PhpSpreadsheet (con tu autoload manual)
require __DIR__ . '/libs/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

// Solo usuarios con rol 'admin'
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
    die("❌ Acceso denegado. <a href='inicio.php'>Iniciar sesión</a>");
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensaje = "";

// Procesar subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $mensaje = "❌ Token CSRF inválido.";
    } elseif (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === 0) {

        $ext = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['xls', 'xlsx'])) {
            $mensaje = "❌ Solo se permiten archivos Excel (.xls, .xlsx)";
        } else {
            try {
                $ruta = $_FILES['archivo']['tmp_name'];
                $spreadsheet = IOFactory::load($ruta);
                $sheet = $spreadsheet->getActiveSheet();
                $datos = $sheet->toArray();

                $insertados = 0;

                foreach ($datos as $i => $fila) {
                    // Saltar encabezados (primera fila)
                    if ($i === 0) continue;

                    // Columnas: A=id_documento, B=nombre, C=ficha, D=programa
                    $id_documento = intval($fila[0] ?? 0);
                    $nombre       = trim($fila[1] ?? '');
                    $ficha        = intval($fila[2] ?? 0);
                    $programa     = trim($fila[3] ?? '');

                    if ($id_documento > 0 && $nombre !== '') {
                        // Verificar duplicado
                        $stmt = $conn->prepare("SELECT id_documento FROM usuarios WHERE id_documento = ?");
                        $stmt->bind_param("i", $id_documento);
                        $stmt->execute();
                        $res = $stmt->get_result();

                        if ($res->num_rows === 0) {
                            $rol = 'votante'; // rol por defecto
                            $stmt2 = $conn->prepare("INSERT INTO usuarios (id_documento, nombre, ficha, programa, rol) VALUES (?, ?, ?, ?, ?)");
                            $stmt2->bind_param("isiss", $id_documento, $nombre, $ficha, $programa, $rol);
                            if ($stmt2->execute()) {
                                $insertados++;
                            }
                            $stmt2->close();
                        }
                        $stmt->close();
                    }
                }

                $mensaje = "✅ Proceso finalizado. Se insertaron $insertados usuarios nuevos.";
            } catch (Exception $e) {
                $mensaje = "❌ Error al procesar el archivo: " . $e->getMessage();
            }
        }
    } else {
        $mensaje = "❌ No se cargó ningún archivo.";
    }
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
    <?php if ($mensaje): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form action="cargar_excel.php" method="post" enctype="multipart/form-data">
        <input type="file" name="archivo" accept=".xls,.xlsx" required>
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <button type="submit">Subir y Cargar</button>
    </form>
</body>
</html>
<?php
if (isset($conn)) {
    $conn->close();
}
