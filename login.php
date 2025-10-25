<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro</title>
</head>
<body>
    <h2>Iniciar sesión</h2>
    <form action="validate.php" method="POST">
        <label>Usuario:</label>
        <input type="text" name="username" required><br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Entrar">
    </form>
</body>
</html>
