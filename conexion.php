<?php
// Configuración de conexión a tu XAMPP local
$servidor = "localhost";
$usuario = "root";
$password = ""; // En XAMPP, root no tiene contraseña por defecto

try {
    // 1. Conectamos al servidor de MySQL general
    $conexion = new PDO("mysql:host=$servidor", $usuario, $password);
    // Configuramos los errores para que nos avise si algo falla
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Creamos la base de datos si no existe
    $sqlDB = "CREATE DATABASE IF NOT EXISTS saludmza COLLATE utf8mb4_spanish_ci";
    $conexion->exec($sqlDB);
    echo "✅ Base de datos 'saludmza' creada o verificada correctamente.<br>";

    // 3. Le decimos a PHP que use esa base de datos
    $conexion->exec("USE saludmza");

    // 4. Creamos la tabla de Cobertura Médica
    $sqlCobertura = "CREATE TABLE IF NOT EXISTS cobertura_medica (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_proveedor VARCHAR(100) NOT NULL,
        plan VARCHAR(50)
    )";
    $conexion->exec($sqlCobertura);
    echo "✅ Tabla 'cobertura_medica' lista.<br>";

    // 5. Creamos la tabla de Usuarios (Módulo 1 de tus requerimientos [cite: 1, 137, 138])
    $sqlUsuarios = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_completo VARCHAR(150) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        telefono VARCHAR(20),
        numero_afiliado VARCHAR(50),
        rango_edad VARCHAR(20),
        contrasena_hash VARCHAR(255) NOT NULL,
        id_cobertura INT,
        FOREIGN KEY (id_cobertura) REFERENCES cobertura_medica(id)
    )";
    $conexion->exec($sqlUsuarios);
    echo "✅ Tabla 'usuarios' lista.<br>";

} catch(PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}

// Cerramos la conexión
$conexion = null;
?>