<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h1>Iniciar Sesión</h1>

    <form action="../public/login.php" method="POST">

        <input type="email" name="correo" placeholder="Correo" required>
        <br><br>

        <input type="password" name="password" placeholder="Contraseña" required>
        <br><br>

        <button type="submit">
            Ingresar
        </button>

    </form>

</body>
</html>