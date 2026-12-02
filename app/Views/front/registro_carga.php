<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
  Registro Diario de Carga ID
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h3 class="card-title text-uppercase fw-bold">Registro Diario de Carga ID</h3>
      <p class="text-muted mb-0 small">Tabla de BD con los registros generados</p>
    </div>
    <!-- Logotipo -->
    <div class="fw-bold fs-2 text-primary" style="letter-spacing: 2px;">
      civika
    </div>
  </div>

  <div class="card-body">
    
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <label class="form-label">Fecha</label>
        <input type="date" class="form-control" placeholder="Fecha actual">
      </div>
      <div class="col-md-6">
        <label class="form-label">Empresa</label>
        <input type="text" class="form-control" placeholder="">
      </div>
    </div>

    <!-- encabezado de la Sección de Tabla con Buscador -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title fw-bold mb-0">Registro de Carga ID</h4>
      <div class="input-icon" style="width: 200px;">
        <input type="text" class="form-control" placeholder="Buscar">
        <span class="input-icon-addon">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
        </span>
      </div>
    </div>

    <!-- Tabla Prototipo -->
    <div class="table-responsive mb-2">
      <table class="table table-bordered table-vcenter text-nowrap">
        <thead>
          <tr class="bg-light">
            <th class="w-1">#</th>
            <th>NTrabajador</th>
            <th>APaterno</th>
            <th>AMaterno</th>
            <th>Nombres</th>
            <th>Correo</th>
            <th>N IMSS</th>
            <th>Empresa</th>
            <th>Fecha Reg</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm"></td>
            <td><input type="text" class="form-control form-control-sm" placeholder="DD/MM/YYYY"></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Paginación y Botón Agregar -->
    <div class="d-flex justify-content-between align-items-center mb-4 text-muted small">
      <div>1-1 de 1</div>
      <div class="d-flex align-items-center gap-2">
        <span>Página</span>
        <input type="text" class="form-control form-control-sm text-center" value="1" style="width: 40px;">
        <span>de 1</span>
      </div>
    </div>

    <div class="mb-4">
      <a href="#" class="btn btn-link p-0 text-muted">+ Agregar</a>
    </div>

   
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label required">Correo electrónico</label>
        <input type="email" class="form-control">
        <small class="form-hint">La Tabla será enviada al correo descrito en este campo.</small>
      </div>
      <div class="col-md-8">
        <label class="form-label">Una sola línea</label>
        <input type="text" class="form-control">
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>