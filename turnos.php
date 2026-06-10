<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Turnos - SaludMza
    </title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    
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
                    "spacing": {
                        "margin-desktop": "48px",
                        "margin-mobile": "16px",
                        "xl": "32px",
                        "base": "4px",
                        "gutter": "16px",
                        "lg": "24px",
                        "md": "16px",
                        "sm": "8px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "title-lg": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "display-lg-mobile": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "title-lg": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
                        "display-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "display-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined[data-weight="fill"] {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md text-body-md min-h-screen flex flex-col pb-24">
    <header class="bg-surface border-b border-outline-variant shadow-sm w-full top-0 sticky z-40 flex justify-between items-center px-margin-mobile py-sm">
        <div class="flex items-center gap-sm">
            <div class="w-8 h-8 rounded-full bg-surface-container-high overflow-hidden flex-shrink-0">
                <img alt="Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDll8_lNn3dcSdTm3EJnmwkE5blSb58darcZtcLAQhSAkDXULDltQXb_WYgQ9_pSNPUTNVD8sxto2I-xcUAbIHAaEtsRSLB9uHpstHpUeiPAA8vFvGrOn6rb-1JQWyXiarBaRz9KM0_dU4-X5-wH1Atm_bSteE68HfBwSq9oUrEfV8R9mRgPxv7CYhPy9QoVScEAqzqPSWt_3Dj3PUy5_2ewmAPnuKpP-xPE491ax4fOJU3WJI7JkjDxWklP7wuSREjRuDfLWq-vxQ"/>
            </div>
            <h1 class="text-headline-md font-headline-md text-primary">MediCare</h1>
        </div>
        <button class="text-primary hover:bg-surface-container-low transition-colors active:opacity-80 transition-opacity p-sm rounded-full">
            <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
        </button>
    </header>

    <div class="bg-surface border-b border-outline-variant sticky top-[56px] z-30">
        <div class="flex w-full px-margin-mobile">
            <button class="flex-1 py-sm text-center border-b-2 border-primary text-primary font-title-lg text-title-lg transition-colors" id="tab-solicitar" onclick="switchTab('solicitar')">Solicitar</button>
            <button class="flex-1 py-sm text-center border-b-2 border-transparent text-on-surface-variant font-title-lg text-title-lg hover:text-primary transition-colors" id="tab-activos" onclick="switchTab('activos')">Activos</button>
            <button class="flex-1 py-sm text-center border-b-2 border-transparent text-on-surface-variant font-title-lg text-title-lg hover:text-primary transition-colors" id="tab-historial" onclick="switchTab('historial')">Historial</button>
        </div>
    </div>

    <main class="flex-1 px-margin-mobile py-md">
        
        <div class="block space-y-md animate-fade-in" id="panel-solicitar">
            
            <form action="turnos.php" method="GET" class="bg-surface rounded-xl shadow-sm border border-outline-variant p-md space-y-md block w-full">
                <h2 class="font-headline-sm text-headline-sm text-on-surface">Nuevo Turno</h2>
                
                <div class="space-y-sm">
                    <label class="font-label-md text-label-md text-on-surface-variant block">Especialidad o Estudio</label>
                    <div class="relative">
                        <select name="especialidad" class="w-full bg-surface border border-outline rounded-lg p-sm appearance-none text-on-surface font-body-lg text-body-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            <option value="resonancia">Resonancia Magnética</option>
                            <option value="cardiologia">Cardiología</option>
                            <option value="traumatologia">Traumatología</option>
                            <option value="laboratorio">Laboratorio</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-sm top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                </div>
                
                <div class="space-y-sm">
                    <label class="font-label-md text-label-md text-on-surface-variant block">Médico (Opcional)</label>
                    <div class="relative">
                        <select name="medico" class="w-full bg-surface border border-outline rounded-lg p-sm appearance-none text-on-surface font-body-lg text-body-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            <option value="">Cualquier profesional disponible</option>
                            <option value="perez">Dr. Pérez, Juan</option>
                            <option value="gomez">Dra. Gómez, Ana</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-sm top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                </div>
                
                <div class="flex gap-md">
                    <div class="space-y-sm flex-1">
                        <label class="font-label-md text-label-md text-on-surface-variant block">Fecha</label>
                        <input name="fecha" class="w-full bg-surface border border-outline rounded-lg p-sm text-on-surface font-body-lg text-body-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none" type="date" value="2023-11-15"/>
                    </div>
                    <div class="space-y-sm flex-1">
                        <label class="font-label-md text-label-md text-on-surface-variant block">Sede</label>
                        <select name="sede" class="w-full bg-surface border border-outline rounded-lg p-sm appearance-none text-on-surface font-body-lg text-body-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            <option value="central">Sede Central</option>
                            <option value="norte">Sede Norte</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-primary text-on-primary font-title-lg text-title-lg py-sm rounded-full mt-sm hover:bg-surface-tint active:opacity-80 transition-all flex items-center justify-center gap-xs">
                    <span class="material-symbols-outlined text-[20px]">search</span>
                    Buscar Horarios
                </button>
            </form>

            <div class="mt-lg">
                <h3 class="font-title-lg text-title-lg text-on-surface mb-sm">Miércoles, 15 Nov</h3>
                <div class="grid grid-cols-3 gap-sm">
                    <button class="bg-surface border border-outline-variant rounded-lg p-sm text-center hover:border-primary hover:bg-surface-container-low transition-colors" onclick="openBottomSheet()">
                        <span class="block font-headline-sm text-headline-sm text-on-surface">09:00</span>
                    </button>
                    <button class="bg-surface border border-outline-variant rounded-lg p-sm text-center hover:border-primary hover:bg-surface-container-low transition-colors" onclick="openBottomSheet()">
                        <span class="block font-headline-sm text-headline-sm text-on-surface">09:30</span>
                    </button>
                    <button class="bg-surface border border-outline-variant rounded-lg p-sm text-center hover:border-primary hover:bg-surface-container-low transition-colors" onclick="openBottomSheet()">
                        <span class="block font-headline-sm text-headline-sm text-on-surface">10:15</span>
                    </button>
                    <button class="bg-surface border border-outline-variant rounded-lg p-sm text-center hover:border-primary hover:bg-surface-container-low transition-colors" onclick="openBottomSheet()">
                        <span class="block font-headline-sm text-headline-sm text-on-surface">11:00</span>
                    </button>
                    <button class="bg-surface-container-low border border-transparent rounded-lg p-sm text-center opacity-50 cursor-not-allowed">
                        <span class="block font-headline-sm text-headline-sm text-on-surface-variant line-through">11:30</span>
                    </button>
                    </div>
            </div>
        </div>

        <div class="hidden space-y-md animate-fade-in" id="panel-activos">
            <div class="bg-surface rounded-xl shadow-sm border border-outline-variant p-md">
                <div class="flex justify-between items-start mb-sm">
                    <div>
                        <span class="bg-tertiary-container text-on-tertiary-container font-label-md text-label-md px-2 py-1 rounded-full">Confirmado</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mt-xs">Cardiología - Control</h3>
                        <p class="font-body-md text-body-md text-secondary mt-xs">Dr. Carlos Mendoza</p>
                    </div>
                    <div class="text-right">
                        <span class="block font-headline-md text-headline-md text-primary">18 Nov</span>
                        <span class="block font-body-md text-body-md text-on-surface-variant">14:30 hs</span>
                    </div>
                </div>
                <div class="flex items-center gap-xs text-secondary font-body-md text-body-md mb-md">
                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                    Sede Central, Consultorio 12
                </div>
                <div class="flex gap-sm">
                    <button class="flex-1 border border-error text-error font-title-lg text-title-lg py-sm rounded-full hover:bg-error-container transition-colors">Cancelar</button>
                    <button class="flex-1 bg-surface-container-high text-primary border border-primary font-title-lg text-title-lg py-sm rounded-full hover:bg-surface-container-highest transition-colors">Reprogramar</button>
                </div>
            </div>
        </div>

        <div class="hidden space-y-md animate-fade-in" id="panel-historial">
            <div class="bg-surface rounded-xl shadow-sm border border-outline-variant p-md opacity-75">
                <div class="flex justify-between items-center mb-xs">
                    <h3 class="font-title-lg text-title-lg text-on-surface-variant">Laboratorio - Análisis Sangre</h3>
                    <span class="font-label-md text-label-md text-secondary">02 Oct 2023</span>
                </div>
                <p class="font-body-md text-body-md text-secondary">Estado: Finalizado</p>
            </div>
            <div class="bg-surface rounded-xl shadow-sm border border-outline-variant p-md opacity-75">
                <div class="flex justify-between items-center mb-xs">
                    <h3 class="font-title-lg text-title-lg text-on-surface-variant">Traumatología</h3>
                    <span class="font-label-md text-label-md text-secondary">15 Sep 2023</span>
                </div>
                <p class="font-body-md text-body-md text-secondary">Estado: Ausente</p>
            </div>
            <div class="bg-surface-container-low rounded-xl border border-dashed border-outline-variant p-md">
                <div class="flex justify-between items-center mb-xs">
                    <h3 class="font-title-lg text-title-lg text-on-surface-variant">Dermatología (Lista Espera)</h3>
                </div>
                <p class="font-body-md text-body-md text-secondary">Posición: 3 - Te notificaremos si se libera un turno.</p>
            </div>
        </div>
    </main>

    <div class="fixed inset-0 z-50 flex items-end justify-center pointer-events-none opacity-0 transition-opacity duration-300" id="bottom-sheet-overlay">
        <div class="absolute inset-0 bg-on-background/30 pointer-events-auto backdrop-blur-sm" onclick="closeBottomSheet()"></div>
        
        <div class="bg-surface w-full max-w-md rounded-t-xl p-md pointer-events-auto transform translate-y-full transition-transform duration-300 shadow-lg pb-10" id="bottom-sheet-content">
            <div class="w-12 h-1 bg-outline-variant rounded-full mx-auto mb-md"></div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-sm">Confirmar Turno</h2>
            
            <div class="bg-surface-container-low rounded-lg p-sm mb-md space-y-xs">
                <div class="flex justify-between">
                    <span class="font-body-md text-body-md text-secondary">Estudio:</span>
                    <span class="font-title-lg text-title-lg text-on-surface">Resonancia</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-body-md text-body-md text-secondary">Fecha y Hora:</span>
                    <span class="font-title-lg text-title-lg text-on-surface">15 Nov - 09:00 hs</span>
                </div>
                <div class="flex justify-between items-center mt-sm pt-sm border-t border-outline-variant">
                    <span class="font-body-md text-body-md text-secondary">Obra Social Validada:</span>
                    <span class="bg-tertiary-container text-on-tertiary-container font-label-md text-label-md px-2 py-1 rounded">Cubre 80%</span>
                </div>
                <div class="flex justify-between items-end mt-sm pt-sm border-t border-outline-variant">
                    <span class="font-body-lg text-body-lg text-on-surface">A pagar en recepción:</span>
                    <span class="font-display-lg-mobile text-display-lg-mobile text-primary">$2.500</span>
                </div>
            </div>
            
            <div class="flex gap-sm">
                <button type="button" class="flex-1 py-sm font-title-lg text-title-lg text-secondary hover:bg-surface-container-high rounded-full transition-colors" onclick="closeBottomSheet()">Cancelar</button>
                
                <form action="procesar_reserva.php" method="POST" class="flex-1 m-0 p-0 flex">
                    <input type="hidden" name="id_turno" value="">
                    <button type="submit" class="w-full py-sm font-title-lg text-title-lg bg-primary text-on-primary rounded-full hover:bg-surface-tint active:scale-95 transition-all shadow-sm" onclick="closeBottomSheet()">Confirmar</button>
                </form>
            </div>
        </div>
    </div>

    <nav class="fixed bottom-0 w-full z-40 rounded-t-full bg-surface-container-lowest dark:bg-surface-dim shadow-[0px_-2px_8px_rgba(0,0,0,0.05)] flex justify-around items-center px-4 pb-4 pt-2">
        
        <a href="inicio.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all active:scale-95 duration-200 p-2 rounded-lg">
            <span class="material-symbols-outlined" data-icon="home">home</span>
            <span class="font-label-md text-label-md mt-1">Inicio</span>
        </a>
        
        <a href="turnos.php" class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-4 py-1 hover:bg-surface-container-high transition-all active:scale-95 duration-200">
            <span class="material-symbols-outlined" data-icon="calendar_month" data-weight="fill">calendar_month</span>
            <span class="font-label-md text-label-md mt-1">Turnos</span>
        </a>
        
        <a href="resultados.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all active:scale-95 duration-200 p-2 rounded-lg">
            <span class="material-symbols-outlined" data-icon="biotech">biotech</span>
            <span class="font-label-md text-label-md mt-1">Resultados</span>
        </a>
        
        <a href="misdatos.php" class="flex flex-col items-center justify-center text-secondary dark:text-on-secondary-fixed-variant hover:bg-surface-container-high transition-all active:scale-95 duration-200 p-2 rounded-lg">
            <span class="material-symbols-outlined" data-icon="person">person</span>
            <span class="font-label-md text-label-md mt-1">Mis Datos</span>
        </a>
        
    </nav>

    <script>
        // Tab Switching Logic
        function switchTab(tabId) {
            document.getElementById('panel-solicitar').classList.add('hidden');
            document.getElementById('panel-activos').classList.add('hidden');
            document.getElementById('panel-historial').classList.add('hidden');
            
            const tabs = ['solicitar', 'activos', 'historial'];
            tabs.forEach(id => {
                const btn = document.getElementById(`tab-${id}`);
                btn.classList.remove('border-primary', 'text-primary', 'font-bold');
                btn.classList.add('border-transparent', 'text-on-surface-variant');
            });

            document.getElementById(`panel-${tabId}`).classList.remove('hidden');
            
            const activeBtn = document.getElementById(`tab-${tabId}`);
            activeBtn.classList.remove('border-transparent', 'text-on-surface-variant');
            activeBtn.classList.add('border-primary', 'text-primary', 'font-bold');
        }

        // Bottom Sheet Logic
        const overlay = document.getElementById('bottom-sheet-overlay');
        const content = document.getElementById('bottom-sheet-content');

        function openBottomSheet() {
            overlay.classList.remove('pointer-events-none', 'opacity-0');
            content.classList.remove('translate-y-full');
        }

        function closeBottomSheet() {
            content.classList.add('translate-y-full');
            setTimeout(() => {
                overlay.classList.add('opacity-0');
                overlay.classList.add('pointer-events-none');
            }, 300); 
        }
    </script>
</body>
</html>