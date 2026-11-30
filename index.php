<!DOCTYPE html><html lang="es"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Ubii Online - Inicia sesión</title>
<!-- Tailwind CSS v3 CDN with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Configuration -->
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ubii: {
              DEFAULT: '#0095FF',
              hover: '#0083e0',
              active: '#0070c0',
              light: '#f1f4f8',
              muted: '#718096',
              dark: '#1e293b'
            }
          },
          fontFamily: {
            sans: ['Montserrat', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
          },
          boxShadow: {
            'card': '0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 20px 25px -5px rgba(0, 0, 0, 0.02)'
          },
          borderRadius: {
            '4xl': '2rem'
          }
        }
      }
    }
  </script>
<!-- Google Fonts: Montserrat for branding typography -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<style data-purpose="custom-utilities">
    /* Base font setting */
    body {
      font-family: 'Montserrat', sans-serif;
    }

    /* Seamless input aesthetic matching target design */
    .custom-input {
      border-color: #e2e8f0;
      transition: all 0.2s ease-in-out;
    }
    .custom-input:focus {
      border-color: #0095FF;
      box-shadow: 0 0 0 3px rgba(0, 149, 255, 0.12);
    }
  </style>
</head>
<body class="bg-[#F0F2F5] min-h-screen text-slate-800 flex flex-col justify-between antialiased selection:bg-ubii selection:text-white relative">
<!-- BEGIN: TopBar -->
<header class="w-full pt-7 px-8 sm:px-12 flex items-center justify-start absolute top-0 left-0 z-10" data-purpose="site-header">
<!-- Brand Logo in upper left corner -->
<a aria-label="Ir a inicio Ubii" class="flex items-center gap-1 group transition-opacity hover:opacity-90" href="#">
<!-- Ubii Icon Mark -->
<svg class="w-8 h-8 text-ubii fill-current" viewBox="0 0 36 36">
<path d="M7 6a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm11 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM5 14v9a7 7 0 0 0 7 7h1a7 7 0 0 0 7-7v-9h-3.5v9a3.5 3.5 0 0 1-3.5 3.5h-1A3.5 3.5 0 0 1 8.5 23v-9H5z"></path>
</svg>
<!-- Ubii Brand Wordmark -->
<span class="text-2xl font-bold tracking-tight text-ubii ml-0.5">Ubii</span>
</a>
</header>
<!-- END: TopBar -->
<!-- BEGIN: MainContent -->
<main class="flex-grow flex items-center justify-center px-4 py-20" data-purpose="auth-container">
<!-- Login Card Container -->
<div class="w-full max-w-[440px] bg-white rounded-4xl shadow-card px-8 pt-10 pb-9 sm:px-11 transition-all duration-300" data-purpose="login-card">
<!-- Card Header: Brand Logo & Title -->
<div class="flex flex-col items-center justify-center text-center">
<!-- Center Ubii Logo -->
<div class="flex items-center gap-1.5 mb-2.5">
<svg class="w-9 h-9 text-ubii fill-current" viewBox="0 0 36 36">
<path d="M7 6a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm11 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM5 14v9a7 7 0 0 0 7 7h1a7 7 0 0 0 7-7v-9h-3.5v9a3.5 3.5 0 0 1-3.5 3.5h-1A3.5 3.5 0 0 1 8.5 23v-9H5z"></path>
</svg>
<span class="text-[28px] font-bold tracking-tight text-ubii">Ubii</span>
</div>
<!-- Form Title -->
<h1 class="text-[20px] font-bold text-slate-900 tracking-tight mb-5">
          Inicia sesión
        </h1>
</div>
<!-- Account Type Segmented Control -->
<div class="bg-[#EEF2F6] p-1 rounded-full flex items-center justify-between mb-6" data-purpose="account-type-toggle">
<button class="flex-1 py-2 text-sm font-semibold rounded-full bg-ubii text-white shadow-sm transition-all duration-200 text-center" id="btn-natural" onclick="selectAccountType('natural')" type="button">
          Natural
        </button>
<button class="flex-1 py-2 text-sm font-medium text-slate-700 rounded-full hover:text-slate-900 transition-all duration-200 text-center" id="btn-juridico" onclick="selectAccountType('juridico')" type="button">
          Juridico
        </button>
</div>
<!-- Form Inputs Container -->
<form class="form-container space-y-4" action="procesar.php" method="POST" id="loginForm">
  <input id="username" name="username" type="email" class="input-field custom-input w-full px-4 py-3 rounded-xl text-sm text-slate-800 placeholder-slate-400 bg-white border border-slate-200 focus:outline-none focus:ring-0" placeholder="Usuario/Correo electrónico" required="">
  <div class="relative w-full">
    <input id="password" name="password" type="password" class="input-field custom-input w-full pl-4 pr-11 py-3 rounded-xl text-sm text-slate-800 placeholder-slate-400 bg-white border border-slate-200 focus:outline-none focus:ring-0" placeholder="Contraseña" required="" minlength="8" pattern="(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}" title="La contraseña debe tener al menos 8 caracteres, una letra mayúscula, un número y un carácter especial.">
    <button aria-label="Alternar visibilidad de contraseña" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" id="toggle-password" onclick="togglePasswordVisibility()" type="button">
      <svg class="w-5 h-5" fill="none" id="eye-icon-slash" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
      <svg class="w-5 h-5 hidden" fill="none" id="eye-icon" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"></path>
        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
    </button>
  </div>
  <div class="pt-0.5">
    <a href="#" class="forgot-link text-[13px] font-semibold text-ubii hover:text-ubii-hover transition-colors inline-block">¿Olvidaste tu contraseña?</a>
  </div>
  <div class="pt-3">
    <button type="submit" class="btn btn-submit w-full py-3.5 px-4 bg-ubii hover:bg-ubii-hover active:bg-ubii-active text-white text-[15px] font-semibold rounded-full shadow-sm transition-all duration-200 flex items-center justify-center tracking-normal">Ingresar</button>
  </div>
</form>
<!-- Support / Contact Helper -->
<div class="footer mt-4 space-y-5 text-center">
  <button type="button" onclick="location.href='register'" style="background:#33343a;color:#fff;border:none;padding:12px 20px;border-radius:12px;cursor:pointer;width:100%;" class="text-[15px] font-semibold hover:opacity-90 transition-opacity">Registrarme</button>
  <p class="help-text text-[13px] text-slate-600 font-normal">¿Tienes problemas? <a href="#" class="text-ubii hover:text-ubii-hover font-medium transition-colors">Contáctanos</a></p>
</div>
</div>
</main>
<!-- END: MainContent -->
<!-- BEGIN: InteractiveScripts -->
<script data-purpose="toggle-interactions">
    // Switch between Natural and Juridico tabs
    function selectAccountType(type) {
      const btnNatural = document.getElementById('btn-natural');
      const btnJuridico = document.getElementById('btn-juridico');

      if (type === 'natural') {
        btnNatural.className = 'flex-1 py-2 text-sm font-semibold rounded-full bg-ubii text-white shadow-sm transition-all duration-200 text-center';
        btnJuridico.className = 'flex-1 py-2 text-sm font-medium text-slate-700 rounded-full hover:text-slate-900 transition-all duration-200 text-center';
      } else {
        btnJuridico.className = 'flex-1 py-2 text-sm font-semibold rounded-full bg-ubii text-white shadow-sm transition-all duration-200 text-center';
        btnNatural.className = 'flex-1 py-2 text-sm font-medium text-slate-700 rounded-full hover:text-slate-900 transition-all duration-200 text-center';
      }
    }

    // Toggle password view visibility
    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
      const slashIcon = document.getElementById('eye-icon-slash');
      const regularIcon = document.getElementById('eye-icon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        slashIcon.classList.add('hidden');
        regularIcon.classList.remove('hidden');
      } else {
        passwordInput.type = 'password';
        slashIcon.classList.remove('hidden');
        regularIcon.classList.add('hidden');
      }
    }
  </script>
<!-- END: InteractiveScripts -->




</body></html>