<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Panel Recursos Humanos | civika</title>
  <link rel="stylesheet" href="<?= base_url('assets/tabler/css/tabler.min.css') ?>">
</head>
<body>
  <div class="page">
    <header class="navbar navbar-expand-md navbar-light">
      <div class="container-xl">
        <h1 class="navbar-brand text-primary fw-bold">civika</h1>
        <div class="navbar-nav flex-row order-md-last">
          <span class="badge bg-green text-green-fg me-2">Rol: Recursos Humanos</span>
          <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-sm">Cerrar Sesión</a>
        </div>
      </div>
    </header>

    <div class="page-wrapper">
      <div class="container-xl py-4">
        <h2 class="mb-4">Validación y Revisión de Expedientes</h2>

        <!-- Permisos: trabajadores.ver_todos, documentos.revisar, documentos.validar -->
        <div class="card">
          <div class="card-header"><h3 class="card-title">Expedientes Pendientes de Validación</h3></div>
          <div class="table-responsive">
            <table class="table table-vcenter card-table">
              <thead>
                <tr>
                  <th>Trabajador</th>
                  <th>Documento</th>
                  <th>Fecha Envió</th>
                  <th>Acciones de Validación</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Juan Pérez Gómez</td>
                  <td>Comprobante_Domicilio.pdf</td>
                  <td>04/11/2026</td>
                  <td>
                    <button type="button" class="btn btn-sm btn-success">Aprobar</button>
                    <button type="button" class="btn btn-sm btn-danger me-1">Rechazar</button>

                    <!-- Permiso: notificaciones.enviar -->
                    <button type="button" class="btn btn-sm btn-outline-warning">Notificar Observaciones</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>