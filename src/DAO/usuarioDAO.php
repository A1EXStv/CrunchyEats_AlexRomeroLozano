<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioDAO {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo; // Debe ser una instancia de PDO
    }

    // Buscar usuario por email
    public function obtenerPorEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
            return new Usuario(
                $fila['id_usuario'],
                $fila['nombre'],
                $fila['email'],
                $fila['contraseña'],
                $fila['telefono'],
                $fila['rol']
            );
        } else{
             return null;
        }
    }

   public function emailExiste($email) {
        $sql = $this->db->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
        $sql->execute([':email' => $email]);
        return $sql->rowCount() > 0;
    }

    public function crear(Usuario $usuario) {
        $sql = $this->db->prepare("
            INSERT INTO usuarios (nombre, telefono, email, contraseña, rol)
            VALUES (:nombre, :telefono, :email, :password, :rol)
        ");
    }
    
    public function verificarLogin($email, $contraseña) {
        $usuario = $this->obtenerPorEmail($email);
        var_dump($contraseña);
        var_dump($usuario->getContraseña());

        if (password_verify($contraseña, $usuario->getContraseña())) {
            return $usuario;
        }
        return null;
    }

    public function obtenerTodos() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios");
        $usuarios = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = new Usuario(
                $fila['id_usuario'],
                $fila['nombre'],
                $fila['email'],
                $fila['contraseña'],
                $fila['telefono'],
                $fila['rol']
            );
        }
        return $usuarios;
    }
}
