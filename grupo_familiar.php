<?php
session_start();
if (!isset($_SESSION['usuario_conectado'])) { header("Location: login.php"); exit(); }
require 'conexion.php';

$id_padre = $_SESSION['id_usuario'];
$familiares = [];

try {
    // Consulta real: Buscamos los menores asociados a este usuario
    $sql = "SELECT * FROM familiares WHERE id_usuario_padre = :padre";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':padre', $id_padre);
    $stmt->execute();
    $familiares = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Si la tabla aún no existe, mostramos un mensaje amigable
    $error_msg = "El módulo familiar se activará cuando tus compañeras creen la tabla correspondiente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupo Familiar - SaludMza</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="bg-blue-50 text-slate-800 font-sans min-h-screen pb-20">

    <header class="w-full sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm flex justify-between items-center px-4 py-3">
        <h1 class="text-xl font-bold text-blue-700">Grupo Familiar</h1>
        <a href="index.php" class="material-symbols-outlined text-gray-500">arrow_back</a>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 pt-6 flex flex-col gap-8">
        
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-blue-700 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">person_add</span> Agregar Menor a Cargo
            </h2>

            [cite_start]<form action="procesar_familiar.php" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Nombre Completo del Menor</label>
                    <input type="text" name="nombre_hijo" required class="block w-full mt-1 px-3 py-2 bg-gray-50 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-0">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">DNI</label>
                    <input type="number" name="dni_hijo" required class="block w-full mt-1 px-3 py-2 bg-gray-50 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-0">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nac" required class="block w-full mt-1 px-3 py-2 bg-gray-50 rounded-lg border border-gray-200 focus:border-blue-500 focus:ring-0">
                </div>

                <div class="md:col-span-2 border-t pt-4 mt-2">
                    <p class="text-sm font-bold text-gray-700 mb-3">Documentación Obligatoria (PDF o Imagen)</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="text-[10px] text-gray-500 font-bold">FOTO DNI (Frente)</label>
                            <input type="file" name="doc_dni" required class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[10px] text-gray-500 font-bold">PARTIDA NACIMIENTO</label>
                            <input type="file" name="doc_partida" required class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[10px] text-gray-500 font-bold">LIBRETA VACUNAS</label>
                            <input type="file" name="doc_vacunas" required class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 mt-4">
                    <button type="submit" class="w-full bg-blue-600 text-white font-medium py-3 rounded-full hover:bg-blue-700 shadow-sm transition-colors">
                        Vincular y Cargar Documentos
                    </button>
                </div>
            </form>
        </section>

        <section>
            <h3 class="font-semibold text-gray-700 mb-4 uppercase text-xs tracking-wider">Menores vinculados</h3>
            
            <?php if(empty($familiares)): ?>
                <div class="bg-white p-10 rounded-xl border border-dashed border-gray-300 text-center">
                    <span class="material-symbols-outlined text-gray-300 text-5xl mb-2">family_restroom</span>
                    <p class="text-gray-500 text-sm">No has vinculado menores a tu cuenta todavía.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($familiares as $f): ?>
                        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-gray-800"><?php echo htmlspecialchars($f['nombre_completo']); ?></p>
                                <p class="text-xs text-gray-500">DNI: <?php echo $f['dni']; ?></p>
                            </div>
                            <span class="material-symbols-outlined text-green-500">verified</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>