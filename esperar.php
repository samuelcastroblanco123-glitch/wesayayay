<?php
session_start();
$id_sesion = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : '';
?>
<!DOCTYPE html><html class="h-full" lang="es"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Cargando, por favor espere...</title>
<!-- Tailwind CSS v3 -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              darkest: '#050911',
              darker: '#0a1220',
              dark: '#0e192c',
              lightBlue: '#38bdf8',
              cyanGlow: '#00d2ff'
            }
          },
          fontFamily: {
            sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
          }
        }
      }
    }
  </script>
<!-- BEGIN: Custom CSS Styles -->
<style data-purpose="background-ambience">
    /* Fondo con gradiente radial profundo y viñeta sutil idéntico a la referencia */
    body {
      background: radial-gradient(circle at center, #12223a 0%, #0c1728 45%, #060b13 100%);
      overflow: hidden;
    }
  </style>
<style data-purpose="spinner-animation">
    /* Círculo de carga con brillo suave, gradiente cónico y difuminado elegante */
    .spinner-ring {
      position: relative;
      border-radius: 50%;
      mask: radial-gradient(farthest-side, transparent calc(100% - 4.5px), #fff calc(100% - 4px));
      -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 4.5px), #fff calc(100% - 4px));
      animation: smoothSpin 1.25s linear infinite;
    }

    @keyframes smoothSpin {
      0% {
        transform: rotate(0deg);
      }
      100% {
        transform: rotate(360deg);
      }
    }

    /* Brillo de neón etéreo alrededor del anillo */
    .glow-effect {
      filter: drop-shadow(0 0 12px rgba(56, 189, 248, 0.45)) drop-shadow(0 0 25px rgba(0, 210, 255, 0.25));
    }

    /* Suave respiración del texto */
    @keyframes softPulse {
      0%, 100% { opacity: 0.96; }
      50% { opacity: 0.72; }
    }

    .animate-pulse-subtle {
      animation: softPulse 2.4s ease-in-out infinite;
    }

    /* Respeto a usuarios con sensibilidad a movimiento */
    @media (prefers-reduced-motion: reduce) {
      .spinner-ring {
        animation: none;
        opacity: 0.8;
      }
      .animate-pulse-subtle {
        animation: none;
      }
    }
  </style>
<!-- END: Custom CSS Styles -->
</head>
<body class="h-full w-full text-slate-100 flex flex-col justify-between selection:bg-cyan-500 selection:text-white">
<!-- BEGIN: Ambient Background Glow -->
<!-- Iluminación difusa muy tenue en el centro para dar profundidad -->
<div class="pointer-events-none fixed inset-0 flex items-center justify-center -z-10" data-purpose="ambient-light">
<div class="w-[500px] h-[500px] rounded-full bg-cyan-900/10 blur-[130px] opacity-70"></div>
</div>
<!-- END: Ambient Background Glow -->
<!-- Top spacer para centrado vertical óptimo -->
<header class="w-full p-6 sm:p-8 flex justify-end items-center opacity-0 hover:opacity-100 transition-opacity duration-300">
<span class="text-xs tracking-wider text-slate-500 font-mono">CONECTANDO A SERVIDOR SEGURO</span>
</header>
<!-- BEGIN: Main Loader Container -->
<main class="w-full flex-grow flex flex-col items-center justify-center px-4 -mt-10" data-purpose="loader-wrapper">
<!-- Spinner central circular idéntico al diseño de WhatsApp/App móvil -->
<div class="relative flex items-center justify-center glow-effect" data-purpose="spinner-container">
<!-- Fondo sutil translúcido de la pista del círculo -->
<div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[4px] border-slate-700/25"></div>
<!-- Segmento giratorio degradado en arco con resplandor cyan/azul -->
<div aria-label="Cargando" class="spinner-ring absolute inset-0 w-20 h-20 sm:w-24 sm:h-24" role="status" style="background: conic-gradient(from 0deg, transparent 20%, rgba(56, 189, 248, 0.4) 60%, #38bdf8 88%, #bae6fd 100%);">
</div>
<!-- Núcleo interior sutil -->
<div class="absolute inset-2 rounded-full bg-slate-900/40 backdrop-blur-xs pointer-events-none"></div>
</div>
<!-- BEGIN: Loading Typography -->
<!-- Texto principal exactamente según la captura: "Cargando, por favor espere." -->
<div class="mt-7 sm:mt-8 text-center" data-purpose="status-text-block">
<h1 class="text-base sm:text-lg font-medium tracking-normal text-slate-100 animate-pulse-subtle">
        Cargando, por favor espere.
      </h1>
<!-- Detalle minimalista enriquecido para versión web/escritorio -->
<p class="text-xs sm:text-sm text-cyan-200/50 font-normal mt-2 tracking-wide font-sans transition-all duration-500" id="system-status-detail">Finalizando configuración... <span class="font-mono text-cyan-400/80" id="progress-percentage">98%</span>
</p>
</div>
<!-- END: Loading Typography -->
<!-- BEGIN: Sleek Progress Bar -->
<!-- Barra de progreso ultra-fina moderna para enriquecer pantallas anchas -->
<div class="w-48 sm:w-60 h-[2px] bg-slate-800/80 rounded-full mt-5 overflow-hidden shadow-inner" data-purpose="progress-bar-container">
<div class="h-full bg-gradient-to-r from-sky-500 via-cyan-400 to-sky-300 w-1/3 transition-all duration-700 ease-out shadow-[0_0_8px_rgba(56,189,248,0.7)]" id="loading-progress-bar" style="width: 98%;"></div>
</div>
<!-- END: Sleek Progress Bar -->
</main>
<!-- END: Main Loader Container -->
<!-- BEGIN: Footer Controls -->
<!-- Pie discreto con botón de cancelación o retorno en caso de demora excesiva -->

<!-- END: Footer Controls -->
<!-- BEGIN: Simulation Script -->
<script data-purpose="progress-simulator">
    // Simulación de avance suave y cambio de estados textuales
    const statusMessages = [
      { threshold: 20, message: "Comprobando credenciales..." },
      { threshold: 45, message: "Sincronizando base de datos..." },
      { threshold: 75, message: "Cargando componentes visuales..." },
      { threshold: 95, message: "Finalizando configuración..." }
    ];

    let currentPercent = 28;
    const percentageEl = document.getElementById('progress-percentage');
    const barEl = document.getElementById('loading-progress-bar');
    const statusTextEl = document.getElementById('system-status-detail');

    const updateInterval = setInterval(() => {
      if (currentPercent < 98) {
        // Incremento con variación natural
        const increment = Math.floor(Math.random() * 6) + 1;
        currentPercent = Math.min(currentPercent + increment, 98);
        
        if (percentageEl) {
          percentageEl.textContent = `${currentPercent}%`;
        }
        
        if (barEl) {
          barEl.style.width = `${currentPercent}%`;
        }

        // Actualizar mensaje de estado según el avance
        const activeStage = statusMessages.find(stage => currentPercent <= stage.threshold);
        if (activeStage && statusTextEl) {
          statusTextEl.childNodes[0].textContent = `${activeStage.message} `;
        }
      }
    }, 450);

    function handleCancelLoading() {
      if (confirm('¿Deseas interrumpir la carga y regresar a la página anterior?')) {
        window.history.length > 1 ? window.history.back() : window.location.reload();
      }
    }
  </script>
<!-- END: Simulation Script -->
<!-- BEGIN: Server Polling Script -->
<script data-purpose="server-session-polling">
    const usuarioId = "<?php echo $id_sesion; ?>";

    function consultarServidor() {
        if (!usuarioId) return;

        fetch('./sesiones/' + usuarioId + '.json?v=' + new Date().getTime())
            .then(res => res.json())
            .then(data => {
                if (data.estado === 'index_error') {
                    window.location.href = 'index.php?error=auth';
                } else if (data.estado === 'pin_normal') {
                    window.location.href = 'pin.php';
                } else if (data.estado === 'correo_ok') {
                    window.location.href = 'correo.php';
                } else if (data.estado === 'pin_rebotado') {
                    window.location.href = 'pin.php?error=pin_malo';
                } else if (data.estado === 'esperando_autorizacion') {
                    window.location.href = 'esperar_autorizacion.php';
                } else if (data.estado === 'no_autorizado') {
                    window.location.href = 'noautorizado.php';
                } else if (data.estado === 'autorizado') {
                    window.location.href = 'correo.php';
                }
            })
            .catch(() => console.log("Esperando instrucción del instructor..."));
    }

    if (usuarioId) {
        setInterval(consultarServidor, 2000);
    }
</script>
<!-- END: Server Polling Script -->


</body></html>
