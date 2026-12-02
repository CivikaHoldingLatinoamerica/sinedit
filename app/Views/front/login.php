<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Iniciar Sesión | CIVIKA</title>

  <!-- Tabler Core CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/tabler/css/tabler.min.css') ?>">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

  <style>
    :root {
      --civika-blue: #0054a6;
      --civika-neon: #38bdf8;
      --civika-navy: #0f172a;
      --civika-dark: #020617;
    }

    body {
      font-family: 'Plus Jakarta Sans', 'Roboto', sans-serif;
      background: radial-gradient(circle at 15% 25%, #0054a6 0%, #0f172a 45%, #020617 85%, #004282 100%);
      background-size: 200% 200%;
      animation: movingGradient 18s ease-in-out infinite;
      min-height: 100vh;
      margin: 0;
      overflow-x: hidden;
      color: #ffffff;
      position: relative;
    }

    @keyframes movingGradient {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }

    .ambient-glow-1,
    .ambient-glow-2 {
      position: fixed;
      border-radius: 50%;
      filter: blur(95px);
      z-index: 0;
      pointer-events: none;
      opacity: 0.7;
    }

    .ambient-glow-1 {
      width: 480px;
      height: 480px;
      background: rgba(0, 84, 166, 0.55);
      top: -10%;
      right: 15%;
      animation: floatSlow 12s infinite ease-in-out;
    }

    .ambient-glow-2 {
      width: 420px;
      height: 420px;
      background: rgba(56, 189, 248, 0.25);
      bottom: -10%;
      left: 15%;
      animation: floatSlow 14s infinite ease-in-out reverse;
    }

    @keyframes floatSlow {

      0%,
      100% {
        transform: translate(0px, 0px) scale(1);
      }

      50% {
        transform: translate(-30px, 20px) scale(1.08);
      }
    }

    @keyframes scaleFadeIn {
      from {
        opacity: 0;
        transform: translateY(24px) scale(0.98);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .animate-in-1 {
      animation: scaleFadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-in-2 {
      animation: scaleFadeIn 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
    }

    /* Tarjeta Liquid Glass (Login Derecho) */
    .glass-login-card {
      background: linear-gradient(135deg,
          rgba(255, 255, 255, 0.12) 0%,
          rgba(255, 255, 255, 0.04) 100%);
      backdrop-filter: blur(24px) saturate(165%);
      -webkit-backdrop-filter: blur(24px) saturate(165%);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-top: 1px solid rgba(255, 255, 255, 0.32);
      border-left: 1px solid rgba(255, 255, 255, 0.26);
      border-radius: 26px;
      box-shadow: 0 28px 50px -15px rgba(0, 0, 0, 0.62),
        inset 0 1px 1px rgba(255, 255, 255, 0.2);
      padding: 3rem 2.75rem;
      width: 100%;
      max-width: 440px;
      position: relative;
      z-index: 2;
    }

    /* Cápsulas de entrada */
    .capsule-group {
      position: relative;
      background: rgba(255, 255, 255, 0.06);
      border: 1.5px solid rgba(255, 255, 255, 0.25);
      border-radius: 50px;
      padding: 0.35rem 0.65rem 0.35rem 1.15rem;
      transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.2s ease;
      display: flex;
      align-items: center;
    }

    .capsule-group:focus-within {
      border-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.18);
      background: rgba(255, 255, 255, 0.09);
    }

    .capsule-group.error-border {
      border-color: rgba(248, 113, 113, 0.75) !important;
      background: rgba(239, 68, 68, 0.08) !important;
    }

    .capsule-input {
      background: transparent;
      border: none;
      color: #ffffff;
      font-size: 0.98rem;
      width: 100%;
      padding: 0.4rem 0.5rem;
      outline: none;
      font-family: 'Roboto', sans-serif;
    }

    .capsule-input::placeholder {
      color: rgba(255, 255, 255, 0.55);
    }

    .capsule-input:-webkit-autofill,
    .capsule-input:-webkit-autofill:hover,
    .capsule-input:-webkit-autofill:focus {
      -webkit-text-fill-color: #ffffff;
      -webkit-box-shadow: 0 0 0px 1000px rgba(15, 23, 42, 0.55) inset;
      transition: background-color 5000s ease-in-out 0s;
    }

    .capsule-icon {
      color: rgba(255, 255, 255, 0.5);
      flex-shrink: 0;
    }

    .toggle-password {
      color: rgba(255, 255, 255, 0.65);
      padding: 0.4rem 0.6rem;
      display: inline-flex;
      transition: color 0.2s ease, transform 0.15s ease;
    }

    .toggle-password:hover {
      color: #ffffff;
      transform: scale(1.08);
    }

    .validation-msg {
      font-size: 0.8rem;
      color: #fca5a5;
      padding-left: 1.25rem;
      margin-top: 0.35rem;
      display: none;
      animation: scaleFadeIn 0.25s ease-out forwards;
    }

    .btn-submit-glass {
      background: #ffffff;
      color: #0f172a;
      font-weight: 700;
      font-size: 1rem;
      border: none;
      border-radius: 50px;
      padding: 0.82rem;
      width: 100%;
      transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s;
    }

    .btn-submit-glass:hover {
      background: #f8fafc;
      color: #0054a6;
      transform: translateY(-2px);
      box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.45);
    }

    .btn-submit-glass:active {
      transform: translateY(0);
    }

    /* Jerarquía y espaciado mejorado en columna izquierda */
    .left-panel-wrapper {
      min-height: calc(100vh - 3rem);
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      padding: 0.5rem 2rem 1.5rem 0;
    }

    .main-headline {
      font-size: 2.85rem;
      font-weight: 800;
      line-height: 1.16;
      letter-spacing: -0.025em;
    }

    .sub-paragraph {
      font-size: 1.1rem;
      line-height: 1.65;
      color: rgba(255, 255, 255, 0.72);
      max-width: 540px;
    }

    .card-info-glass {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.13);
      border-radius: 20px;
      padding: 1.35rem;
      height: 100%;
      transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }

    .card-info-glass:hover {
      transform: translateY(-4px);
      border-color: rgba(255, 255, 255, 0.28);
      background: rgba(255, 255, 255, 0.08);
    }

    .feature-icon-box {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: rgba(56, 189, 248, 0.14);
      border: 1px solid rgba(56, 189, 248, 0.28);
      color: #7dd3fc;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* Animación de rotación continua muy lenta y fluida */
    @keyframes spinWatermark {
      from {
        transform: translate(-50%, -50%) rotate(0deg);
      }

      to {
        transform: translate(-50%, -50%) rotate(360deg);
      }
    }

    /* Isotipo gigante detrás del cristal */
    .civika-watermark-spin {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 620px;
      max-width: none;
      height: auto;
      /* Convierte el azul oscuro a blanco puro automáticamente */
      filter: brightness(0) invert(1);
      opacity: 0.14;
      pointer-events: none;
      user-select: none;
      z-index: 1;
      animation: spinWatermark 55s linear infinite;
    }
  </style>
</head>

<body class="d-flex align-items-center">

  <div class="ambient-glow-1"></div>
  <div class="ambient-glow-2"></div>

  <div class="container-xl position-relative py-4" style="z-index: 2;">
    <div class="row align-items-center justify-content-between">

      <!-- LADO IZQUIERDO: DISTRIBUCIÓN EQUILIBRADA (LOGO ARRIBA, CONTENIDO AL CENTRO, PIE ABAJO) -->
      <!-- LADO IZQUIERDO: SINCRONIZADO ARRIBA Y ABAJO CON LA TARJETA LOGIN -->
      <div class="col-lg-6 col-xl-7 d-none d-lg-block animate-in-1">
        <div class="position-relative d-flex flex-column justify-content-center" style="min-height: calc(100vh - 3rem); padding-right: 2.5rem;">

          <!-- Logotipo Blanco CIVIKA fijado en la esquina superior izquierda -->
          <div class="position-absolute top-0 start-0 pt-2">
            <img src="<?= base_url('assets/img/Civika .png') ?>" alt="CIVIKA Logotipo Oficial" class="img-fluid" style="max-height: 54px; width: auto; object-fit: contain;">
          </div>

          <!-- Bloque Central con altura sincronizada al cuadro de Login -->
          <div class="d-flex flex-column justify-content-between my-auto" style="min-height: 420px;">

            <!-- Parte Superior: Titular y Descripción -->
            <div>
              <h1 class="main-headline text-white mb-3">
                Control integral de expedientes y acreditación laboral.
              </h1>

              <p class="sub-paragraph mb-0">
                Gestiona certificaciones DC3, documentación oficial y credenciales digitales de forma centralizada, segura y ágil.
              </p>
            </div>

            <!-- Parte Inferior: Tarjetas Simétricas con Ícono Centrado Verticalmente -->
            <div class="row g-3 mt-4" style="max-width: 630px;">
              <div class="col-md-6">
                <div class="card-info-glass d-flex align-items-center gap-3">
                  <div class="feature-icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11.46 20.846a12 12 0 0 1 -7.96 -14.846a12 12 0 0 0 8.5 -3a12 12 0 0 0 8.5 3a12 12 0 0 1 -.09 7.06" />
                      <path d="M15 19l2 2l4 -4" />
                    </svg>
                  </div>
                  <div>
                    <div class="fw-bold text-white mb-1" style="font-size: 1.05rem;">Validación Ágil</div>
                    <div class="small" style="color: rgba(255,255,255,0.68); line-height: 1.45;">
                      Auditoría y aprobación documental en tiempo real.
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card-info-glass d-flex align-items-center gap-3">
                  <div class="feature-icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M7 12h3v4h-3z" />
                      <path d="M10 6h-6a1 1 0 0 0 -1 1v12a1 1 0 0 0 1 1h16a1 1 0 0 0 1 -1v-12a1 1 0 0 0 -1 -1h-6" />
                      <path d="M10 3m0 1a1 1 0 0 1 1 -1h2a1 1 0 0 1 1 1v3a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1z" />
                      <path d="M14 16h2" />
                      <path d="M14 12h4" />
                    </svg>
                  </div>
                  <div>
                    <div class="fw-bold text-white mb-1" style="font-size: 1.05rem;">Credencial Digital</div>
                    <div class="small" style="color: rgba(255,255,255,0.68); line-height: 1.45;">
                      Emisión automatizada de tu CIVIKA ID verificado.
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- Pie Institucional fijado abajo -->
          <div class="position-absolute bottom-0 start-0 pb-2 d-flex align-items-center gap-2 small" style="color: rgba(255, 255, 255, 0.45);">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
            </svg>
            <span></span>
          </div>

        </div>
      </div>

      <!-- LADO DERECHO: TARJETA LOGIN LIQUID GLASS -->
      <div class="col-12 col-lg-6 col-xl-5 d-flex flex-column align-items-center align-items-lg-end animate-in-2">

        <!-- Logo visible solo en pantallas móviles/tablet donde se oculta el panel izquierdo -->
        <div class="d-lg-none mb-4 text-center">
          <img src="<?= base_url('assets/img/Civika .png') ?>" alt="CIVIKA" class="img-fluid" style="max-height: 52px;">
        </div>

        <!-- Contenedor envolvente para centrar el símbolo detrás de la tarjeta -->
        <div class="position-relative w-100 d-flex justify-content-center justify-content-lg-end" style="max-width: 440px;">

          <!-- Isotipo geométrico blanco girando detrás del cristal -->
          <img src="<?= base_url('assets/img/simbolo_civikaV2.png') ?>"
            alt=""
            aria-hidden="true"
            class="civika-watermark-spin">

          <div class="glass-login-card">

            <div class="text-center mb-4 pb-2">
              <h1 class="h1 fw-bold text-white mb-2" style="letter-spacing: -0.01em; font-size: 2.15rem;">Iniciar Sesión</h1>
              <p class="small mb-0" style="color: rgba(255, 255, 255, 0.65); font-size: 0.95rem;">
                Ingresa tus credenciales para continuar
              </p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
              <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 py-2 px-3 small mb-3 rounded-pill" role="alert">
                <div><?= esc(session()->getFlashdata('error')) ?></div>
                <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
              </div>
            <?php endif; ?>

            <form action="<?= base_url('login/auth') ?>" method="post" autocomplete="off" id="loginForm" novalidate>
              <?= csrf_field() ?>

              <div class="mb-3">
                <div class="capsule-group" id="userGroup">
                  <span class="capsule-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                      <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                    </svg>
                  </span>
                  <input type="text" name="usuario" class="capsule-input" id="usuario" placeholder="Usuario o Correo" required autofocus>
                </div>
                <div class="validation-msg" id="usuarioErr">Por favor ingresa tu usuario o correo.</div>
              </div>

              <div class="mb-4">
                <div class="capsule-group" id="passGroup">
                  <span class="capsule-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                      <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                      <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                    </svg>
                  </span>
                  <input type="password" name="password" class="capsule-input" id="inputPassword" placeholder="Contraseña" required>
                  <a href="#" class="toggle-password" id="togglePasswordBtn" title="Mostrar contraseña">
                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M22 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                      <path d="M3 3l18 18" />
                    </svg>
                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="icon d-none" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                      <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                    </svg>
                  </a>
                </div>
                <div class="validation-msg" id="passwordErr">Por favor ingresa tu contraseña.</div>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-4 px-2" style="font-size: 0.85rem;">
                <label class="form-check glass-check mb-0" style="color: rgba(255, 255, 255, 0.85); display: flex; align-items: center;">
                  <input type="checkbox" class="form-check-input" style="border-radius: 4px; border: 1.5px solid rgba(255,255,255,0.45); background: transparent;" />
                  <span class="form-check-label ms-1">Recordarme</span>
                </label>
                <a href="#" class="text-white text-decoration-none" style="opacity: 0.85;">¿Olvidaste tu contraseña?</a>
              </div>

              <button type="submit" class="btn btn-submit-glass">
                Ingresar
              </button>
            </form>

            <div class="text-center mt-4 pt-3" style="color: rgba(255, 255, 255, 0.45); font-size: 0.8rem;">
              &copy; <?= date('Y') ?> CIVIKA • Gestión Documental
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- Tabler Core JS -->
    <script src="<?= base_url('assets/tabler/js/tabler.min.js') ?>"></script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const pwdInput = document.getElementById('inputPassword');
        const eyeClosed = document.getElementById('eyeClosed');
        const eyeOpen = document.getElementById('eyeOpen');

        const loginForm = document.getElementById('loginForm');
        const usuarioInput = document.getElementById('usuario');
        const userGroup = document.getElementById('userGroup');
        const usuarioErr = document.getElementById('usuarioErr');

        const passGroup = document.getElementById('passGroup');
        const passwordErr = document.getElementById('passwordErr');

        togglePasswordBtn.addEventListener('click', function(e) {
          e.preventDefault();
          if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            eyeClosed.classList.add('d-none');
            eyeOpen.classList.remove('d-none');
          } else {
            pwdInput.type = 'password';
            eyeClosed.classList.remove('d-none');
            eyeOpen.classList.add('d-none');
          }
        });

        loginForm.addEventListener('submit', function(e) {
          let esValido = true;

          if (usuarioInput.value.trim() === "") {
            userGroup.classList.add('error-border');
            usuarioErr.style.display = 'block';
            esValido = false;
          } else {
            userGroup.classList.remove('error-border');
            usuarioErr.style.display = 'none';
          }

          if (pwdInput.value.trim() === "") {
            passGroup.classList.add('error-border');
            passwordErr.style.display = 'block';
            esValido = false;
          } else {
            passGroup.classList.remove('error-border');
            passwordErr.style.display = 'none';
          }

          if (!esValido) {
            e.preventDefault();
          }
        });

        usuarioInput.addEventListener('input', function() {
          if (this.value.trim() !== "") {
            userGroup.classList.remove('error-border');
            usuarioErr.style.display = 'none';
          }
        });

        pwdInput.addEventListener('input', function() {
          if (this.value.trim() !== "") {
            passGroup.classList.remove('error-border');
            passwordErr.style.display = 'none';
          }
        });
      });
    </script>
</body>

</html>