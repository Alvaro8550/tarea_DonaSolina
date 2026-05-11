<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doña Solina</title>

    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-container">

    <div class="login-image">
        <div class="overlay"></div>

        <div class="image-text">
            <h1>Doña Solina</h1>
            <p>Dulces regionales del Perú</p>
        </div>
    </div>

    <div class="login-form">

        <h2>HELLO!</h2>

        <p class="subtitle">
            Bienvenido al sistema de gestión de productos regionales.
        </p>

        <form action="validar.php" method="POST">

            <div class="input-group">
                <input type="email" name="correo" placeholder="Email o usuario" required>
            </div>

            <div class="input-group">
                <input type="password" name="contrasena" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="btn-login">
                INGRESAR →
            </button>

        </form>

    </div>

</div>

</body>
</html>
