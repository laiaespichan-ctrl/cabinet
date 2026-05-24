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

    } else if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== 0) {
        $error = "Debes subir una imagen";
    } else {

        // Guardar imagen (indicado solo para admin)
        $nombreImagen = $_FILES['imagen']['name'];
        $ruta = "uploads/" . $nombreImagen;

       $nombreImagen = $_FILES['imagen']['name'];
$ruta = "uploads/" . $nombreImagen;

move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
       $datos = [
    "nombre" => $usuario,
    "email" => $correo,
    "password" => $password,
    "ciudad" => $ciudad,
    "edad" => $edad,
    "preferencias" => $preferencia,
    "imagen" => $nombreImagen,
    "rol" => "admin"
];

$resultado = $controller->register($datos);

if ($resultado === "OK") {
    header("Location: index.php");
    exit();
} else {
    $error = $resultado;
} } }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro admin</title>
</head>
<body>

<h2>Registro Usuario Admin</h2>

<?php
if (isset($error)) {
    echo "<p style='color:red'>$error</p>";
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    Usuario: <input type="text" name="usuario"><br>
    Correo: <input type="email" name="correo"><br>
    Contraseña: <input type="password" name="password"><br>
    Ciudad: <input type="text" name="ciudad"><br>
    Edad: <input type="number" name="edad" min="18" max="99"><br>

    Preferencias:
    <select name="preferencia">
        <option value="">Selecciona</option>
        <option value="Hombre">Hombre</option>
        <option value="Mujer">Mujer</option>
        <option value="Ambos">Ambos</option>
    </select>
    <br>
    Imagen: <input type="file" name="imagen"><br><br>

    <button type="submit">Registrar Admin</button>
</form>

</body>
</html>
