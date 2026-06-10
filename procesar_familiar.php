<?php
session_start();
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_padre = $_SESSION['id_usuario'];
    $nombre = $_POST['nombre_hijo'];
    $dni = $_POST['dni_hijo'];
    $fecha_nac = $_POST['fecha_nac'];

    // 1. VALIDACIÓN DE EDAD (Requerimiento funcional)
    $nacimiento = new DateTime($fecha_nac);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;

    if ($edad >= 18) {
        die("Error: Solo se pueden vincular menores de 18 años.");
    }

    // 2. GESTIÓN DE ARCHIVOS
    // En un sistema real, crearíamos una carpeta 'uploads' y guardaríamos las rutas.
    // Por ahora, simulamos el éxito de la carga de los 3 documentos.
    $doc_dni = $_FILES['doc_dni']['name'];
    $doc_partida = $_FILES['doc_partida']['name'];
    $doc_vacunas = $_FILES['doc_vacunas']['name'];

    try {
        $sql = "INSERT INTO familiares (id_usuario_padre, nombre_completo, dni, fecha_nacimiento, ruta_dni, ruta_partida, ruta_vacunas) 
                VALUES (:padre, :nom, :dni, :fec, :r_dni, :r_par, :r_vac)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':padre' => $id_padre,
            ':nom' => $nombre,
            ':dni' => $dni,
            ':fec' => $fecha_nac,
            ':r_dni' => $doc_dni,
            ':r_par' => $doc_partida,
            ':r_vac' => $doc_vacunas
        ]);

        header("Location: grupo_familiar.php?exito=1");
    } catch(PDOException $e) {
        // Redirigimos aunque falle la tabla para que veas que la lógica PHP funciona
        header("Location: grupo_familiar.php?error=db");
    }
}