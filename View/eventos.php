<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../View/login_Admin.php");
    exit();
}
require_once "../Controller/EventController.php";
$controller = new EventController();
$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Crear evento
    if ($_POST['accion'] === 'crear') {
        $ok = $controller->crear(
            $_POST['titulo'],
            $_POST['descripcion'],
            $_POST['fecha'],
            $_POST['ciudad']
        );
        if ($ok) {
            $exito = "Evento creado correctamente.";
        } else {
            $error = "Error al crear el evento.";
        }
    }

    //Actualizar evento
    if ($_POST['accion'] === 'actualizar') {
        $ok = $controller->actualizar(
            $_POST['id'],
            $_POST['titulo'],
            $_POST['descripcion'],
            $_POST['fecha'],
            $_POST['ciudad']
        );
        if ($ok) {
            $exito = "Evento actualizado.";
        } else {
            $error = "Error al actualizar.";
        }
    }
}

// Eliminar evento
if (isset($_GET['eliminar'])) {
    $controller->eliminar($_GET['eliminar']);
    header("Location: eventos.php");
    exit();
}

// Leer todos los eventos
$eventos = $controller->listar();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Eventos – The Cabinet</title>
</head>

<body>

    <h2>The Cabinet – Eventos</h2>
    <a href="perfil_usuario.php">Mi perfil</a> |
    <a href="logout.php">Cerrar sesión</a>

    <br><br>

    <?php if ($exito): ?>
        <p style="color:green;"><?= $exito ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <!-- Crear evento -->
    <h3>Crear evento</h3>
    <form action="" method="POST">
        <input type="hidden" name="accion" value="crear">
        Título: <input type="text" name="titulo" required><br><br>
        Descripción: <textarea name="descripcion"></textarea><br><br>
        Fecha: <input type="date" name="fecha" required><br><br>
        Ciudad: <input type="text" name="ciudad" required><br><br>
        <button type="submit">Crear evento</button>
    </form>

    <hr>

    <!-- Leer eventos -->
    <h3>Todos los eventos</h3>
    <?php if (!empty($eventos)): ?>
        <?php foreach ($eventos as $ev): ?>
            <div style="border:1px solid #181515">
                <p><strong><?= htmlspecialchars($ev['titulo']) ?></strong></p>
                <p><?= htmlspecialchars($ev['descripcion']) ?></p>
                <p>Fecha: <?= $ev['fecha'] ?> | Ciudad: <?= htmlspecialchars($ev['ciudad']) ?></p>

                <!-- Actualizar -->
                <details>
                    <summary>Editar</summary>
                    <form action="" method="POST">
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="id" value="<?= $ev['id'] ?>">
                        Título: <input type="text" name="titulo" value="<?= htmlspecialchars($ev['titulo']) ?>"><br><br>
                        Descripción: <textarea name="descripcion"><?= htmlspecialchars($ev['descripcion']) ?></textarea><br><br>
                        Fecha: <input type="date" name="fecha" value="<?= $ev['fecha'] ?>"><br><br>
                        Ciudad: <input type="text" name="ciudad" value="<?= htmlspecialchars($ev['ciudad']) ?>"><br><br>
                        <button type="submit">Guardar</button>
                    </form>
                </details>

                <!-- Eliminar -->
                <a href="eventos.php?eliminar=<?= $ev['id'] ?>" onclick="return confirm('¿Eliminar este evento?');">Eliminar</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay eventos todavía.</p>
    <?php endif; ?>

</body>

</html>