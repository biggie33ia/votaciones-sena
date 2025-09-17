<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<form method="post" action="registro.php">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <!-- otros campos -->
    <button type="submit">Registrarse</button>
</form>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Votación</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-container text-center">
            <h1>🗳️ Sistema de Votación</h1>
            <p class="mb-4">Ingresa tu número de documento para votar o regístrate si es tu primera vez.</p>
            <form method="POST" action="inicio.php" class="mb-4">
                <div class="input-group mb-3">
                    <input type="text" name="documento" class="form-control" required placeholder="Número de documento" pattern="[0-9]{6,20}" title="Ingresa un documento válido (6-20 dígitos)">
                </div>
                <button type="submit" class="boton-desvanecido">
                    <i class="fas fa-vote-yea"></i> Votar
                </button>
            </form>
            <div class="text-center">
                <p>¿No estás registrado?</p>
                <a href="registrarse.php" class="boton-desvanecido" style="background: #6c757d;">
                    <i class="fas fa-user-plus"></i> Registrarse
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php       