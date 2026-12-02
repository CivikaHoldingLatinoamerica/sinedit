<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Directorio de Trabajadores<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
  .admin-master-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
    overflow: hidden;
  }

  .filter-toolbar {
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
  }

  .table-civika thead th {
    background-color: #f8fafc;
    color: #475569;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.85rem 1rem;
  }

  .table-civika tbody td {
    padding: 0.9rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
  }

  .table-civika tbody tr:hover {
    background-color: #f8fafc;
  }

  /* Avatar circular con iniciales */
  .worker-avatar-wrap {
    position: relative;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
  }

  .worker-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0054a6 0%, #0f172a 100%);
    color: #ffffff;
    font-weight: 700;
    font-size: 0.88rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
    transition: box-shadow 0.2s ease;
  }

  /* Aro exterior según estatus laboral */
  .worker-avatar-circle.ring-activo {
    box-shadow: 0 0 0 2.5px #10b981;
  }
  .worker-avatar-circle.ring-baja {
    box-shadow: 0 0 0 2.5px #f59e0b;
  }
  .worker-avatar-circle.ring-despedido {
    box-shadow: 0 0 0 2.5px #ef4444;
  }

  /* Punto de color en esquina inferior derecha */
  .worker-status-dot {
    position: absolute;
    bottom: -1px;
    right: -1px;
    width: 13px;
    height: 13px;
    border-radius: 50%;
    border: 2px solid #ffffff;
  }
  .worker-status-dot.dot-activo { background-color: #10b981; }
  .worker-status-dot.dot-baja { background-color: #f59e0b; }
  .worker-status-dot.dot-despedido { background-color: #ef4444; }

  .legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
  }

  .btn-op {
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.34rem 0.68rem;
    border-radius: 8px;
  }

  .modal-backdrop.show {
    background-color: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(4px);
  }

  .modal-glass-matte .modal-content {
    background: linear-gradient(
      145deg,
      rgba(255, 255, 255, 0.94) 0%,
      rgba(248, 250, 252, 0.90) 100%
    );
    backdrop-filter: blur(20px) saturate(145%);
    -webkit-backdrop-filter: blur(20px) saturate(145%);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35),
                inset 0 1px 1px rgba(255, 255, 255, 0.9);
    overflow: hidden;
  }

  .modal-glass-matte .modal-header {
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    padding: 1.15rem 1.5rem;
  }

  .modal-glass-matte .modal-header.header-civika-blue {
    background: linear-gradient(135deg, rgba(0, 84, 166, 0.94) 0%, rgba(15, 23, 42, 0.94) 100%);
    color: #ffffff;
    border-bottom: none;
  }

  .modal-glass-matte .modal-header.header-civika-danger {
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.94) 0%, rgba(153, 27, 27, 0.94) 100%);
    color: #ffffff;
    border-bottom: none;
  }

  .modal-glass-matte .modal-body {
    padding: 1.5rem;
  }

  .modal-glass-matte .modal-footer {
    border-top: 1px solid rgba(226, 232, 240, 0.8);
    background: rgba(248, 250, 252, 0.7);
    padding: 1rem 1.5rem;
  }

  .modal-glass-matte .form-control,
  .modal-glass-matte .form-select {
    background-color: rgba(255, 255, 255, 0.96);
    border-color: #cbd5e1;
    border-radius: 10px;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Encabezado Superior -->
<div class="civika-hero-banner p-4 mb-4">
  <div class="row align-items-center g-3">
    <div class="col-md-8">
      <span class="badge civika-glass-pill rounded-pill px-3 py-1 mb-2">Administración de Personal</span>
      <h2 class="h2 text-white fw-bold mb-1">Directorio de Trabajadores y Expedientes</h2>
      <p class="text-white-50 mb-0 small">Gestiona datos laborales, contactos, bajas, avance de registro CIVIKA ID y validación de documentos.</p>
    </div>
    <div class="col-md-4 text-md-end">
      <button type="button" class="btn btn-light text-primary fw-bold px-3" onclick="abrirModalNuevo()">
        Nuevo Trabajador
      </button>
    </div>
  </div>
</div>

<!-- Tarjeta Maestra -->
<div class="admin-master-card">

  <!-- Barra de Búsqueda y Filtros -->
  <div class="filter-toolbar">
    <div class="row g-2 align-items-end">
      
      <div class="col-md-4">
        <label class="form-label small fw-semibold text-muted mb-1">Buscar Trabajador / Usuario</label>
        <div class="input-icon">
          <span class="input-icon-addon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
          </span>
          <input type="text" class="form-control" id="filterSearch" placeholder="Nombre, apellido, IMSS o usuario...">
        </div>
      </div>

      <div class="col-sm-6 col-md-2">
        <label class="form-label small fw-semibold text-muted mb-1">Estatus</label>
        <select class="form-select" id="filterEstatus">
          <option value="">Todos</option>
          <option value="activo">Activo</option>
          <option value="baja">Baja Temporal</option>
          <option value="despedido">Despedido</option>
        </select>
      </div>

      <div class="col-sm-6 col-md-3">
        <label class="form-label small fw-semibold text-muted mb-1">Puesto de Trabajo</label>
        <select class="form-select" id="filterPuesto">
          <option value="">Todos los puestos</option>
          <option value="SUPERVISOR DE SEGURIDAD">Supervisor de Seguridad</option>
          <option value="OPERADOR">Operador</option>
          <option value="TÉCNICO ESPECIALISTA">Técnico Especialista</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted mb-1">Avance CIVIKA ID</label>
        <select class="form-select" id="filterPaso">
          <option value="">Cualquier etapa</option>
          <option value="paso1">Paso 1 (Datos Iniciales)</option>
          <option value="paso2">Paso 2 (Credencial)</option>
          <option value="paso3">Paso 3 (Documentos)</option>
          <option value="paso2_3">En Paso 2 o Paso 3</option>
          <option value="completado">Completado (100%)</option>
        </select>
      </div>

    </div>
  </div>

  <!-- Estatus Laboral -->
  <div class="px-4 py-2 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">
      <span class="fw-semibold text-dark">Estatus laboral:</span>
      <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot" style="background:#10b981;"></span> Activo</span>
      <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot" style="background:#f59e0b;"></span> Baja Temporal</span>
      <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot" style="background:#ef4444;"></span> Despedido</span>
    </div>
    <span class="text-muted small" id="contadorResultados">Mostrando 0 trabajadores</span>
  </div>

  <!-- Tabla de Trabajadores -->
  <div class="table-responsive">
    <table class="table table-civika mb-0">
      <thead>
        <tr>
          <th>Trabajador</th>
          <th>Puesto y Proyecto</th>
          <th>Usuario de Acceso</th>
          <th>Avance CIVIKA ID</th>
          <th class="text-end">Operaciones</th>
        </tr>
      </thead>
      <tbody id="tbodyTrabajadores"></tbody>
    </table>
  </div>

  <div class="px-4 py-3 bg-white d-flex justify-content-end border-top">
    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltros()">Limpiar Filtros</button>
  </div>

</div>


<div class="modal fade modal-glass-matte" id="modalEditarTrabajador" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Actualizar Trabajador</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editWorkerId">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label required">Nombre(s)</label>
            <input type="text" class="form-control" id="editNombres">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Apellido Paterno</label>
            <input type="text" class="form-control" id="editPaterno">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Apellido Materno</label>
            <input type="text" class="form-control" id="editMaterno">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Número IMSS</label>
            <input type="text" class="form-control" id="editImss" maxlength="11">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Puesto de Trabajo</label>
            <select class="form-select" id="editPuesto">
              <option value="SUPERVISOR DE SEGURIDAD">SUPERVISOR DE SEGURIDAD</option>
              <option value="OPERADOR">OPERADOR</option>
              <option value="TÉCNICO ESPECIALISTA">TÉCNICO ESPECIALISTA</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Proyecto Asignado</label>
            <input type="text" class="form-control" id="editProyecto">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Estatus Laboral</label>
            <select class="form-select" id="editEstatus">
              <option value="activo">Activo</option>
              <option value="baja">Baja Temporal</option>
              <option value="despedido">Despedido</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary px-4" onclick="guardarEdicionTrabajador()">Actualizar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade modal-glass-matte" id="modalBajaTrabajador" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-danger">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" /><path d="M22 22l-5 -5" /><path d="M17 22l5 -5" /></svg>
          Registrar Baja Laboral
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="bajaWorkerId">
        <div class="mb-3 pb-2 border-bottom">
          <span class="small text-muted">Trabajador seleccionado:</span>
          <div class="fw-bold text-dark" id="bajaWorkerName">Nombre del Trabajador</div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold required">Tipo de Salida</label>
          <select class="form-select" id="bajaTipo">
            <option value="baja">Baja Temporal</option>
            <option value="despedido">Despido</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold required">Fecha de Salida</label>
          <input type="date" class="form-control" id="bajaFecha">
        </div>

        <div class="mb-1">
          <label class="form-label fw-bold">Motivo / Observaciones</label>
          <textarea class="form-control" id="bajaMotivo" rows="3" placeholder="Opcional..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger px-4" onclick="confirmarBajaTrabajador()">Confirmar Baja</button>
      </div>
    </div>
  </div>
</div>

<!--  modal 3: gestionar contactos -->
<div class="modal fade modal-glass-matte" id="modalContactosTrabajador" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-dark">Gestionar Contactos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="contactoWorkerId">
        <div class="fw-bold text-primary mb-3" id="contactoWorkerLabel">Trabajador: Nombre</div>

        <div class="p-3 rounded-3 mb-4" style="background: rgba(241, 245, 249, 0.75); border: 1px solid #e2e8f0;">
          <div class="row g-2 align-items-end">
            <div class="col-md-4">
              <label class="form-label small fw-bold">Tipo de Contacto</label>
              <select class="form-select" id="nuevoContactoTipo">
                <option value="">-- Seleccionar Tipo --</option>
                <option value="celular">Teléfono Celular</option>
                <option value="emergencia">Teléfono Emergencia</option>
                <option value="correo">Correo Electrónico</option>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label small fw-bold">Dato de contacto</label>
              <input type="text" class="form-control" id="nuevoContactoValor" placeholder="Ej. 2411234567 o correo@dominio.com">
            </div>
            <div class="col-md-3">
              <button type="button" class="btn btn-success w-100 fw-semibold" onclick="agregarContacto()">Guardar</button>
            </div>
          </div>
        </div>

        <div class="table-responsive rounded-3 border">
          <table class="table table-sm mb-0 bg-white">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Contacto</th>
                <th class="text-end">Operaciones</th>
              </tr>
            </thead>
            <tbody id="tbodyContactos"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 4: expediente, documentos y contraseña  -->
<div class="modal fade modal-glass-matte" id="modalExpedienteTrabajador" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="expWorkerName">Expediente y Acceso</h5>
          <small class="text-white-50" id="expWorkerSub">Usuario: correo@civika.com</small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        
        <ul class="nav nav-tabs mb-3" role="tablist">
          <li class="nav-item">
            <a class="nav-link active fw-semibold" data-bs-toggle="tab" href="#tabExpDocs">Validación de Documentos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#tabExpPass">Restablecer Contraseña</a>
          </li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active show" id="tabExpDocs">
            <div class="d-flex flex-column gap-2" id="modalDocsList"></div>
            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
              <span class="small text-muted">Credencial Digital:</span>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="alert('Descargando credencial CIVIKA ID en PDF...')">
                Descargar CIVIKA ID (PDF)
              </button>
            </div>
          </div>

          <div class="tab-pane" id="tabExpPass">
            <p class="text-muted small mb-3">Genera una contraseña temporal si el trabajador perdió su acceso:</p>
            <div class="input-group mb-3">
              <input type="text" class="form-control fw-bold text-primary" id="tempPasswordInput" readonly placeholder="Haz clic en Generar Clave">
              <button class="btn btn-outline-secondary" type="button" onclick="copiarClaveTemporal()">Copiar</button>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="generarClaveTemporal()">Generar Nueva Contraseña</button>
          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- modal 5: nuevo trabajador -->
<div class="modal fade modal-glass-matte" id="modalNuevoTrabajador" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Registrar Nuevo Trabajador</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label required">Nombre(s)</label>
            <input type="text" class="form-control" id="newNombres" placeholder="Carlos">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Ap. Paterno</label>
            <input type="text" class="form-control" id="newPaterno" placeholder="Mendoza">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Ap. Materno</label>
            <input type="text" class="form-control" id="newMaterno" placeholder="Ruiz">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Puesto</label>
            <select class="form-select" id="newPuesto">
              <option value="OPERADOR">OPERADOR</option>
              <option value="SUPERVISOR DE SEGURIDAD">SUPERVISOR DE SEGURIDAD</option>
              <option value="TÉCNICO ESPECIALISTA">TÉCNICO ESPECIALISTA</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Usuario / Correo</label>
            <input type="email" class="form-control" id="newEmail" placeholder="usuario@civika.com">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="crearNuevoTrabajador()">Guardar</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Compatibilidad segura con Bootstrap en Tabler 1.x
  function getModalInstance(elementId) {
    const el = document.getElementById(elementId);
    const bs = window.bootstrap || (window.tabler && window.tabler.bootstrap);
    if (!bs || !bs.Modal) {
      console.error('Bootstrap Modal no está disponible en window');
      return null;
    }
    return bs.Modal.getOrCreateInstance(el);
  }

  let trabajadoresData = [
    {
      id: 1,
      nombres: 'Carlos',
      paterno: 'Mendoza',
      materno: 'Ruiz',
      imss: '03789654132',
      usuario: 'cmendoza@civika.com',
      puesto: 'SUPERVISOR DE SEGURIDAD',
      proyecto: 'CEDIS HUAMANTLA',
      estatus: 'activo',
      paso: 'completado',
      pasoLabel: 'Completado (100%)',
      progreso: 100,
      contactos: [
        { tipo: 'correo', valor: 'cmendoza@civika.com' },
        { tipo: 'celular', valor: '2411234567' }
      ],
      docs: [
        { nombre: 'Identificación Oficial (INE)', estado: 'aprobado' },
        { nombre: 'Alta IMSS', estado: 'aprobado' },
        { nombre: 'Certificado Médico', estado: 'aprobado' }
      ]
    },
    {
      id: 2,
      nombres: 'María Fernanda',
      paterno: 'López',
      materno: 'García',
      imss: '19845632109',
      usuario: 'mlopez@civika.com',
      puesto: 'OPERADOR',
      proyecto: 'PLANTA APIZACO',
      estatus: 'activo',
      paso: 'paso3',
      pasoLabel: 'Paso 3 de 3 (Documentos)',
      progreso: 80,
      contactos: [
        { tipo: 'correo', valor: 'mlopez@civika.com' }
      ],
      docs: [
        { nombre: 'Identificación Oficial (INE)', estado: 'aprobado' },
        { nombre: 'Alta IMSS', estado: 'pendiente' },
        { nombre: 'Certificado Médico', estado: 'rechazado' }
      ]
    },
    {
      id: 3,
      nombres: 'Roberto',
      paterno: 'Sánchez',
      materno: 'Hernández',
      imss: '45123987456',
      usuario: 'rsanchez@civika.com',
      puesto: 'TÉCNICO ESPECIALISTA',
      proyecto: 'CEDIS HUAMANTLA',
      estatus: 'baja',
      paso: 'paso2',
      pasoLabel: 'Paso 2 de 3 (Credencial)',
      progreso: 50,
      contactos: [],
      docs: [
        { nombre: 'Identificación Oficial (INE)', estado: 'pendiente' }
      ]
    },
    {
      id: 4,
      nombres: 'Luis Alberto',
      paterno: 'Torres',
      materno: 'Díaz',
      imss: '96325874123',
      usuario: 'ltorres@civika.com',
      puesto: 'SUPERVISOR DE SEGURIDAD',
      proyecto: 'PLANTA APIZACO',
      estatus: 'despedido',
      paso: 'completado',
      pasoLabel: 'Completado (Baja)',
      progreso: 100,
      contactos: [],
      docs: []
    }
  ];

  function renderTabla() {
    const searchVal = document.getElementById('filterSearch').value.toLowerCase().trim();
    const estatusVal = document.getElementById('filterEstatus').value;
    const puestoVal = document.getElementById('filterPuesto').value;
    const pasoVal = document.getElementById('filterPaso').value;

    const filtrados = trabajadoresData.filter(t => {
      const fullName = `${t.nombres} ${t.paterno} ${t.materno}`.toLowerCase();
      const matchText = fullName.includes(searchVal) || t.imss.includes(searchVal) || t.usuario.toLowerCase().includes(searchVal);
      const matchEstatus = !estatusVal || t.estatus === estatusVal;
      const matchPuesto = !puestoVal || t.puesto === puestoVal;

      let matchPaso = true;
      if (pasoVal === 'paso2_3') {
        matchPaso = (t.paso === 'paso2' || t.paso === 'paso3');
      } else if (pasoVal) {
        matchPaso = (t.paso === pasoVal);
      }
      return matchText && matchEstatus && matchPuesto && matchPaso;
    });

    const tbody = document.getElementById('tbodyTrabajadores');
    tbody.innerHTML = '';

    filtrados.forEach(t => {
      const fullName = `${t.nombres} ${t.paterno} ${t.materno}`;
      const iniciales = ((t.nombres[0] || '') + (t.paterno[0] || '')).toUpperCase();
      const titleEstatus = t.estatus === 'activo' ? 'Activo' : (t.estatus === 'baja' ? 'Baja Temporal' : 'Despedido');
      const barColor = t.progreso === 100 ? 'bg-success' : 'bg-primary';

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <div class="d-flex align-items-center gap-3">
            <div class="worker-avatar-wrap" title="Estatus: ${titleEstatus}">
              <div class="worker-avatar-circle ring-${t.estatus}">${iniciales}</div>
              <span class="worker-status-dot dot-${t.estatus}"></span>
            </div>
            <div>
              <div class="fw-bold text-dark">${fullName}</div>
              <div class="text-muted small">IMSS: ${t.imss}</div>
            </div>
          </div>
        </td>
        <td>
          <div class="fw-semibold text-dark">${t.puesto}</div>
          <div class="text-muted small">${t.proyecto}</div>
        </td>
        <td>
          <span class="text-dark">${t.usuario}</span>
        </td>
        <td style="min-width: 175px;">
          <div class="small fw-medium text-dark mb-1">${t.pasoLabel}</div>
          <div class="progress" style="height: 6px;">
            <div class="progress-bar ${barColor}" style="width: ${t.progreso}%;"></div>
          </div>
        </td>
        <td class="text-end">
          <div class="d-inline-flex flex-wrap justify-content-end gap-1">
            <button type="button" class="btn btn-warning text-dark btn-op" onclick="abrirModalEditar(${t.id})">Editar</button>
            <button type="button" class="btn btn-danger btn-op" onclick="abrirModalBaja(${t.id})">Baja</button>
            <button type="button" class="btn btn-secondary btn-op" onclick="abrirModalContactos(${t.id})">Contacto</button>
            <button type="button" class="btn btn-primary btn-op" onclick="abrirModalExpediente(${t.id})">Expediente</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    document.getElementById('contadorResultados').textContent = `Mostrando ${filtrados.length} de ${trabajadoresData.length} trabajadores`;
  }

  function limpiarFiltros() {
    document.getElementById('filterSearch').value = '';
    document.getElementById('filterEstatus').value = '';
    document.getElementById('filterPuesto').value = '';
    document.getElementById('filterPaso').value = '';
    renderTabla();
  }

  // modal nuevo 
  function abrirModalNuevo() {
    const modal = getModalInstance('modalNuevoTrabajador');
    if (modal) modal.show();
  }

  function crearNuevoTrabajador() {
    const nombres = document.getElementById('newNombres').value.trim();
    const paterno = document.getElementById('newPaterno').value.trim();
    const materno = document.getElementById('newMaterno').value.trim();
    const puesto = document.getElementById('newPuesto').value;
    const email = document.getElementById('newEmail').value.trim();
    if (!nombres || !paterno || !email) return;

    trabajadoresData.unshift({
      id: Date.now(),
      nombres,
      paterno,
      materno,
      imss: 'Pendiente',
      usuario: email,
      puesto,
      proyecto: 'Por asignar',
      estatus: 'activo',
      paso: 'paso1',
      pasoLabel: 'Paso 1 de 3 (Recién creado)',
      progreso: 10,
      contactos: [{ tipo: 'correo', valor: email }],
      docs: []
    });

    renderTabla();
    const modal = getModalInstance('modalNuevoTrabajador');
    if (modal) modal.hide();
  }

  // modal editar 
  function abrirModalEditar(id) {
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;
    document.getElementById('editWorkerId').value = w.id;
    document.getElementById('editNombres').value = w.nombres;
    document.getElementById('editPaterno').value = w.paterno;
    document.getElementById('editMaterno').value = w.materno;
    document.getElementById('editImss').value = w.imss;
    document.getElementById('editPuesto').value = w.puesto;
    document.getElementById('editProyecto').value = w.proyecto;
    document.getElementById('editEstatus').value = w.estatus;

    const modal = getModalInstance('modalEditarTrabajador');
    if (modal) modal.show();
  }

  function guardarEdicionTrabajador() {
    const id = parseInt(document.getElementById('editWorkerId').value);
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;

    w.nombres = document.getElementById('editNombres').value.trim();
    w.paterno = document.getElementById('editPaterno').value.trim();
    w.materno = document.getElementById('editMaterno').value.trim();
    w.imss = document.getElementById('editImss').value.trim();
    w.puesto = document.getElementById('editPuesto').value;
    w.proyecto = document.getElementById('editProyecto').value.trim();
    w.estatus = document.getElementById('editEstatus').value;

    renderTabla();
    const modal = getModalInstance('modalEditarTrabajador');
    if (modal) modal.hide();
  }

  //  modal baja laboral
  function abrirModalBaja(id) {
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;
    document.getElementById('bajaWorkerId').value = w.id;
    document.getElementById('bajaWorkerName').textContent = `${w.nombres} ${w.paterno} ${w.materno}`;
    document.getElementById('bajaTipo').value = 'baja';
    document.getElementById('bajaFecha').value = new Date().toISOString().split('T')[0];
    document.getElementById('bajaMotivo').value = '';

    const modal = getModalInstance('modalBajaTrabajador');
    if (modal) modal.show();
  }

  function confirmarBajaTrabajador() {
    const id = parseInt(document.getElementById('bajaWorkerId').value);
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;

    w.estatus = document.getElementById('bajaTipo').value;
    renderTabla();
    const modal = getModalInstance('modalBajaTrabajador');
    if (modal) modal.hide();
  }

  // ==================== MODAL CONTACTOS ====================
  function abrirModalContactos(id) {
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;
    document.getElementById('contactoWorkerId').value = w.id;
    document.getElementById('contactoWorkerLabel').textContent = `Trabajador: ${w.nombres} ${w.paterno} ${w.materno}`;
    renderTablaContactos(w);

    const modal = getModalInstance('modalContactosTrabajador');
    if (modal) modal.show();
  }

  function renderTablaContactos(w) {
    const tbody = document.getElementById('tbodyContactos');
    if (w.contactos.length === 0) {
      tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-3">Sin contactos registrados</td></tr>`;
      return;
    }
    tbody.innerHTML = w.contactos.map((c, idx) => `
      <tr>
        <td>${idx + 1}</td>
        <td class="text-capitalize">${c.tipo}</td>
        <td>${c.valor}</td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-warning text-dark py-0 px-2" onclick="editarContacto(${w.id}, ${idx})">Editar</button>
          <button type="button" class="btn btn-sm btn-danger py-0 px-2" onclick="eliminarContacto(${w.id}, ${idx})">Eliminar</button>
        </td>
      </tr>
    `).join('');
  }

  function agregarContacto() {
    const id = parseInt(document.getElementById('contactoWorkerId').value);
    const w = trabajadoresData.find(x => x.id === id);
    const tipo = document.getElementById('nuevoContactoTipo').value;
    const valor = document.getElementById('nuevoContactoValor').value.trim();
    if (!w || !tipo || !valor) return;

    w.contactos.push({ tipo, valor });
    document.getElementById('nuevoContactoTipo').value = '';
    document.getElementById('nuevoContactoValor').value = '';
    renderTablaContactos(w);
  }

  function editarContacto(workerId, idx) {
    const w = trabajadoresData.find(x => x.id === workerId);
    const nuevoValor = prompt('Editar dato de contacto:', w.contactos[idx].valor);
    if (nuevoValor !== null && nuevoValor.trim() !== '') {
      w.contactos[idx].valor = nuevoValor.trim();
      renderTablaContactos(w);
    }
  }

  function eliminarContacto(workerId, idx) {
    const w = trabajadoresData.find(x => x.id === workerId);
    w.contactos.splice(idx, 1);
    renderTablaContactos(w);
  }

  //  modal expediente y contraseña 
  function abrirModalExpediente(id) {
    const w = trabajadoresData.find(x => x.id === id);
    if (!w) return;
    document.getElementById('expWorkerName').textContent = `${w.nombres} ${w.paterno} ${w.materno}`;
    document.getElementById('expWorkerSub').textContent = `Usuario: ${w.usuario} • IMSS: ${w.imss}`;
    document.getElementById('tempPasswordInput').value = '';

    const container = document.getElementById('modalDocsList');
    if (w.docs.length === 0) {
      container.innerHTML = `<div class="alert alert-secondary small mb-0">Sin documentos cargados todavía.</div>`;
    } else {
      container.innerHTML = w.docs.map((doc, idx) => {
        const badgeClass = doc.estado === 'aprobado' ? 'bg-success-lt text-success' : (doc.estado === 'rechazado' ? 'bg-danger-lt text-danger' : 'bg-warning-lt text-warning');
        return `
          <div class="border rounded-3 p-3 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <div class="fw-bold small text-dark">${doc.nombre}</div>
              <span class="badge ${badgeClass} text-uppercase mt-1">${doc.estado}</span>
            </div>
            <div class="d-flex gap-1">
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="alert('Abriendo ${doc.nombre}')">Ver</button>
              <button type="button" class="btn btn-sm btn-success" onclick="cambiarEstadoDoc(${w.id}, ${idx}, 'aprobado')">Aprobar</button>
              <button type="button" class="btn btn-sm btn-outline-danger" onclick="cambiarEstadoDoc(${w.id}, ${idx}, 'rechazado')">Rechazar</button>
            </div>
          </div>
        `;
      }).join('');
    }

    const modal = getModalInstance('modalExpedienteTrabajador');
    if (modal) modal.show();
  }

  function cambiarEstadoDoc(workerId, docIdx, estado) {
    const w = trabajadoresData.find(x => x.id === workerId);
    w.docs[docIdx].estado = estado;
    abrirModalExpediente(workerId);
  }

  function generarClaveTemporal() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let pass = 'CIVIKA-';
    for (let i = 0; i < 6; i++) pass += chars.charAt(Math.floor(Math.random() * chars.length));
    document.getElementById('tempPasswordInput').value = pass;
  }

  function copiarClaveTemporal() {
    const input = document.getElementById('tempPasswordInput');
    if (!input.value) return;
    navigator.clipboard.writeText(input.value);
    alert('Clave temporal copiada: ' + input.value);
  }

  document.addEventListener('DOMContentLoaded', function() {
    renderTabla();
    ['filterSearch', 'filterEstatus', 'filterPuesto', 'filterPaso'].forEach(id => {
      document.getElementById(id).addEventListener('input', renderTabla);
      document.getElementById(id).addEventListener('change', renderTabla);
    });
  });
</script>
<?= $this->endSection() ?>