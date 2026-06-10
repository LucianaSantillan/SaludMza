<?php
// ==========================================
// 1. LÓGICA DE PHP (Procesamiento del formulario)
// ==========================================
require 'conexion.php'; // Traemos la conexión a la base de datos

$mensaje = ""; // Variable para mostrar alertas de éxito o error

// Verificamos si el usuario presionó el botón "Crear Cuenta" (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recolectamos los datos que el usuario escribió en el formulario
    $nombre = $_POST['nombre_completo'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $afiliado = $_POST['numero_afiliado'];
    $edad = $_POST['rango_edad'];
    $password = $_POST['contrasena'];

    // ENCRIPTACIÓN: Nunca guardamos contraseñas en texto plano por seguridad
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Preparamos la orden para insertar el nuevo usuario en la base de datos
        // (Dejamos id_cobertura en NULL temporalmente, el usuario lo llenará en "Mis Datos")
        $sql = "INSERT INTO usuarios (nombre_completo, email, telefono, numero_afiliado, rango_edad, contrasena_hash) 
                VALUES (:nombre, :email, :tel, :afil, :edad, :pass)";
        
        $stmt = $conexion->prepare($sql);
        
        // Conectamos los datos reales con la orden SQL (Sentencias Preparadas para máxima seguridad)
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':tel', $telefono);
        $stmt->bindParam(':afil', $afiliado);
        $stmt->bindParam(':edad', $edad);
        $stmt->bindParam(':pass', $password_hash);

        // Ejecutamos la orden
        if($stmt->execute()) {
            $mensaje = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4'>✅ Registro exitoso. ¡Ahora puedes iniciar sesión!</div>";
        }
    } catch(PDOException $e) {
        // Código 23000 significa que el email ya existe en la base de datos (porque le pusimos UNIQUE)
        if($e->getCode() == 23000) {
            $mensaje = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4'>❌ Ese correo electrónico ya está registrado.</div>";
        } else {
            $mensaje = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4'>❌ Error al registrar: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Registro - SaludMza</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="bg-blue-50 text-slate-800 font-sans min-h-screen flex flex-col justify-center py-10 px-4">

    <main class="w-full max-w-md mx-auto bg-white rounded-xl shadow-md border border-gray-100 p-6 sm:p-8">
        
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-2">
                <span class="material-symbols-outlined text-4xl">how_to_reg</span>
            </div>
            <h1 class="text-2xl font-bold text-blue-700 text-center">Crear Cuenta</h1>
            <p class="text-sm text-gray-500 text-center mt-1">Ingresa tus datos para acceder a SaludMza</p>
        </div>

        <?php echo $mensaje; ?>

    <form action="procesar_registro.php" method="POST" class="tab-content flex flex-col gap-md" id="form-register">
        <div class="grid grid-cols-2 gap-md">
            <div class="relative w-full">
                <input name="nombre" class="floating-input peer w-full h-14 bg-surface-container-lowest border border-outline rounded-lg px-4 pt-2 pb-2 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder-transparent" id="reg-nombre" placeholder="Nombre" type="text" required>
                <label class="floating-label absolute left-4 top-1/2 -translate-y-1/2 text-secondary font-body-md text-body-md transition-all pointer-events-none bg-surface-container-lowest px-1" for="reg-nombre">Nombre</label>
            </div>
        <div class="relative w-full">
            <input name="apellido" class="floating-input peer w-full h-14 bg-surface-container-lowest border border-outline rounded-lg px-4 pt-2 pb-2 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder-transparent" id="reg-apellido" placeholder="Apellido" type="text" required>
            <label class="floating-label absolute left-4 top-1/2 -translate-y-1/2 text-secondary font-body-md text-body-md transition-all pointer-events-none bg-surface-container-lowest px-1" for="reg-apellido">Apellido</label>
        </div>
        </div>
            <button type="submit" class="w-full h-12 mt-md bg-primary text-on-primary font-title-lg text-title-lg rounded-full hover:opacity-90 active:scale-[0.98] transition-all shadow-sm">
                Crear Cuenta
            </button>
        </div>
    </form>
          
    </main>

</body>
</html>