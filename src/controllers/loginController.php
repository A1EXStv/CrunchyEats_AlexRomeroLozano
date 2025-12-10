<?php
require_once "src/DAO/usuarioDAO.php";
require_once "src/models/Usuario.php";

class LoginController {

    private $usuarioDAO;

    public function __construct() {
        $pdo = new PDO("mysql:host=localhost;dbname=crunchyeats;charset=utf8", "root", "");
        $this->usuarioDAO = new UsuarioDAO($pdo);
        session_start();
    }

    public function index() {
        $view = 'views/login.php';
        require 'src/views/login.php';
    }

    public function auth() {
        if (isset($_POST['email'], $_POST['contraseña'])) {
            $email = $_POST['email'];
            $contraseña = $_POST['contraseña'];

            $usuario = $this->usuarioDAO->verificarLogin($email, $contraseña);

            if ($usuario) {
                $_SESSION['usuario'] = [
                    'id' => $usuario->getId_usuario(),
                    'nombre' => $usuario->getNombre(),
                    'email' => $usuario->getEmail(),
                    'rol' => $usuario->getRol()
                ];

                header("Location: index.php?controller=home&action=index");
                exit;
            } else {
                $error = "Email o contraseña incorrectos";
                require 'src/views/login.php';
            }
        } else {
            $error = "Debe completar todos los campos";
            require 'src/views/login.php';
        }
    }

    

    public function store() {
        if (isset($_POST['nombre'], $_POST['email'], $_POST['contraseña'])) {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);

            $usuario = new Usuario(null, $nombre, $email, $contraseña);

            if ($this->usuarioDAO->crearUsuario($usuario)) {
                header("Location: index.php?controller=login&action=index");
                exit;
            } else {
                $error = "Error al registrar usuario";
                require 'src/views/register.php';
            }
        } else {
            $error = "Debe completar todos los campos";
            require 'src/views/register.php';
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?controller=login&action=index");
        exit;
    }
}
