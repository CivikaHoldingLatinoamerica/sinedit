<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Perfil del Trabajador<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
  .unified-profile-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
    overflow: hidden;
  }

  .unified-left-pane {
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }

  @media (min-width: 992px) {
    .unified-left-pane {
      border-bottom: none;
      border-right: 1px solid #e2e8f0;
      min-height: 100%;
    }
  }

  .profile-circle-avatar {
    width: 104px;
    height: 104px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0054a6 0%, #0f172a 100%);
    border: 4px solid #ffffff;
    color: #ffffff;
    font-size: 2.1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 10px 22px -6px rgba(0, 84, 166, 0.28);
  }

  .profile-nav-pill {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 0.72rem 0.95rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background-color: #ffffff;
    color: #334155;
    font-weight: 600;
    font-size: 0.9rem;
    text-align: left;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .profile-nav-pill:hover {
    background-color: #eef2ff;
    border-color: #cbd5e1;
    color: #0054a6;
  }

  .profile-nav-pill.active {
    background: linear-gradient(135deg, #0054a6 0%, #003d7a 100%);
    border-color: #0054a6;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(0, 84, 166, 0.35);
  }

  .profile-nav-pill .pill-icon-dot {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(0, 84, 166, 0.1);
    color: #0054a6;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .profile-nav-pill.active .pill-icon-dot {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
  }

  @keyframes pulseOrange {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.75; }
  }

  .pending-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background-color: #f59e0b;
    display: inline-block;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.25);
    animation: pulseOrange 2.2s infinite ease-in-out;
  }

  .progress-banner-box {
    background: linear-gradient(135deg, #0054a6 0%, #0f172a 85%);
    color: #ffffff;
    border-radius: 14px;
    padding: 1.2rem 1.4rem;
  }

 
  .sub-tabs-bar {
    display: flex;
    gap: 0.5rem;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 0;
    margin-bottom: 1.25rem;
  }

  .sub-tab-btn {
    background: transparent;
    border: none;
    border-bottom: 2.5px solid transparent;
    padding: 0.65rem 1rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: -1px;
  }

  .sub-tab-btn:hover {
    color: #0f172a;
  }

  .sub-tab-btn.active {
    color: #0054a6;
    border-bottom-color: #0054a6;
  }

  .data-field-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    padding: 0.85rem 1rem;
    height: 100%;
  }

  
  .doc-status-row {
    border: 1px solid #e2e8f0;
    border-left-width: 4px;
    border-radius: 12px;
    background: #ffffff;
    padding: 0.95rem 1.15rem;
    transition: box-shadow 0.2s ease;
  }

  .doc-status-row:hover {
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
  }

  .doc-status-row.status-ok {
    border-left-color: #10b981;
  }

  .doc-status-row.status-pending {
    border-left-color: #f59e0b;
  }

  .doc-status-row.status-rejected {
    border-left-color: #ef4444;
    background-color: #fef2f2;
  }

  .status-pill-subtle {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
  }

  .status-pill-subtle.ok {
    background: #ecfdf5;
    color: #059669;
  }

  .status-pill-subtle.pending {
    background: #fffbeb;
    color: #d97706;
  }

  .status-pill-subtle.rejected {
    background: #fee2e2;
    color: #dc2626;
  }

  .status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
  }

  .status-dot.ok { background: #10b981; }
  .status-dot.pending { background: #f59e0b; }
  .status-dot.rejected { background: #ef4444; }

  .view-section,
  .sub-tab-pane {
    display: none;
  }

  .view-section.active,
  .sub-tab-pane.active {
    display: block;
    animation: fadeInView 0.25s ease forwards;
  }

  @keyframes fadeInView {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Contenedor derecho de cada documento con columnas fijas y separación amplia */
  .doc-right-controls {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex-shrink: 0;
  }

  /* Columna fija para que los estados queden perfectamente alineados en vertical */
  .doc-status-col {
    min-width: 175px;
    display: flex;
    justify-content: flex-end;
  }

  /* Botones de acción con exactamente el mismo ancho y alto */
  .btn-doc-action {
    width: 120px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.82rem;
    padding: 0;
  }

  @media (max-width: 576px) {
    .doc-right-controls {
      width: 100%;
      justify-content: space-between;
      margin-top: 0.5rem;
      padding-top: 0.5rem;
      border-top: 1px solid #f1f5f9;
    }
    .doc-status-col {
      min-width: auto;
      justify-content: flex-start;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="unified-profile-card">
  <div class="row g-0">

    
    <div class="col-lg-3 unified-left-pane p-4 d-flex flex-column justify-content-between">
      
      <div class="text-center">
        <div class="profile-circle-avatar mb-3" id="profileInitials">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" width="42" height="42" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
        </div>

        <h2 class="h3 fw-bold text-dark mb-1" id="sidebarFullName">Trabajador sin registro</h2>
        <div class="text-muted small mb-4" id="sidebarSubInfo">Completa tu expediente CIVIKA ID</div>

        <div class="d-flex flex-column gap-2 mb-4">
          <button type="button" class="profile-nav-pill active" id="btnNavPerfil" onclick="switchProfileSection('perfil')">
            <span class="d-flex align-items-center gap-2">
              <span class="pill-icon-dot">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="17" height="17" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
              </span>
              <span>Información Personal</span>
            </span>
          </button>

          <button type="button" class="profile-nav-pill" id="btnNavDocs" onclick="switchProfileSection('documentos')">
            <span class="d-flex align-items-center gap-2">
              <span class="pill-icon-dot">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="17" height="17" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /></svg>
              </span>
              <span>Mis Documentos</span>
            </span>
            <span class="pending-dot" id="pendingDocsDot" title="Tienes documentos pendientes por subir o validar"></span>
          </button>
        </div>
      </div>

      <div class="pt-3 border-top">
        <a href="<?= base_url('dashboard/expediente') ?>" class="btn btn-primary w-100 py-2 fw-semibold" id="mainActionBtn">
          Completar Registro Ahora
        </a>
      </div>

    </div>

   
    <div class="col-lg-9 p-4">

      <!-- Barra Superior de Estado y Progreso -->
      <div class="progress-banner-box mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h3 class="h4 text-white fw-bold mb-0">Estado de Registro CIVIKA ID</h3>
            <div class="text-white-50 small" id="expedienteStepText">Aún no has iniciado la captura de tu expediente</div>
          </div>
          <span class="badge civika-glass-pill px-3 py-1" id="expedienteStatusBadge">Pendiente</span>
        </div>
        <div class="progress mt-3" style="height: 8px; border-radius: 6px; background-color: rgba(255,255,255,0.18);">
          <div class="progress-bar bg-info" id="expedienteProgressBar" role="progressbar" style="width: 8%; transition: width 0.4s ease;"></div>
        </div>
      </div>

      <!-- SECCIÓN A: INFORMACIÓN PERSONAL CON PESTAÑAS HORIZONTALES SUPERIORES -->
      <div class="view-section active" id="section-perfil">
        
        <div class="sub-tabs-bar">
          <button type="button" class="sub-tab-btn active" id="subTabBtn1" onclick="switchSubTab(1)">
            Datos Personales
          </button>
          <button type="button" class="sub-tab-btn" id="subTabBtn2" onclick="switchSubTab(2)">
             Dependencia y Contacto
          </button>
        </div>

        <!-- Pestaña Horizontal 1: Datos Personales -->
        <div class="sub-tab-pane active" id="subTabPane1">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Nombre Completo</div>
                <div class="fw-semibold text-dark small" id="perfilNombre">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Correo Electrónico</div>
                <div class="fw-semibold text-dark small" id="perfilCorreo">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Número de Seguridad Social (N. IMSS)</div>
                <div class="fw-semibold text-dark small" id="perfilImss">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">CURP</div>
                <div class="fw-semibold text-dark small text-uppercase" id="perfilCurp">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Tipo de Sangre</div>
                <div class="fw-semibold text-dark small" id="perfilSangre">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Alergias</div>
                <div class="fw-semibold text-dark small" id="perfilAlergias">Sin capturar</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pestaña Horizontal 2: Dependencia y Contacto -->
        <div class="sub-tab-pane" id="subTabPane2">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Empresa</div>
                <div class="fw-semibold text-dark small" id="perfilEmpresa">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Puesto de Trabajo</div>
                <div class="fw-semibold text-dark small" id="perfilPuesto">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Proyecto Asignado</div>
                <div class="fw-semibold text-dark small" id="perfilProyecto">Sin capturar</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="data-field-box">
                <div class="text-muted small mb-1">Teléfono Emergencia / Personal</div>
                <div class="fw-semibold text-dark small" id="perfilTelPersonal">Sin capturar</div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- SECCIÓN B: DOCUMENTOS DEL EXPEDIENTE -->
      <div class="view-section" id="section-documentos">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
          <span class="fw-bold text-dark" style="font-size: 0.95rem;">Documentación del Expediente</span>
          <div class="d-flex align-items-center gap-3 small text-muted">
            <span class="d-inline-flex align-items-center gap-1"><span class="status-dot ok"></span> Validado</span>
            <span class="d-inline-flex align-items-center gap-1"><span class="status-dot pending"></span> Pendiente</span>
            <span class="d-inline-flex align-items-center gap-1"><span class="status-dot rejected"></span> Corregir</span>
          </div>
        </div>

        <div class="d-flex flex-column gap-3">

          <!-- Documento 1: Validado -->
          <div class="doc-status-row status-ok">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div class="flex-grow-1">
                <div class="fw-semibold text-dark" style="font-size: 0.92rem;">Identificación Oficial (INE)</div>
                <div class="text-muted small">Archivo verificado correctamente por Recursos Humanos</div>
              </div>
              <div class="doc-right-controls">
                <div class="doc-status-col">
                  <span class="status-pill-subtle ok">
                    <span class="status-dot ok"></span> Validado
                  </span>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-doc-action">Ver</button>
              </div>
            </div>
          </div>

          <!-- Documento 2: Pendiente -->
          <div class="doc-status-row status-pending">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div class="flex-grow-1">
                <div class="fw-semibold text-dark" style="font-size: 0.92rem;">Alta IMSS</div>
                <div class="text-muted small">Pendiente de carga o validación en plataforma</div>
              </div>
              <div class="doc-right-controls">
                <div class="doc-status-col">
                  <span class="status-pill-subtle pending">
                    <span class="status-dot pending"></span> Pendiente
                  </span>
                </div>
                <a href="<?= base_url('dashboard/expediente') ?>" class="btn btn-primary btn-doc-action">Subir</a>
              </div>
            </div>
          </div>

          <!-- Documento 3: Requiere Corrección -->
          <div class="doc-status-row status-rejected">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div class="flex-grow-1">
                <div class="fw-semibold text-dark" style="font-size: 0.92rem;">Certificado Médico</div>
                <div class="text-danger small fw-medium">Observación: El sello médico no es legible, sube el PDF nuevamente.</div>
              </div>
              <div class="doc-right-controls">
                <div class="doc-status-col">
                  <span class="status-pill-subtle rejected">
                    <span class="status-dot rejected"></span> Requiere corrección
                  </span>
                </div>
                <a href="<?= base_url('dashboard/expediente') ?>" class="btn btn-danger btn-doc-action">Reemplazar</a>
              </div>
            </div>
          </div>

        </div>
      </div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function switchProfileSection(section) {
    document.querySelectorAll('.view-section').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.profile-nav-pill').forEach(btn => btn.classList.remove('active'));

    if (section === 'perfil') {
      document.getElementById('section-perfil').classList.add('active');
      document.getElementById('btnNavPerfil').classList.add('active');
    } else {
      document.getElementById('section-documentos').classList.add('active');
      document.getElementById('btnNavDocs').classList.add('active');
    }
  }

  function switchSubTab(tabIndex) {
    document.querySelectorAll('.sub-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.sub-tab-pane').forEach(pane => pane.classList.remove('active'));

    document.getElementById('subTabBtn' + tabIndex).classList.add('active');
    document.getElementById('subTabPane' + tabIndex).classList.add('active');
  }

  document.addEventListener('DOMContentLoaded', function() {
    const STORAGE_KEY = 'civika_expediente_draft_v2';
    const savedRaw = localStorage.getItem(STORAGE_KEY);

    if (!savedRaw) return;

    try {
      const data = JSON.parse(savedRaw);
      const f = data.fields || {};
      const step = data.step || 1;

      const progressBar = document.getElementById('expedienteProgressBar');
      const stepText = document.getElementById('expedienteStepText');
      const statusBadge = document.getElementById('expedienteStatusBadge');
      const mainActionBtn = document.getElementById('mainActionBtn');

      let widthPct = 25;
      if (step === 2) widthPct = 60;
      if (step === 3) widthPct = 90;

      progressBar.style.width = widthPct + '%';
      stepText.textContent = 'Avance guardado en Paso ' + step + ' de 3';
      statusBadge.textContent = 'En Progreso';
      mainActionBtn.textContent = 'Continuar Registro (Paso ' + step + ')';

      const nombreCompleto = [f.nombres, f.paterno, f.materno].filter(Boolean).join(' ').trim();
      if (nombreCompleto) {
        document.getElementById('sidebarFullName').textContent = nombreCompleto;
        document.getElementById('perfilNombre').textContent = nombreCompleto;

        const parts = nombreCompleto.split(' ');
        const initials = (parts[0]?.[0] || '') + (parts[1]?.[0] || '');
        if (initials) {
          document.getElementById('profileInitials').textContent = initials.toUpperCase();
        }
      }

      if (f.puesto || f.empresa) {
        document.getElementById('sidebarSubInfo').textContent = [f.empresa, f.puesto].filter(Boolean).join(' • ');
      }

      if (f.email) document.getElementById('perfilCorreo').textContent = f.email;
      if (f.imss) document.getElementById('perfilImss').textContent = f.imss;
      if (f.curp) document.getElementById('perfilCurp').textContent = f.curp;
      if (f.empresa) document.getElementById('perfilEmpresa').textContent = f.empresa;
      if (f.puesto) document.getElementById('perfilPuesto').textContent = f.puesto;
      if (f.proyecto) document.getElementById('perfilProyecto').textContent = f.proyecto;
      if (f.sangre) document.getElementById('perfilSangre').textContent = f.sangre;
      if (f.alergias) document.getElementById('perfilAlergias').textContent = f.alergias;
      if (f.tel_personal) document.getElementById('perfilTelPersonal').textContent = f.tel_personal;

    } catch (e) {
      console.error('Error al leer progreso del expediente:', e);
    }
  });
</script>
<?= $this->endSection() ?>