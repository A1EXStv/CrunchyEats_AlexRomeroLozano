<?php 

require_once "src/DAO/usuarioDAO.php";
require_once "src/models/Usuario.php";

class registroController {
   
   
    private $usuarioDAO;

    
        public function index() {
            $view = 'views/registro.php';
            require 'src/views/registro.php';
        }


        public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre     = trim($_POST['nombre'] ?? '');
            $telefono   = trim($_POST['telefono'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $contraseña = $_POST['contraseña'] ?? '';
            $rol        = $_POST['rol'] ?? 'usuario';

            // Validaciones básicas
            if (empty($nombre) || empty($telefono) || empty($email) || empty($contraseña)) {
                $_SESSION['error'] = "Todos los campos son obligatorios.";
                header("Location: index.php?controller=registro&action=index");
                exit;
            }

            // Comprobar si el email ya existe en la BD
             $usuarioDAO = new UsuarioDAO();

            if ($usuarioDAO->emailExiste($email)) {
                $_SESSION['error'] = "El email ya está registrado.";
                header("Location: index.php?controller=registro&action=index");
                exit;
            }

            // Hashear contraseña de forma segura
            $hash = password_hash($contraseña, PASSWORD_DEFAULT);

            // Guardar usuario en BD
            $registrado = $usuarioModel->crearUsuario($nombre, $telefono, $email, $hash, $rol);

            if ($registrado) {
                $_SESSION['success'] = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
                header("Location: index.php?controller=login&action=index");
                exit;
            } else {
                $_SESSION['error'] = "Error al crear cuenta.";
                header("Location: index.php?controller=registro&action=index");
                exit;
            }
        }
    }

}
?>