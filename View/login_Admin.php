<?php
session_start();
require_once "../Controller/UserController.php";
$controller = new UserController();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } else {
        $resultado = $controller->login($email, $password);
        if ($resultado === "OK") {
            if ($_SESSION["rol"] === "admin") {
                header("Location: perfil_admin.php");
            } else {
                header("Location: eventos.php");
            }
            exit();
        } else {
            $error = $resultado;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login – The Cabinet</title>
</head>
<body>
<h2>The Cabinet – Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="">
    Email: <input type="email" name="email"><br><br>
    Contraseña: <input type="password" name="password"><br><br>
    <button type="submit">Entrar</button>
</form>

<p><a href="registro de usuario(comun).php">¿No tienes cuenta? Regístrate</a></p>
</body>
</html>