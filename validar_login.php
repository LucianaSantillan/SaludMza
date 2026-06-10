<?php
session_start();
require 'conexion.php'; // Llamamos a la conexión real de la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $emailIngresado = trim($_POST['email']);
    $passIngresada = $_POST['contrasena'];

    try {
        // 1. Buscamos al usuario en la base de datos por su email
        $sql = "SELECT id, nombre_completo, contrasena_hash FROM usuarios WHERE email = :email";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':email', $emailIngresado);
        $stmt->execute();

        // Extraemos la fila del usuario encontrado
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Verificamos si el usuario existe y si la contraseña coincide
        // Usamos password_verify porque en el registro guardamos la contraseña encriptada (RNF 1.1)
        if ($usuario && password_verify($passIngresada, $usuario['contrasena_hash'])) {
            
            // ¡Login Exitoso! Guardamos sus datos en la sesión para usarlos en el resto de la app
            $_SESSION['usuario_conectado'] = true;
            $_SESSION['id_usuario'] = $usuario['id']; // Fundamental para saber quién es
            $_SESSION['nombre_usuario'] = $usuario['nombre_completo'];
            
            // Lo enviamos al panel de Mis Datos
            header("Location: index.php");
            exit();

        } else {
            // Si el correo no existe o la contraseña es incorrecta
            $_SESSION['error_login'] = "El correo o la contraseña son incorrectos.";
            header("Location: login.php");
            exit();
        }

    } catch(PDOException $e) {
        // Si hay un error con la base de datos (por ejemplo, si tus compañeras aún no la crean)
        $_SESSION['error_login'] = "Error de sistema: No se pudo conectar a la base de datos.";
        header("Location: login.php");
        exit();
    }

} else {
    header("Location: login.php");
    exit();
}
?>