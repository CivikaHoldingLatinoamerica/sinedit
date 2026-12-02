<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Panel Root / SuperAdmin | civika</title>
  <link rel="stylesheet" href="<?= base_url('assets/tabler/css/tabler.min.css') ?>">
</head>
<body>
  <div class="page">
    <header class="navbar navbar-expand-md navbar-dark bg-dark">
      <div class="container-xl">
        <h1 class="navbar-brand text-white fw-bold">civika <span class="fs-6 text-muted">[ROOT]</span></h1>
        <div class="navbar-nav flex-row order-md-last">
          <span class="badge bg-red text-red-fg me-2">SuperAdmin</span>
          <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
      </div>
    </header>

    <div class="page-wrapper">
      <div class="container-xl py-4">
        <h2 class="mb-4 text-danger">Configuración Global y Catálogo de Permisos</h2>

        <div class="row row-cards">
          <!-- Permiso: roles.gestionar & Administracion DDL -->
          <div class="col-md-6">
            <div class="card">
              <div class="card-header"><h3 class="card-title">Matriz del Catálogo `cat_permiso`</h3></div>
              <div class="card-body">
                <p class="text-muted small">Permite agregar nuevas llaves de seguridad al sistema para su posterior consumo en CodeIgniter 4.</p>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="Ej. reportes.exportar_pdf">
                  <button class="btn btn-dark" type="button">Agregar Permiso</button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card">
              <div class="card-header"><h3 class="card-title">Mantenimiento de Sistema</h3></div>
              <div class="card-body">
                <button class="btn btn-outline-danger w-100 mb-2">Limpiar Cache de CodeIgniter 4</button>
                <button class="btn btn-outline-secondary w-100">Ver Logs de Base de Datos</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>