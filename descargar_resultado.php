<?php
session_start();
// Seguridad estricta: si el usuario no inició sesión, bloquea la descarga
if (!isset($_SESSION['usuario_conectado'])) { die("Acceso denegado."); }
require 'conexion.php';

// Verificamos que se haya enviado un ID válido por la URL (ej: descargar_resultado.php?id=5)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_estudio = $_GET['id'];
    $id_usuario = $_SESSION['id_usuario'];

    try {
        // Buscamos el estudio y verificamos por seguridad que pertenezca al usuario logueado
        $sql = "SELECT ruta_pdf, tipo_estudio FROM estudios_medicos WHERE id = :id AND id_usuario = :usuario";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id_estudio);
        $stmt->bindParam(':usuario', $id_usuario);
        $stmt->execute();
        
        $estudio = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($estudio) {
            // Ruta física donde se almacenan los PDFs en tu servidor
            $ruta_archivo = "uploads/pdf/" . $estudio['ruta_pdf'];

            // Verificamos si el archivo realmente existe físicamente en el disco
            if (file_exists($ruta_archivo)) {
                
                // CABECERAS HTTP: Le dicen al navegador que interprete este flujo como un archivo descargable
                header('Content-Description: File Transfer');
                header('Content-Type: application/pdf');
                // Nombramos el archivo de forma prolija para la descarga del usuario
                header('Content-Disposition: attachment; filename="' . $estudio['tipo_estudio'] . '.pdf"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($ruta_archivo));
                
                // Limpia el búfer del sistema y lee el archivo para entregarlo
                ob_clean();
                flush();
                readfile($ruta_archivo);
                exit;
            } else {
                echo "El archivo PDF físico no se encuentra en el servidor.";
            }
        } else {
            echo "Estudio no encontrado o no tienes permisos para acceder a él.";
        }
    } catch(PDOException $e) {
        echo "Error en el sistema de descargas.";
    }
} else {
    echo "Petición inválida.";
}
?>