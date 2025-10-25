<?php
session_start();

// Simulamos una base de datos de usuarios con hash seguro
$users = [
    "admin" => password_hash("123456", PASSWORD_DEFAULT)
];

// Sanitizar entradas
$username = htmlspecialchars($_POST['username']);
$password = $_POST['password'];

// Validar credenciales
if (isset($users[$username]) && password_verify($password, $users[$username])) {
    $_SESSION['user'] = $username;
    header("Location: index.php");
    exit();
} else {
    echo "Usuario o contraseña incorrectos.";
}
?>
