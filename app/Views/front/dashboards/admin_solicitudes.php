<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Solicitudes de Cambio<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
  .admin-master-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
    overflow: hidden;
  }

  .sub-tabs-bar {
    display: flex;
    gap: 0.75rem;
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0 1.5rem;
  }

  .sub-tab-btn {
    background: transparent;
    border: none;
    border-bottom: 2.5px solid transparent;
    padding: 0.9rem 0.5rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    margin-bottom: -1px;
    transition: color 0.2s ease;
  }

  .sub-tab-btn:hover {
    color: #0f172a;
  }

  .sub-tab-btn.active {
    color: #0054a6;
    border-bottom-color: #0054a6;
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

  .modal-glass-matte .modal-header.header-civika-blue {
    background: linear-gradient(135deg, rgba(0, 84, 166, 0.94) 0%, rgba(15, 23, 42, 0.94) 100%);
    color: #ffffff;
    border-bottom: none;
    padding: 1.15rem 1.5rem;
  }

  .modal-glass-matte .modal-header.header-civika-danger {
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.94) 0%, rgba(153, 27, 27, 0.94) 100%);
    color: #ffffff;
    border-bottom: none;
    padding: 1.15rem 1.5rem;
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


<div class="civika-hero-banner p-4 mb-4">
  <div class="row align-items-center">
    <div class="col-md-9">
      <span class="badge civika-glass-pill rounded-pill px-3 py-1 mb-2">Control de Cambios • Admin / RH</span>
      <h2 class="h2 text-white fw-bold mb-1">Solicitudes de Modificación de Expediente</h2>
      <p class="text-white-50 mb-0 small">Autoriza o rechaza actualizaciones de datos personales y solicitudes de reemplazo de documentos validados.</p>
    </div>
  </div>
</div>

<!-- Alerta de resolución -->
<div class="alert alert-success alert-dismissible fade d-none mb-4" role="alert" id="solToastAlert">
  <span class="fw-semibold" id="solToastMessage">Solicitud procesada correctamente.</span>
  <button type="button" class="btn-close" onclick="ocultarAlertaSol()"></button>
</div>

<!-- Tarjeta Maestra -->
<div class="admin-master-card">

  <div class="sub-tabs-bar">
    <button type="button" class="sub-tab-btn active" id="tabBtnDatos" onclick="filtrarSolicitudes('datos')">
      Cambios en Datos Personales <span class="badge bg-primary-lt text-primary ms-1" id="countDatos">2</span>
    </button>
    <button type="button" class="sub-tab-btn" id="tabBtnDocs" onclick="filtrarSolicitudes('documentos')">
      Reemplazo de Documentos <span class="badge bg-warning-lt text-warning ms-1" id="countDocs">2</span>
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-civika mb-0">
      <thead>
        <tr>
          <th>Trabajador / Puesto</th>
          <th>Concepto Solicitado</th>
          <th>Detalle del Cambio</th>
          <th>Fecha</th>
          <th class="text-end">Resolución</th>
        </tr>
      </thead>
      <tbody id="tbodySolicitudes"></tbody>
    </table>
  </div>

</div>

<!-- modal 1: revisar y aprobar solicitud -->
<div class="modal fade modal-glass-matte" id="modalRevisarSolicitud" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Revisar Solicitud de Cambio</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="solId">
        <div class="mb-3">
          <div class="small text-muted">Trabajador</div>
          <div class="fw-bold text-dark" id="solWorker">Nombre</div>
        </div>
        <div class="mb-3">
          <div class="small text-muted">Campo / Documento</div>
          <div class="fw-semibold text-primary" id="solCampo">Concepto</div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="p-3 rounded-3 border bg-white h-100">
              <div class="small text-muted mb-1">Valor Actual</div>
              <div class="fw-semibold text-secondary small" id="solAnterior">Anterior</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 border border-primary bg-primary-lt h-100">
              <div class="small text-primary mb-1">Nuevo Solicitado</div>
              <div class="fw-bold text-dark small" id="solNuevo">Nuevo</div>
            </div>
          </div>
        </div>

        <div class="mb-1">
          <label class="form-label small fw-bold">Motivo del Trabajador</label>
          <div class="p-2 rounded bg-light border small text-dark" id="solMotivoTrabajador">Motivo</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" onclick="abrirModalRechazarSol()">Rechazar</button>
        <button type="button" class="btn btn-success px-4" onclick="aprobarSolicitud()">Aprobar Cambio</button>
      </div>
    </div>
  </div>
</div>

<!-- modal 2: rechazar solicitud  -->
<div class="modal fade modal-glass-matte" id="modalRechazarSolicitud" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-danger">
        <h5 class="modal-title fw-bold">Rechazar Solicitud</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label fw-bold required">Observación para el Trabajador</label>
        <textarea class="form-control" id="rechazoObservacion" rows="3" placeholder="Indica por qué no procede la modificación..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger px-4" onclick="confirmarRechazoSol()">Confirmar Rechazo</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function getModal(id) {
    const el = document.getElementById(id);
    const bs = window.bootstrap || (window.tabler && window.tabler.bootstrap);
    return bs && bs.Modal ? bs.Modal.getOrCreateInstance(el) : null;
  }

  function mostrarAlertaSol(texto, tipo = 'success') {
    const alertEl = document.getElementById('solToastAlert');
    alertEl.className = `alert alert-${tipo} alert-dismissible fade show mb-4`;
    document.getElementById('solToastMessage').textContent = texto;
  }

  function ocultarAlertaSol() {
    const alertEl = document.getElementById('solToastAlert');
    alertEl.classList.remove('show');
    alertEl.classList.add('d-none');
  }

  let tipoActivo = 'datos';
  let solicitudesData = [
    {
      id: 101,
      tipo: 'datos',
      trabajador: 'Carlos Mendoza Ruiz',
      puesto: 'SUPERVISOR DE SEGURIDAD',
      concepto: 'Teléfono de Emergencia',
      anterior: '241-110-2233',
      nuevo: '241-987-6543',
      motivo: 'Cambio de número telefónico de contacto familiar.',
      fecha: '30/11/2026'
    },
    {
      id: 102,
      tipo: 'datos',
      trabajador: 'María Fernanda López',
      puesto: 'OPERADOR',
      concepto: 'Alergias Médicas',
      anterior: 'Ninguna',
      nuevo: 'Penicilina',
      motivo: 'Actualización de ficha médica preventiva.',
      fecha: '29/11/2026'
    },
    {
      id: 201,
      tipo: 'documentos',
      trabajador: 'Roberto Sánchez Hernández',
      puesto: 'TÉCNICO ESPECIALISTA',
      concepto: 'Identificación Oficial (INE)',
      anterior: 'INE_2022_aprobado.pdf',
      nuevo: 'Habilitar carga de archivo renovado',
      motivo: 'Renovación de credencial INE vigente.',
      fecha: '30/11/2026'
    },
    {
      id: 202,
      tipo: 'documentos',
      trabajador: 'Jorge Luis Ramírez',
      puesto: 'OPERADOR',
      concepto: 'Constancia DC3 Altura',
      anterior: 'DC3_v1.pdf',
      nuevo: 'Reemplazo por recertificación anual',
      motivo: 'Recertificación completada en noviembre 2026.',
      fecha: '28/11/2026'
    }
  ];

  function filtrarSolicitudes(tipo) {
    tipoActivo = tipo;
    document.getElementById('tabBtnDatos').classList.toggle('active', tipo === 'datos');
    document.getElementById('tabBtnDocs').classList.toggle('active', tipo === 'documentos');
    renderSolicitudes();
  }

  function renderSolicitudes() {
    const tbody = document.getElementById('tbodySolicitudes');
    const filtradas = solicitudesData.filter(s => s.tipo === tipoActivo);

    document.getElementById('countDatos').textContent = solicitudesData.filter(s => s.tipo === 'datos').length;
    document.getElementById('countDocs').textContent = solicitudesData.filter(s => s.tipo === 'documentos').length;

    if (filtradas.length === 0) {
      tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">No hay solicitudes pendientes en esta categoría.</td></tr>`;
      return;
    }

    tbody.innerHTML = filtradas.map(s => `
      <tr>
        <td>
          <div class="fw-bold text-dark">${s.trabajador}</div>
          <div class="text-muted small">${s.puesto}</div>
        </td>
        <td class="fw-semibold text-primary">${s.concepto}</td>
        <td>
          <div class="small text-muted">Actual: <span class="text-decoration-line-through">${s.anterior}</span></div>
          <div class="small fw-bold text-dark">Solicitado: ${s.nuevo}</div>
        </td>
        <td class="text-muted small">${s.fecha}</td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" onclick="abrirRevision(${s.id})">Revisar</button>
        </td>
      </tr>
    `).join('');
  }

  function abrirRevision(id) {
    const s = solicitudesData.find(x => x.id === id);
    if (!s) return;
    document.getElementById('solId').value = s.id;
    document.getElementById('solWorker').textContent = `${s.trabajador} (${s.puesto})`;
    document.getElementById('solCampo').textContent = s.concepto;
    document.getElementById('solAnterior').textContent = s.anterior;
    document.getElementById('solNuevo').textContent = s.nuevo;
    document.getElementById('solMotivoTrabajador').textContent = s.motivo;

    const m = getModal('modalRevisarSolicitud');
    if (m) m.show();
  }

  function aprobarSolicitud() {
    const id = parseInt(document.getElementById('solId').value);
    const sol = solicitudesData.find(x => x.id === id);
    solicitudesData = solicitudesData.filter(x => x.id !== id);
    renderSolicitudes();
    const m = getModal('modalRevisarSolicitud');
    if (m) m.hide();
    if (sol) mostrarAlertaSol(`Se aprobó el cambio de "${sol.concepto}" para ${sol.trabajador}.`, 'success');
  }

  function abrirModalRechazarSol() {
    const m1 = getModal('modalRevisarSolicitud');
    if (m1) m1.hide();
    document.getElementById('rechazoObservacion').value = '';
    const m2 = getModal('modalRechazarSolicitud');
    if (m2) m2.show();
  }

  function confirmarRechazoSol() {
    const id = parseInt(document.getElementById('solId').value);
    const sol = solicitudesData.find(x => x.id === id);
    solicitudesData = solicitudesData.filter(x => x.id !== id);
    renderSolicitudes();
    const m2 = getModal('modalRechazarSolicitud');
    if (m2) m2.hide();
    if (sol) mostrarAlertaSol(`Se rechazó la solicitud de "${sol.concepto}" para ${sol.trabajador}.`, 'warning');
  }

  document.addEventListener('DOMContentLoaded', renderSolicitudes);
</script>
<?= $this->endSection() ?>