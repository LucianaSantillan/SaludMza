<?php
session_start();
// Seguridad: Si no hay sesión iniciada, redirige al login
if (!isset($_SESSION['usuario_conectado'])) { header("Location: login.php"); exit(); }
require 'conexion.php';

$id_usuario = $_SESSION['id_usuario'];
$estudios = [];

try {
    // Consulta SQL real: Buscamos los estudios médicos que pertenecen a este paciente
    // Tus compañeras crearán la tabla 'estudios_medicos' en su base de datos
    $sql = "SELECT id, tipo_estudio, fecha_estudio, medico_solicitante, ruta_pdf 
            FROM estudios_medicos 
            WHERE id_usuario = :usuario 
            ORDER BY fecha_estudio DESC";
            
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $id_usuario);
    $stmt->execute();
    $estudios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    // Red de seguridad: si la tabla no existe aún, evitamos que la app se rompa
    $error_estudios = "El historial digital se activará cuando tus compañeras creen la tabla de estudios.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Resultados - SaludMza</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="bg-blue-50 text-slate-800 font-sans min-h-screen pb-20">

    <header class="w-full sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm flex justify-between items-center px-4 py-3">
        <h1 class="text-xl font-bold text-blue-700">Historial Médico</h1>
        <a href="index.php" class="material-symbols-outlined text-gray-500">person</a>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 pt-6 flex flex-col gap-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-lg font-semibold text-gray-800">Mis Estudios Digitales</h2>
            <p class="text-xs text-gray-400 mt-1">Aquí puedes ver y descargar tus informes médicos emitidos en formato PDF.</p>
        </div>

        <section class="flex flex-col gap-4">
            
            <?php if (isset($error_estudios)): ?>
                <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-4 rounded-xl text-sm flex items-center gap-3">
                    <span class="material-symbols-outlined text-2xl">folder_managed</span>
                    <p><?php echo $error_estudios; ?></p>
                </div>

            <?php elseif (empty($estudios)): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 flex flex-col items-center text-center">
                    <span class="material-symbols-outlined text-gray-300 text-5xl mb-2">clinical_notes</span>
                    <h3 class="font-semibold text-gray-700">Sin estudios registrados</h3>
                    <p class="text-sm text-gray-500">Aún no se han cargado resultados de laboratorio o imágenes para tu cuenta.</p>
                </div>

            <?php else: ?>
                <?php foreach ($estudios as $estudio): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center hover:border-blue-300 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl">description</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-base"><?php echo htmlspecialchars($estudio['tipo_estudio']); ?></h4>
                                <p class="text-xs text-gray-500">Solicitado por: <?php echo htmlspecialchars($estudio['medico_solicitante']); ?></p>
                                <p class="text-[11px] text-gray-400 mt-1 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span> 
                                    <?php echo htmlspecialchars($estudio['fecha_estudio']); ?>
                                </p>
                            </div>
                        </div>
                        
                        <a href="descargar_resultado.php?id=<?php echo $estudio['id']; ?>" class="w-10 h-10 bg-gray-50 hover:bg-blue-600 hover:text-white rounded-full flex items-center justify-center text-blue-600 transition-all shadow-sm">
                            <span class="material-symbols-outlined">download</span>
                        </a>
                    </div>
                <?php endforeach; ?>
                
            <?php endif; ?>

        </section>
    </main>
</body>
</html>