<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida - Examen Parcial LP3</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .welcome-container {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .welcome-title {
            color: #155724;
            margin-bottom: 20px;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-button:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-title">Mi Sitio Web</h1>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.html" class="nav-link">Inicio</a>
                </li>
                <li class="nav-item">
                    <a href="contactos.php" class="nav-link">Contactos</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container">
        <div class="welcome-container">
            <h1 class="welcome-title">¡Bienvenido <?php echo isset($_GET['nombre']) ? htmlspecialchars($_GET['nombre']) : 'Invitado'; ?>!</h1>
            <p>Gracias por contactarnos. Tu información ha sido guardada correctamente.</p>
            <a href="contactos.php" class="back-button">Volver a Contactos</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p><strong>Desarrollador:</strong> Marcelo Silvero</p>
            <p><strong>Contacto:</strong> +595 981 234 567</p>
            <p><strong>Red Social:</strong> <a href="https://github.com/chelosil/Examen_parcial_lp3" target="_blank">GitHub</a></p>
        </div>
    </footer>
</body>
</html>