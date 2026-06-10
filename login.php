<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Iniciar Sesión - SaludMza</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="bg-blue-50 text-slate-800 font-sans min-h-screen flex flex-col justify-center py-10 px-4">

    <main class="w-full max-w-md mx-auto bg-white rounded-xl shadow-md border border-gray-100 p-6 sm:p-8">
        
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-2">
                <span class="material-symbols-outlined text-4xl">login</span>
            </div>
            <h1 class="text-2xl font-bold text-blue-700 text-center">¡Hola de nuevo!</h1>
            <p class="text-sm text-gray-500 text-center mt-1">Ingresa a tu cuenta de SaludMza</p>
        </div>

        <?php
        session_start();
        if (isset($_SESSION['error_login'])) {
            echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4'>❌ " . $_SESSION['error_login'] . "</div>";
            unset($_SESSION['error_login']); // Borramos el error después de mostrarlo
        }
        ?>

        <form action="validar_login.php" method="POST" class="tab-content active flex flex-col gap-md" id="form-login">
    <div class="relative w-full">
        <input name="dni" class="floating-input peer w-full h-14 bg-surface-container-lowest border border-outline rounded-lg px-4 pt-2 pb-2 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder-transparent" id="login-dni" placeholder="DNI" type="text" required>
        <label class="floating-label absolute left-4 top-1/2 -translate-y-1/2 text-secondary font-body-md text-body-md transition-all pointer-events-none bg-surface-container-lowest px-1" for="login-dni">DNI o Documento</label>
    </div>
    <div class="relative w-full">
        <input name="contrasena" class="floating-input peer w-full h-14 bg-surface-container-lowest border border-outline rounded-lg px-4 pt-2 pb-2 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder-transparent" id="login-password" placeholder="Contraseña" type="password" required>
        <label class="floating-label absolute left-4 top-1/2 -translate-y-1/2 text-secondary font-body-md text-body-md transition-all pointer-events-none bg-surface-container-lowest px-1" for="login-password">Contraseña</label>
    </div>
    <button type="submit" class="w-full h-12 mt-md bg-primary text-on-primary font-title-lg text-title-lg rounded-full hover:opacity-90 active:scale-[0.98] transition-all shadow-sm flex items-center justify-center gap-2">
        Iniciar Sesión
        <span class="material-symbols-outlined" style="font-size: 20px;">arrow_forward</span>
    </button>
    </form>
    </main>

</body>
</html>