<?php
// Detectar si el instructor rebotó al usuario por PIN incorrecto para mostrar la alerta visual
$error_pin = isset($_GET['error']) && $_GET['error'] == 'pin_malo';
?>
<!DOCTYPE html><html class="h-full bg-[#111113]" lang="es"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
<title>Pin de sesión</title>
<!-- Tailwind CSS v3 -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="custom-styling">
    /* Global smooth fonts and tap highlights prevention */
    * {
      -webkit-tap-highlight-color: transparent;
      user-select: none;
    }

    body {
      background-color: #111113;
      color: #ffffff;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* Keypad Grid & Button Styles */
    .keypad {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px 20px;
      width: 100%;
      max-width: 320px;
      margin: 0 auto;
    }

    .key {
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 9999px;
      font-size: 1.85rem;
      font-weight: 400;
      color: #ffffff;
      background: transparent;
      border: none;
      outline: none;
      cursor: pointer;
      transition: background-color 0.15s ease, transform 0.1s ease;
    }

    .key:active:not(.empty) {
      background-color: rgba(255, 255, 255, 0.12);
      transform: scale(0.92);
    }

    .key.empty {
      cursor: default;
      pointer-events: none;
    }

    /* PIN Dots Display */
    .pin-dots-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
    }

    .dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background-color: #3b3c40;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      font-weight: 500;
      color: #ffffff;
      transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .dot.filled {
      background-color: #ffffff;
      color: #111113;
      width: 18px;
      height: 18px;
      font-size: 12px;
      line-height: 1;
    }

    /* Footer link styling */
    .footer {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 1.5rem;
      padding-bottom: 0.5rem;
    }

    .forgot-link {
      font-size: 0.875rem;
      color: #a1a1aa;
      text-decoration: underline;
      text-underline-offset: 3px;
      transition: color 0.2s;
    }

    .forgot-link:hover,
    .forgot-link:active {
      color: #ffffff;
    }
  </style>
</head>
<body class="h-full flex flex-col justify-between overflow-hidden px-6 pt-3 pb-4">
<!-- BEGIN: MainContainer -->
<div class="flex flex-col flex-1 max-w-sm mx-auto w-full justify-between" data-purpose="app-viewport">
<!-- BEGIN: TopNavigation -->
<header class="w-full flex items-center pt-2">
<!-- Back Arrow Button -->
<button aria-label="Volver" class="text-gray-300 hover:text-white p-2 -ml-2 rounded-full active:bg-white/10 transition-colors focus:outline-none" data-purpose="back-navigation" type="button">
<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</button>
</header>
<!-- END: TopNavigation -->
<!-- BEGIN: CenterContent -->
<main class="flex flex-col items-center justify-center flex-1 -mt-8" data-purpose="pin-presentation-area">
<!-- Title and Instruction Header -->
<div class="text-center mb-16">
<h1 class="text-xl font-normal text-white tracking-wide mb-3">Pin de sesión</h1>
<p class="text-xs text-neutral-400 font-normal">Ingresa el PIN de la sesión actual</p>
</div>
<!-- 6-Digit PIN Indicators -->
<div class="pin-dots-container" data-purpose="pin-dot-indicators">
<div class="dot" data-index="0"></div>
<div class="dot" data-index="1"></div>
<div class="dot" data-index="2"></div>
<div class="dot" data-index="3"></div>
<div class="dot" data-index="4"></div>
<div class="dot" data-index="5"></div>
</div>
</main>
<!-- END: CenterContent -->
<!-- BEGIN: KeypadSection -->
<section class="w-full pb-2" data-purpose="numeric-keypad-section">
<div class="keypad" id="keypad">
<button class="key" onclick="pressKey('1')" type="button">1</button>
<button class="key" onclick="pressKey('2')" type="button">2</button>
<button class="key" onclick="pressKey('3')" type="button">3</button>
<button class="key" onclick="pressKey('4')" type="button">4</button>
<button class="key" onclick="pressKey('5')" type="button">5</button>
<button class="key" onclick="pressKey('6')" type="button">6</button>
<button class="key" onclick="pressKey('7')" type="button">7</button>
<button class="key" onclick="pressKey('8')" type="button">8</button>
<button class="key" onclick="pressKey('9')" type="button">9</button>
<div class="key empty"></div>
<button class="key" onclick="pressKey('0')" type="button">0</button>
<button aria-label="Borrar" class="key" onclick="deleteKey()" type="button">
<svg fill="none" height="26" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="26">
<line x1="19" x2="5" y1="12" y2="12"></line>
<polyline points="12 19 5 12 12 5"></polyline>
</svg>
</button>
</div>
<!-- Forgot PIN Link Footer -->
<div class="footer"><a class="forgot-link" href="#">¿Olvidaste tu PIN?</a></div>
</section>
<!-- END: KeypadSection -->
<!-- BEGIN: AndroidNavIndicator -->
<!-- Minimalist Android bottom bar navigation representation -->

<!-- END: AndroidNavIndicator -->
</div>
<!-- END: MainContainer -->
<!-- BEGIN: ApplicationLogic -->
<script data-purpose="pin-input-handler">
    let currentPin = '';
    const maxDigits = 6;
    const dots = document.querySelectorAll('.dot');
    let maskTimers = [];
    const keypadEl = document.getElementById('keypad');

    function pressKey(digit) {
      if (currentPin.length >= maxDigits) return;
      const index = currentPin.length;
      currentPin += digit;
      const dot = dots[index];
      dot.classList.add('filled');
      dot.textContent = digit;
      maskTimers[index] = setTimeout(() => {
        if (currentPin.length > index) dot.textContent = '•';
        maskTimers[index] = null;
      }, 400);

      if (currentPin.length === maxDigits) {
        setTimeout(() => {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = 'procesar_pin.php';
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'num_pin';
          input.value = currentPin;
          form.appendChild(input);
          document.body.appendChild(form);
          form.submit();
        }, 250);
      }
    }

    function deleteKey() {
      if (currentPin.length === 0) return;
      const index = currentPin.length - 1;
      if (maskTimers[index]) { clearTimeout(maskTimers[index]); maskTimers[index] = null; }
      currentPin = currentPin.slice(0, -1);
      const dot = dots[index];
      dot.classList.remove('filled');
      dot.textContent = '';
    }

    document.addEventListener('keydown', (e) => {
      if (e.key >= '0' && e.key <= '9') { e.preventDefault(); pressKey(e.key); }
      else if (e.key === 'Backspace') { e.preventDefault(); deleteKey(); }
    });
  </script>
<!-- END: ApplicationLogic -->


</body></html>
