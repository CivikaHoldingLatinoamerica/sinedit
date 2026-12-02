<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <title><?= $this->renderSection('title') ?> | CIVIKA</title>
  <link rel="stylesheet" href="<?= base_url('assets/tabler/css/tabler.min.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --civika-blue: #0054a6;
      --civika-navy: #0f172a;
      --civika-dark: #060911;
      --sidebar-width: 255px;
      --sidebar-mini-width: 74px;
    }

    body {
      font-family: 'Plus Jakarta Sans', 'Roboto', sans-serif;
      background-color: #f4f6fa;
      overflow-x: hidden;
    }

    .navbar-vertical.civika-sidebar {
      background: linear-gradient(180deg, var(--civika-navy) 0%, var(--civika-dark) 100%);
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      z-index: 1030;
    }

    /* Botón fijo a la izquierda dentro del sidebar */
    .sidebar-header-box {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 0.85rem;
      padding: 1rem 1rem 0.75rem 1.15rem;
      width: 100%;
    }

    .btn-sidebar-inner-toggle {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      background: rgba(255, 255, 255, 0.06);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      cursor: pointer;
      transition: background 0.2s ease, border-color 0.2s ease;
    }

    .btn-sidebar-inner-toggle:hover {
      background: rgba(0, 84, 166, 0.45);
      border-color: rgba(255, 255, 255, 0.3);
    }

    @media (min-width: 992px) {
      html body .navbar-vertical.navbar-expand-lg.civika-sidebar {
        width: var(--sidebar-width) !important;
        transition: width 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      }

      html body .navbar-vertical.navbar-expand-lg.civika-sidebar ~ .page-wrapper {
        margin-left: var(--sidebar-width) !important;
        width: calc(100% - var(--sidebar-width)) !important;
        transition: margin-left 0.25s cubic-bezier(0.16, 1, 0.3, 1), width 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      }

      html body.sidebar-collapsed .navbar-vertical.navbar-expand-lg.civika-sidebar {
        width: var(--sidebar-mini-width) !important;
      }

      html body.sidebar-collapsed .navbar-vertical.navbar-expand-lg.civika-sidebar ~ .page-wrapper {
        margin-left: var(--sidebar-mini-width) !important;
        width: calc(100% - var(--sidebar-mini-width)) !important;
      }

      html body.sidebar-collapsed .sidebar-logo-link,
      html body.sidebar-collapsed .nav-link-title,
      html body.sidebar-collapsed .sidebar-logout-text,
      html body.sidebar-collapsed .sidebar-section-label {
        display: none !important;
      }

      html body.sidebar-collapsed .sidebar-header-box {
        justify-content: flex-start;
        padding: 1rem 0.5rem 0.75rem 1.15rem;
      }

      html body.sidebar-collapsed .civika-sidebar .nav-link {
        justify-content: center;
        padding: 0.7rem 0;
        margin: 4px 10px;
      }

      html body.sidebar-collapsed .civika-sidebar .nav-link-icon {
        margin-right: 0 !important;
      }
    }

    .civika-sidebar .nav-link {
      color: rgba(255, 255, 255, 0.72);
      border-radius: 10px;
      margin: 3px 12px;
      padding: 0.65rem 0.9rem;
      transition: all 0.2s ease;
    }

    .civika-sidebar .nav-link:hover,
    .civika-sidebar .nav-link.active {
      background: rgba(0, 84, 166, 0.38);
      color: #ffffff;
    }

    .sidebar-section-label {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: rgba(255, 255, 255, 0.4);
      padding: 0.75rem 1.35rem 0.25rem;
      font-weight: 700;
    }

    .civika-hero-banner {
      background: linear-gradient(135deg, #0054a6 0%, #0f172a 75%, #060911 100%);
      border-radius: 18px;
      color: #ffffff;
      position: relative;
      overflow: hidden;
    }

    .civika-glass-pill {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    .card-civika {
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
    }
  </style>
  <?= $this->renderSection('styles') ?>
</head>
<body>
  <?php
    $currentUri = uri_string();
    $isAdminArea = strpos($currentUri, 'dashboard/admin') === 0 || session('rol') === 'admin';
  ?>
  <div class="page">
    <!-- BARRA LATERAL (SIDEBAR) DINÁMICA POR ROL -->
    <aside class="navbar navbar-vertical navbar-expand-lg civika-sidebar" data-bs-theme="dark" id="civikaSidebar">
      <div class="container-fluid px-0">
        
        <div class="sidebar-header-box">
          <button type="button" class="btn-sidebar-inner-toggle d-none d-lg-inline-flex" id="toggleSidebarBtn" title="Ocultar / Mostrar menú">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 6l16 0" /><path d="M4 12l16 0" /><path d="M4 18l16 0" /></svg>
          </button>

          <!-- logo del menu lateral -->
          <a href="<?= base_url($isAdminArea ? 'dashboard/admin/trabajadores' : 'dashboard/trabajador') ?>" class="sidebar-logo-link text-decoration-none">
            <img src="<?= base_url('assets/img/CIVKA_sin_fondo.png') ?>" alt="CIVIKA" style="max-height: 42px;">
          </a>

          <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
          <ul class="navbar-nav pt-lg-2">

            <?php if ($isAdminArea): ?>
              <!-- MENÚ LATERAL ADMINISTRADOR -->
              <div class="sidebar-section-label">Administración</div>

              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/admin' ? 'active' : '' ?>" href="<?= base_url('dashboard/admin') ?>" title="Panel General">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h6v8h-6z" /><path d="M4 16h6v4h-6z" /><path d="M14 12h6v8h-6z" /><path d="M14 4h6v4h-6z" /></svg>
                  </span>
                  <span class="nav-link-title">Panel General</span>
                </a>
              </li>

              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/admin/trabajadores' ? 'active' : '' ?>" href="<?= base_url('dashboard/admin/trabajadores') ?>" title="Trabajadores y Expedientes">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                  </span>
                  <span class="nav-link-title">Trabajadores</span>
                </a>
              </li>

              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/admin/solicitudes' ? 'active' : '' ?>" href="<?= base_url('dashboard/admin/solicitudes') ?>" title="Solicitudes de Cambio">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 14l2 2l4 -4" /></svg>
                  </span>
                  <span class="nav-link-title">Solicitudes de Cambio</span>
                </a>
              </li>

              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/admin/permisos' ? 'active' : '' ?>" href="<?= base_url('dashboard/admin/permisos') ?>" title="Usuarios y Permisos">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" /><path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 12l0 2.5" /></svg>
                  </span>
                  <span class="nav-link-title">Roles y Accesos</span>
                </a>
              </li>

            <?php else: ?>
              <!--MENÚ LATERAL TRABAJADOR -->
              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/trabajador' ? 'active' : '' ?>" href="<?= base_url('dashboard/trabajador') ?>" title="Mi Perfil">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                  </span>
                  <span class="nav-link-title">Mi Perfil</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= $currentUri == 'dashboard/expediente' ? 'active' : '' ?>" href="<?= base_url('dashboard/expediente') ?>" title="Registro CIVIKA ID">
                  <span class="nav-link-icon d-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /><path d="M9 15l2 2l4 -4" /></svg>
                  </span>
                  <span class="nav-link-title">Registro CIVIKA ID</span>
                </a>
              </li>
            <?php endif; ?>

          </ul>

          <div class="mt-auto p-3">
            <a href="<?= base_url('login') ?>" class="btn btn-outline-danger w-100 btn-sm d-flex align-items-center justify-content-center gap-2" title="Cerrar Sesión">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon m-0" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M9 12h12l-3 -3" /><path d="M18 15l3 -3" /></svg>
              <span class="sidebar-logout-text">Cerrar Sesión</span>
            </a>
          </div>
        </div>

      </div>
    </aside>

    <!-- contenido principal -->
    <div class="page-wrapper">
      <div class="page-body pt-4">
        <div class="container-fluid px-3 px-lg-4">
          <?= $this->renderSection('content') ?>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/tabler/js/tabler.min.js') ?>"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toggleBtn = document.getElementById('toggleSidebarBtn');
      const SIDEBAR_STATE_KEY = 'civika_sidebar_collapsed';

      if (localStorage.getItem(SIDEBAR_STATE_KEY) === 'true') {
        document.body.classList.add('sidebar-collapsed');
      }

      if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
          document.body.classList.toggle('sidebar-collapsed');
          const isCollapsed = document.body.classList.contains('sidebar-collapsed');
          localStorage.setItem(SIDEBAR_STATE_KEY, isCollapsed);
        });
      }
    });
  </script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>