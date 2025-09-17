<?php
require __DIR__ . '/config/conexion.php';

// Consultar resultados desde la tabla opciones
$sql = "SELECT nombre, contador FROM opciones";
$res = $conn->query($sql);

$opciones = [];
$votos = [];

while ($row = $res->fetch_assoc()) {
    $opciones[] = $row['nombre'];
    $votos[] = $row['contador'];
}

// Devolver en formato JSON
echo json_encode([
    'labels' => $opciones,
    'data'   => $votos
]);
$conn->close();
?>
<?php   