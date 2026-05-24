<?php
require_once "../Model/conexion.php";

class UserController {

    private $db;

    public function __construct() {
        global $conexion;
        $this->db = $conexion;
    }

    // LOGIN
    public function login($email, $password) {
        $sql  = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['id']     = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['rol']    = $user['rol'];
            return "OK";
        }
        return "Email o contraseña incorrectos";
    }

    // REGISTER
    public function register($datos) {
        $hash = password_hash($datos['password'], PASSWORD_BCRYPT);
        $sql  = "INSERT INTO usuarios (nombre, email, password, ciudad, edad, preferencias, imagen, rol)
                 VALUES (:nombre, :email, :password, :ciudad, :edad, :preferencias, :imagen, :rol)";
        $stmt = $this->db->prepare($sql);
        $ok   = $stmt->execute([
            ':nombre'       => $datos['nombre'],
            ':email'        => $datos['email'],
            ':password'     => $hash,
            ':ciudad'       => $datos['ciudad'],
            ':edad'         => $datos['edad'],
            ':preferencias' => $datos['preferencias'],
            ':imagen'       => $datos['imagen'],
            ':rol'          => $datos['rol']
        ]);
        return $ok ? "OK" : "Error al registrar usuario";
    }

    // LOGOUT
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ../View/login_Admin.php");
        exit();
    }
git add .
git commit -m "arreglo UserController, añado actualizar y eliminar"
git push
// ACTUALIZAR DATOS PERSONALES 
    public function actualizarDatos($id, $nombre, $ciudad, $edad, $preferencias) {
        $sql  = "UPDATE usuarios SET nombre = :nombre, ciudad = :ciudad, edad = :edad, preferencias = :preferencias WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'   => $nombre,
            ':ciudad'   => $ciudad,
            ':edad'  => $edad,
            ':preferencias' => $preferencias,
            ':id'  => $id
        ]);
    }

    // ACTUALIZAR PASSWORD 
    public function cambiarPassword($id, $actual, $nueva) {
        $sql  = "SELECT password FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row  = $stmt->fetch();

        if (!$row || !password_verify($actual, $row['password'])) {
            return false;
        }

        $hash = password_hash($nueva, PASSWORD_BCRYPT);
        $sql2 = "UPDATE usuarios SET password = :password WHERE id = :id";
        $stmt2 = $this->db->prepare($sql2);
        return $stmt2->execute([':password' => $hash, ':id' => $id]);
    }

    // ELIMINAR CUENTA 
    public function eliminarCuenta($id) {
        $sql  = "UPDATE usuarios SET activo = 0 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }}