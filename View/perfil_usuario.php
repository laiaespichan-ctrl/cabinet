<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login_Admin.php");
    exit();
}
require_once "../Controller/UserController.php";
$controller = new UserController();
$error = "";
$exito = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1.2 Actualizar datos
    if (isset($_POST['accion']) && $_POST['accion'] === 'datos') {
        $ok = $controller->actualizarDatos(
            $_SESSION['id'],
            $_POST['nombre'],
            $_POST['ciudad'],
            $_POST['edad'],
            $_POST['preferencias']
        );
        if ($ok) {
            $_SESSION['nombre'] = $_POST['nombre'];
            $exito = "Datos actualizados correctamente.";
        } else {
            $error = "Error al actualizar.";
        }
    }

    // 1.3 Cambiar password
    if (isset($_POST['accion']) && $_POST['accion'] === 'password') {
        $ok = $controller->cambiarPassword(
            $_SESSION['id'],
            $_POST['password_actual'],
            $_POST['password_nueva']
        );
        if ($ok) {
            $exito = "Contraseña cambiada correctamente.";
        } else {
            $error = "La contraseña actual no es correcta.";
        }
    }

    // 1.4 Eliminar cuenta
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $controller->eliminarCuenta($_SESSION['id']);
        session_destroy();
        header("Location: login_Admin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mi perfil</title>
</head>

<body>

    <h2>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></h2>

    <?php if ($exito): ?>
        <p style="color:green;"><?= $exito ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <!-- 1.2 Cambiar datos -->
    <h3>Cambiar datos personales</h3>
    <form action="" method="POST">
        <input type="hidden" name="accion" value="datos">
        Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($_SESSION['nombre']) ?>"><br><br>
        Ciudad: <input type="text" name="ciudad"><br><br>
        Edad: <input type="number" name="edad" min="18" max="99"><br><br>
        Preferencias:
        <select name="preferencias">
            <option value="Hombre">Hombre</option>
            <option value="Mujer">Mujer</option>
            <option value="Ambos">Ambos</option>
        </select><br><br>
        <button type="submit">Guardar cambios</button>
    </form>

    <br>

    <!-- 1.3 Cambiar password -->
    <h3>Cambiar contraseña</h3>
    <form action="" method="POST">
        <input type="hidden" name="accion" value="password">
        Contraseña actual: <input type="password" name="password_actual"><br><br>
        Nueva contraseña: <input type="password" name="password_nueva"><br><br>
        <button type="submit">Cambiar contraseña</button>
    </form>

    <br>

    <!-- 1.4 Eliminar cuenta -->
    <h3>Darse de baja</h3>
    <form action="" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta?');">
        <input type="hidden" name="accion" value="eliminar">
        <button type="submit">Eliminar cuenta</button>
    </form>

    <br>
    <a href="logout.php">Cerrar sesión</a>

</body>

</html>