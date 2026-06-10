<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Mis Datos - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined[data-weight="fill"] {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-container-low": "#eff4ff",
                    "secondary-container": "#e0e3e5",
                    "on-secondary-fixed-variant": "#444749",
                    "background": "#f8f9ff",
                    "on-tertiary-fixed-variant": "#005236",
                    "tertiary-container": "#00855b",
                    "error": "#ba1a1a",
                    "outline": "#717881",
                    "surface-container-high": "#dce9ff",
                    "surface-dim": "#cbdbf5",
                    "on-tertiary-fixed": "#002113",
                    "primary-container": "#247ab7",
                    "inverse-surface": "#213145",
                    "secondary": "#5c5f61",
                    "on-primary": "#ffffff",
                    "primary-fixed": "#cee5ff",
                    "surface-tint": "#00639b",
                    "secondary-fixed": "#e0e3e5",
                    "on-primary-fixed": "#001d33",
                    "on-secondary-container": "#626567",
                    "surface-container-lowest": "#ffffff",
                    "inverse-on-surface": "#eaf1ff",
                    "on-secondary": "#ffffff",
                    "error-container": "#ffdad6",
                    "outline-variant": "#c0c7d1",
                    "surface-container-highest": "#d3e4fe",
                    "surface-variant": "#d3e4fe",
                    "surface-bright": "#f8f9ff",
                    "on-error": "#ffffff",
                    "on-background": "#0b1c30",
                    "on-surface-variant": "#404750",
                    "primary-fixed-dim": "#97cbff",
                    "on-primary-container": "#fdfcff",
                    "on-surface": "#0b1c30",
                    "on-tertiary": "#ffffff",
                    "on-secondary-fixed": "#191c1e",
                    "on-tertiary-container": "#f5fff6",
                    "tertiary-fixed-dim": "#4edea3",
                    "on-primary-fixed-variant": "#004a76",
                    "primary": "#006098",
                    "tertiary-fixed": "#6ffbbe",
                    "surface": "#f8f9ff",
                    "secondary-fixed-dim": "#c4c7c9",
                    "inverse-primary": "#97cbff",
                    "on-error-container": "#93000a",
                    "tertiary": "#006947",
                    "surface-container": "#e5eeff"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "fontFamily": {
                    "body-lg": ["Inter", "sans-serif"],
                    "label-md": ["Inter", "sans-serif"],
                    "headline-md": ["Inter", "sans-serif"],
                    "headline-sm": ["Inter", "sans-serif"],
                    "title-lg": ["Inter", "sans-serif"],
                    "display-lg": ["Inter", "sans-serif"],
                    "body-md": ["Inter", "sans-serif"]
            }
          }
        }
      }
    </script>
</head>
<body class="bg-background text-on-background font-body-lg min-h-screen pb-[120px]">

    <header class="w-full top-0 sticky z-40 bg-surface dark:bg-background border-b border-outline-variant dark:border-outline shadow-sm flex justify-between items-center px-4 md:px-12 py-2 transition-colors">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center overflow-hidden">
                <span class="material-symbols-outlined text-primary" data-icon="person">person</span>
            </div>
            <h1 class="text-headline-md font-headline-md text-primary dark:text-primary-fixed-dim tracking-tight">MediCare</h1>
        </div>
        <button class="w-12 h-12 flex items-center justify-center rounded-full hover:bg-surface-container-low transition-colors active:opacity-80">
            <span class="material-symbols-outlined text-primary dark:text-primary-fixed-dim" data-icon="notifications">notifications</span>
        </button>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 md:px-12 pt-6 flex flex-col gap-6">
        
        <div class="flex flex-col items-center justify-center py-4">
            <div class="relative mb-4">
                <div class="w-24 h-24 rounded-full bg-primary-container border-4 border-surface shadow-sm flex items-center justify-center overflow-hidden">
                    <span class="material-symbols-outlined text-on-primary-container text-[48px]">account_circle</span>
                </div>
                <button class="absolute bottom-0 right-0 w-8 h-8 bg-surface-container-highest rounded-full flex items-center justify-center border-2 border-surface shadow-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-primary text-[16px]">edit</span>
                </button>
            </div>
            <h2 class="font-headline-sm text-headline-sm text-on-surface">Nombre del Paciente</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Afiliado N° 0000-000</p>
        </div>

        <form action="actualizar_perfil.php" method="POST" class="bg-surface rounded-xl shadow-[0px_2px_8px_rgba(0,0,0,0.05)] border border-outline-variant p-6 flex flex-col gap-4">
            <h3 class="font-title-lg text-title-lg text-primary mb-2">Perfil Personal</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="relative">
                    <input name="email" class="block px-4 pb-2 pt-6 w-full font-body-lg text-on-surface bg-transparent rounded-lg border border-outline appearance-none focus:outline-none focus:ring-0 focus:border-primary peer" id="email" type="email" placeholder=" " value="usuario@ejemplo.com">
                    <label class="absolute font-body-md text-on-surface-variant duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4" for="email">Correo Electrónico</label>
                </div>
                <div class="relative">
                    <input name="telefono" class="block px-4 pb-2 pt-6 w-full font-body-lg text-on-surface bg-transparent rounded-lg border border-outline appearance-none focus:outline-none focus:ring-0 focus:border-primary peer" id="phone" type="tel" placeholder=" " value="+54 0000 0000">
                    <label class="absolute font-body-md text-on-surface-variant duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-4" for="phone">Teléfono Móvil</label>
                </div>
                <div class="relative md:col-span-2">
                    <select name="id_cobertura" class="block px-4 pb-2 pt-6 w-full font-body-lg text-on-surface bg-transparent rounded-lg border border-outline appearance-none focus:outline-none focus:ring-0 focus:border-primary peer" id="obrasocial">
                        <option value="1" selected>OSDE 310</option>
                        <option value="2">Swiss Medical</option>
                        <option value="3">Particular</option>
                    </select>
                    <label class="absolute font-body-md text-on-surface-variant duration-300 transform -translate-y-4 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-primary" for="obrasocial">Obra Social / Prepaga</label>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                        <span class="material-symbols-outlined text-outline">expand_more</span>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end mt-2">
                <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-2 rounded-full hover:bg-surface-tint transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Guardar Cambios
                </button>
            </div>
        </form>

        <section class="bg-surface rounded-xl shadow-[0px_2px_8px_rgba(0,0,0,0.05)] border border-outline-variant p-6 flex flex-col gap-4">
            <h3 class="font-title-lg text-title-lg text-primary mb-2">Notificaciones</h3>
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container-lowest transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-surface-variant">chat</span>
                        </div>
                        <div>
                            <p class="font-body-lg text-on-surface">WhatsApp</p>
                            <p class="font-body-md text-on-surface-variant">Recordatorios de turnos</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-fixed-dim rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-outline-variant after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container-lowest transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-surface-variant">mail</span>
                        </div>
                        <div>
                            <p class="font-body-lg text-on-surface">Correo Electrónico</p>
                            <p class="font-body-md text-on-surface-variant">Resultados y facturación</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-fixed-dim rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-outline-variant after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-outline-variant">
                <h4 class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-2">Otros Tutores (Solo Lectura)</h4>
                <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg opacity-80">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-surface-variant">person</span>
                        </div>
                        <div>
                            <p class="font-body-md font-medium text-on-surface">Elena Rodríguez</p>
                            <p class="font-body-md text-on-surface-variant">Permiso: Visualización de turnos</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-outline">info</span>
                </div>
            </div>
        </section>

        <section class="bg-surface rounded-xl shadow-[0px_2px_8px_rgba(0,0,0,0.05)] border border-outline-variant p-6 flex flex-col gap-4 relative">
            <h3 class="font-title-lg text-title-lg text-primary mb-2">Grupo Familiar</h3>
            <div class="flex flex-col gap-4">
                
                <div class="flex items-center justify-between p-4 bg-surface-container-lowest border border-outline-variant rounded-lg hover:border-primary hover:shadow-sm transition-all cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-secondary-container">child_care</span>
                        </div>
                        <div>
                            <p class="font-body-lg font-medium text-on-surface">Nombre del Menor</p>
                            <p class="font-body-md text-on-surface-variant">Hijo/a • 0 años</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-outline">chevron_right</span>
                </div>
                </div>
        </section>
    </main>

    <a href="grupo_familiar.php" class="fixed bottom-[90px] right-4 md:right-12 w-14 h-14 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center hover:bg-surface-tint active:scale-95 transition-all z-40 focus:outline-none focus:ring-4 focus:ring-primary-fixed-dim" title="Agregar menor">
        <span class="material-symbols-outlined text-[28px]">add</span>
    </a>

    <nav class="fixed bottom-0 w-full z-50 rounded-t-full bg-surface-container-lowest dark:bg-surface-dim shadow-[0px_-2px_8px_rgba(0,0,0,0.05)] md:hidden">
        <ul class="flex justify-around items-center px-4 pb-4 pt-2">
            <li class="flex-1 flex justify-center">
                <a href="inicio.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all rounded-lg p-2 w-full active:scale-95 duration-200">
                    <span class="material-symbols-outlined mb-1">home</span>
                    <span class="font-label-md text-label-md">Inicio</span>
                </a>
            </li>
            <li class="flex-1 flex justify-center">
                <a href="turnos.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all rounded-lg p-2 w-full active:scale-95 duration-200">
                    <span class="material-symbols-outlined mb-1">calendar_month</span>
                    <span class="font-label-md text-label-md">Turnos</span>
                </a>
            </li>
            <li class="flex-1 flex justify-center">
                <a href="resultados.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all rounded-lg p-2 w-full active:scale-95 duration-200">
                    <span class="material-symbols-outlined mb-1">biotech</span>
                    <span class="font-label-md text-label-md">Resultados</span>
                </a>
            </li>
            <li class="flex-1 flex justify-center">
                <a href="index.php" class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-4 py-1 hover:bg-surface-container-high transition-all active:scale-95 duration-200">
                    <span class="material-symbols-outlined mb-1" data-weight="fill">person</span>
                    <span class="font-label-md text-label-md">Mis Datos</span>
                </a>
            </li>
        </ul>
    </nav>

    <nav class="hidden md:flex fixed top-0 left-1/2 transform -translate-x-1/2 mt-2 z-50 bg-surface rounded-full shadow-sm border border-outline-variant px-2 py-1">
        <ul class="flex items-center gap-2">
            <li>
                <a href="inicio.php" class="flex items-center gap-1 px-4 py-2 text-secondary hover:bg-surface-container-low rounded-full transition-colors">
                    <span class="material-symbols-outlined">home</span>
                    <span class="font-label-md text-label-md">Inicio</span>
                </a>
            </li>
            <li>
                <a href="turnos.php" class="flex items-center gap-1 px-4 py-2 text-secondary hover:bg-surface-container-low rounded-full transition-colors">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <span class="font-label-md text-label-md">Turnos</span>
                </a>
            </li>
            <li>
                <a href="resultados.php" class="flex items-center gap-1 px-4 py-2 text-secondary hover:bg-surface-container-low rounded-full transition-colors">
                    <span class="material-symbols-outlined">biotech</span>
                    <span class="font-label-md text-label-md">Resultados</span>
                </a>
            </li>
            <li>
                <a href="index.php" class="flex items-center gap-1 px-4 py-2 bg-primary-container text-on-primary-container rounded-full transition-colors font-bold">
                    <span class="material-symbols-outlined" data-weight="fill">person</span>
                    <span class="font-label-md text-label-md">Mis Datos</span>
                </a>
            </li>
        </ul>
    </nav>

</body>
</html>