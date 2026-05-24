<?php
require_once "../Controller/UserController.php";
$controller = new UserController();
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST['usuario'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';
    $ciudad = $_POST['ciudad'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $preferencia = $_POST['preferencia'] ?? '';

    if (empty($usuario) || empty($correo) || empty($password) ||
        empty($ciudad) || empty($edad) || empty($preferencia)) {

        $error = "Todos los campos son obligatorios";
    } else {

       require_once "../Model/conexion.php";

        $datos = [
    "nombre" => $usuario,
    "email" => $correo,
    "password" => $password,
    "ciudad" => $ciudad,
    "edad" => $edad,
    "preferencias" => $preferencia,
    "imagen" => null,
    "rol" => "usuario"
];

$resultado = $controller->register($datos);

if ($resultado === "OK") {
    header("Location: login_Admin.php");
    exit();
} else {
    $error = $resultado;
} } }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro Usuario</title>
</head>
<body>
<h2>Registro usuario común</h2>

<?php
if (isset($error)) {
    echo "<p style='color:red'>$error</p>";
}
?>

<form action="" method="POST">
    Usuario: <input type="text" name="usuario"><br>
    Correo: <input type="email" name="correo"><br>
    Contraseña: <input type="password" name="password"><br>
    Ciudad: <input type="text" name="ciudad"><br>
    Edad: <input type="number" name="edad" min="18" max="99"><br>

    Preferencias:
    <select name="preferencia">
        <option value="">Selecciona </option>
        <option value="Hombre">Hombre</option>
        <option value="Mujer">Mujer</option>
        <option value="Ambos">Ambos</option>
    </select>  <br>

    <button type="submit">Registrarse</button>
</form>

</body>
</html>
