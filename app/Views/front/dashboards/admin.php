<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Panel Ejecutivo • Administración<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.25rem 1.35rem;
    box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.05);
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.09);
  }

  .kpi-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  /* Selector interactivo de Fecha de Corte */
  .cutoff-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 12px;
    padding: 0.45rem 0.85rem;
    color: #ffffff;
  }

  .cutoff-date-input {
    background: transparent;
    border: none;
    color: #ffffff;
    font-weight: 700;
    font-size: 0.88rem;
    outline: none;
    cursor: pointer;
    color-scheme: dark;
  }

  /* Contenedor maestro escalable por pestañas */
  .admin-master-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
    overflow: hidden;
  }

  .workspace-tabs-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0 1.5rem;
    gap: 1rem;
  }

  .workspace-nav-tabs {
    display: flex;
    gap: 1.5rem;
    overflow-x: auto;
  }

  .workspace-tab-btn {
    background: transparent;
    border: none;
    border-bottom: 2.5px solid transparent;
    padding: 1rem 0.25rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    margin-bottom: -1px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
    transition: color 0.2s ease;
  }

  .workspace-tab-btn:hover {
    color: #0f172a;
  }

  .workspace-tab-btn.active {
    color: #0054a6;
    border-bottom-color: #0054a6;
  }

  .workspace-pane {
    display: none;
  }

  .workspace-pane.active {
    display: block;
    animation: fadeInPane 0.2s ease forwards;
  }

  @keyframes fadeInPane {
    from { opacity: 0; transform: translateY(3px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Tarjetas analíticas */
  .analytics-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.25rem;
    height: 100%;
  }

  /*baner mejorado */
  .audit-filter-bar {
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.9rem 1.5rem;
  }

  .audit-timeline-list {
    padding: 0.5rem 1.5rem;
  }

  .audit-timeline-item {
    position: relative;
    padding: 0.95rem 0 0.95rem 1.75rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
  }

  .audit-timeline-item:last-child {
    border-bottom: none;
  }

  
  .audit-timeline-item::before {
    content: "";
    position: absolute;
    left: 5px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e2e8f0;
  }

  .audit-timeline-item:first-child::before { top: 50%; }
  .audit-timeline-item:last-child::before { bottom: 50%; }

  .audit-node {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 2px #cbd5e1;
    z-index: 1;
  }
  .audit-node.validacion { background-color: #10b981; box-shadow: 0 0 0 2px #a7f3d0; }
  .audit-node.seguridad  { background-color: #0054a6; box-shadow: 0 0 0 2px #bfdbfe; }
  .audit-node.baja       { background-color: #ef4444; box-shadow: 0 0 0 2px #fecaca; }
  .audit-node.permisos   { background-color: #8b5cf6; box-shadow: 0 0 0 2px #ddd6fe; }

  .actor-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 0.18rem 0.65rem 0.18rem 0.25rem;
    font-size: 0.76rem;
    font-weight: 600;
    color: #334155;
  }

  .actor-initials {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #0f172a;
    color: #ffffff;
    font-size: 0.65rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Banner CIVIKA con Fecha de Corte -->
<div class="civika-hero-banner p-4 mb-4">
  <div class="row align-items-center g-3">
    <div class="col-md-8">
      <span class="badge civika-glass-pill rounded-pill px-3 py-1 mb-2">Indicadores Gerenciales • CIVIKA</span>
      <h2 class="h2 text-white fw-bold mb-1">Panel General Ejecutivo</h2>
      <p class="text-white-50 mb-0 small">Analiza el cumplimiento global por proyecto, distribución de plantilla y movimientos auditados del sistema.</p>
    </div>
    <div class="col-md-4 text-md-end">
      <div class="cutoff-date-pill" title="Selecciona una fecha para consultar el corte de indicadores">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /></svg>
        <span class="small text-white-50">Corte al:</span>
        <input type="date" class="cutoff-date-input" id="fechaCorteInput" value="<?= date('Y-m-d') ?>" onchange="actualizarCorteIndicadores()">
      </div>
    </div>
  </div>
</div>

<!-- 4 KPIs Ejecutivos Dinámicos -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <div class="text-muted small fw-semibold">Plantilla Activa</div>
          <div class="h1 fw-bold text-dark mb-0 mt-1" id="kpiActivos">128</div>
        </div>
        <span class="kpi-icon-box bg-primary-lt text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
        </span>
      </div>
      <div class="small text-success fw-medium" id="kpiActivosSub">+6 altas en el periodo seleccionado</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <div class="text-muted small fw-semibold">Tasa CIVIKA ID</div>
          <div class="h1 fw-bold text-dark mb-0 mt-1" id="kpiTasa">73.4%</div>
        </div>
        <span class="kpi-icon-box bg-success-lt text-success">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 4m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" /><path d="M9 10m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M15 8l2 0" /><path d="M15 12l2 0" /><path d="M7 16l10 0" /></svg>
        </span>
      </div>
      <div class="small text-muted" id="kpiTasaSub">94 de 128 expedientes al 100%</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <div class="text-muted small fw-semibold">Expedientes en Curso</div>
          <div class="h1 fw-bold text-dark mb-0 mt-1" id="kpiCurso">34</div>
        </div>
        <span class="kpi-icon-box bg-warning-lt text-warning">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7l0 5l3 3" /></svg>
        </span>
      </div>
      <div class="small text-muted" id="kpiCursoSub">8 Paso 1 • 14 Paso 2 • 12 Paso 3</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <div class="text-muted small fw-semibold">Bajas del Periodo</div>
          <div class="h1 fw-bold text-dark mb-0 mt-1" id="kpiBajas">4</div>
        </div>
        <span class="kpi-icon-box bg-danger-lt text-danger">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" /><path d="M22 22l-5 -5" /><path d="M17 22l5 -5" /></svg>
        </span>
      </div>
      <div class="small text-muted" id="kpiBajasSub">3 bajas temporales • 1 despido</div>
    </div>
  </div>
</div>

<!-- Contenedor escalabes por pestañas -->
<div class="admin-master-card">

  <div class="workspace-tabs-header">
    <div class="workspace-nav-tabs" role="tablist">
      <button type="button" class="workspace-tab-btn active" id="tabExecProyectos" onclick="switchExecTab('proyectos')">
        asignacion del proyecto
      </button>

      <button type="button" class="workspace-tab-btn" id="tabExecPlantilla" onclick="switchExecTab('plantilla')">
        Distribución por Puesto y Estatus
      </button>

      <button type="button" class="workspace-tab-btn" id="tabExecAuditoria" onclick="switchExecTab('auditoria')">
        Bitácora de Auditoría
      </button>
    </div>
  </div>

  <!-- PESTAÑA 1: registro al proyecto asignado -->
  <div class="workspace-pane active p-4" id="paneExecProyectos">
    <div class="row g-3" id="contenedorProyectosCorte">
      <!-- Renderizado dinámico según fecha de corte -->
    </div>
  </div>

  <!-- PESTAÑA 2: distribución por puesto y estatus -->
  <div class="workspace-pane p-4" id="paneExecPlantilla">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="analytics-box">
          <h4 class="fw-bold text-dark mb-3" style="font-size: 0.95rem;">Personal Activo por Puesto</h4>

          <div class="mb-3">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
              <span>OPERADOR</span>
              <span>84 trabajadores (65.6%)</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-primary" style="width: 65.6%;"></div>
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
              <span>SUPERVISOR DE SEGURIDAD</span>
              <span>26 trabajadores (20.3%)</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-info" style="width: 20.3%;"></div>
            </div>
          </div>

          <div class="mb-0">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
              <span>TÉCNICO ESPECIALISTA</span>
              <span>18 trabajadores (14.1%)</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-secondary" style="width: 14.1%;"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="analytics-box">
          <h4 class="fw-bold text-dark mb-3" style="font-size: 0.95rem;">Balance General de Estatus</h4>
          <div class="d-flex flex-column gap-2">
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center">
              <span class="d-inline-flex align-items-center gap-2 small fw-semibold">
                <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span> Activos en Operación
              </span>
              <span class="fw-bold text-dark">128</span>
            </div>
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center">
              <span class="d-inline-flex align-items-center gap-2 small fw-semibold">
                <span style="width:10px; height:10px; border-radius:50%; background:#f59e0b;"></span> Baja Temporal
              </span>
              <span class="fw-bold text-dark">9</span>
            </div>
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center">
              <span class="d-inline-flex align-items-center gap-2 small fw-semibold">
                <span style="width:10px; height:10px; border-radius:50%; background:#ef4444;"></span> Despedidos / Baja Definitiva
              </span>
              <span class="fw-bold text-dark">5</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- PESTAÑA 3: bitacora de auditoría -->
  <div class="workspace-pane" id="paneExecAuditoria">

    <!-- Barra de Filtros de la Bitácora -->
    <div class="audit-filter-bar">
      <div class="row g-2 align-items-center">
        <div class="col-md-5">
          <div class="input-icon">
            <span class="input-icon-addon">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
            </span>
            <input type="text" class="form-control form-control-sm" id="auditSearchInput" placeholder="Buscar por trabajador, responsable o acción..." oninput="resetAndRenderAudit()">
          </div>
        </div>

        <div class="col-sm-6 col-md-4">
          <select class="form-select form-select-sm" id="auditCategoryFilter" onchange="resetAndRenderAudit()">
            <option value="">Todas las categorías críticas</option>
            <option value="validacion">Validación Documental y Cambios</option>
            <option value="seguridad">Seguridad y Contraseñas</option>
            <option value="baja">Altas y Bajas Laborales</option>
            <option value="permisos">Permisos y Roles RBAC</option>
          </select>
        </div>

        <div class="col-sm-6 col-md-3 text-sm-end">
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltrosBitacora()">
            Limpiar filtros
          </button>
        </div>
      </div>
    </div>

    <!-- Lista Timeline Paginada-->
    <div class="audit-timeline-list" id="auditTimelineContainer">
    </div>

    <!-- Pie de Paginación-->
    <div class="px-4 py-2 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span class="text-muted small" id="auditPageInfo">Mostrando 1-4 de 8 eventos auditados</span>
      <div class="btn-group btn-group-sm">
        <button type="button" class="btn btn-outline-secondary" id="btnAuditPrev" onclick="cambiarPaginaAudit(-1)">Anterior</button>
        <button type="button" class="btn btn-outline-secondary" id="btnAuditNext" onclick="cambiarPaginaAudit(1)">Siguiente</button>
      </div>
    </div>

  </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // fecha de corte
  function actualizarCorteIndicadores() {
    const fechaVal = document.getElementById('fechaCorteInput').value;
    const hoy = '<?= date('Y-m-d') ?>';
    const esHistorico = fechaVal && fechaVal < hoy;

    if (esHistorico) {
      document.getElementById('kpiActivos').textContent = '121';
      document.getElementById('kpiActivosSub').textContent = 'Corte histórico al ' + fechaVal;
      document.getElementById('kpiTasa').textContent = '66.9%';
      document.getElementById('kpiTasaSub').textContent = '81 de 121 expedientes al 100%';
      document.getElementById('kpiCurso').textContent = '40';
      document.getElementById('kpiCursoSub').textContent = '12 Paso 1 • 17 Paso 2 • 11 Paso 3';
      document.getElementById('kpiBajas').textContent = '2';
      document.getElementById('kpiBajasSub').textContent = '2 bajas temporales al corte';
    } else {
      document.getElementById('kpiActivos').textContent = '128';
      document.getElementById('kpiActivosSub').textContent = '+6 altas registradas este mes';
      document.getElementById('kpiTasa').textContent = '73.4%';
      document.getElementById('kpiTasaSub').textContent = '94 de 128 expedientes al 100%';
      document.getElementById('kpiCurso').textContent = '34';
      document.getElementById('kpiCursoSub').textContent = '8 Paso 1 • 14 Paso 2 • 12 Paso 3';
      document.getElementById('kpiBajas').textContent = '4';
      document.getElementById('kpiBajasSub').textContent = '3 bajas temporales • 1 despido';
    }

    renderProyectosCorte(esHistorico);
  }

  function renderProyectosCorte(esHistorico) {
    const proyectos = esHistorico
      ? [
          { nombre: 'CEDIS HUAMANTLA', pct: 81, det: '40 de 49 trabajadores con CIVIKA ID validado', sub: '9 expedientes pendientes en Paso 3', color: 'success' },
          { nombre: 'PLANTA APIZACO', pct: 62, det: '29 de 47 trabajadores con CIVIKA ID validado', sub: '18 expedientes entre Paso 2 y Paso 3', color: 'primary' },
          { nombre: 'NAVE INDUSTRIAL SUR', pct: 48, det: '12 de 25 trabajadores con CIVIKA ID validado', sub: '13 ingresos en Paso 1 y 2', color: 'warning' }
        ]
      : [
          { nombre: 'CEDIS HUAMANTLA', pct: 88, det: '46 de 52 trabajadores con CIVIKA ID validado', sub: '6 expedientes pendientes en Paso 3', color: 'success' },
          { nombre: 'PLANTA APIZACO', pct: 69, det: '33 de 48 trabajadores con CIVIKA ID validado', sub: '15 expedientes entre Paso 2 y Paso 3', color: 'primary' },
          { nombre: 'NAVE INDUSTRIAL SUR', pct: 54, det: '15 de 28 trabajadores con CIVIKA ID validado', sub: '13 ingresos recientes en Paso 1 y 2', color: 'warning' }
        ];

    document.getElementById('contenedorProyectosCorte').innerHTML = proyectos.map(p => `
      <div class="col-md-4">
        <div class="analytics-box">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-dark">${p.nombre}</span>
            <span class="badge bg-${p.color}-lt text-${p.color} fw-bold">${p.pct}%</span>
          </div>
          <div class="text-muted small mb-3">${p.det}</div>
          <div class="progress mb-2" style="height: 8px;">
            <div class="progress-bar bg-${p.color}" style="width: ${p.pct}%;"></div>
          </div>
          <div class="small text-muted">${p.sub}</div>
        </div>
      </div>
    `).join('');
  }

  //  bitacora con filtros y paginación
  const eventosAuditoria = [
    {
      categoria: 'validacion',
      badge: 'Validación',
      badgeClass: 'bg-success-lt text-success',
      accion: 'Aprobó Identificación Oficial (INE) de Carlos Mendoza Ruiz',
      actor: 'Ana Morales (RH)',
      iniciales: 'AM',
      fecha: '30/11/2026 | 10:15 hrs'
    },
    {
      categoria: 'seguridad',
      badge: 'Seguridad',
      badgeClass: 'bg-primary-lt text-primary',
      accion: 'Generó contraseña temporal para mlopez@civika.com',
      actor: 'Admin Principal',
      iniciales: 'AD',
      fecha: '30/11/2026 | 09:40 hrs'
    },
    {
      categoria: 'baja',
      badge: 'Baja Laboral',
      badgeClass: 'bg-danger-lt text-danger',
      accion: 'Registró Baja Temporal de Jorge Luis Ramírez Díaz (Motivo: Fin de contrato)',
      actor: 'Admin Principal',
      iniciales: 'AD',
      fecha: '29/11/2026 | 17:20 hrs'
    },
    {
      categoria: 'permisos',
      badge: 'Permisos RBAC',
      badgeClass: 'bg-purple-lt text-purple',
      accion: 'Habilitó permiso de reemplazo documental para el rol Recursos Humanos',
      actor: 'Admin Principal',
      iniciales: 'AD',
      fecha: '29/11/2026 | 13:05 hrs'
    },
    {
      categoria: 'validacion',
      badge: 'Cambio Datos',
      badgeClass: 'bg-success-lt text-success',
      accion: 'Autorizó actualización de teléfono de emergencia de Carlos Mendoza Ruiz',
      actor: 'Ana Morales (RH)',
      iniciales: 'AM',
      fecha: '28/11/2026 | 16:50 hrs'
    },
    {
      categoria: 'baja',
      badge: 'Despido',
      badgeClass: 'bg-danger-lt text-danger',
      accion: 'Registró Despido y suspensión automática de cuenta de Luis Alberto Torres',
      actor: 'Admin Principal',
      iniciales: 'AD',
      fecha: '27/11/2026 | 11:30 hrs'
    }
  ];

  let auditCurrentPage = 1;
  const AUDIT_PAGE_SIZE = 4;

  function resetAndRenderAudit() {
    auditCurrentPage = 1;
    renderAuditoria();
  }

  function limpiarFiltrosBitacora() {
    document.getElementById('auditSearchInput').value = '';
    document.getElementById('auditCategoryFilter').value = '';
    resetAndRenderAudit();
  }

  function cambiarPaginaAudit(delta) {
    auditCurrentPage += delta;
    renderAuditoria();
  }

  function renderAuditoria() {
    const query = document.getElementById('auditSearchInput').value.toLowerCase().trim();
    const cat = document.getElementById('auditCategoryFilter').value;

    const filtrados = eventosAuditoria.filter(ev => {
      const matchText = ev.accion.toLowerCase().includes(query) || ev.actor.toLowerCase().includes(query);
      const matchCat = !cat || ev.categoria === cat;
      return matchText && matchCat;
    });

    const total = filtrados.length;
    const totalPages = Math.max(1, Math.ceil(total / AUDIT_PAGE_SIZE));
    if (auditCurrentPage > totalPages) auditCurrentPage = totalPages;
    if (auditCurrentPage < 1) auditCurrentPage = 1;

    const startIdx = (auditCurrentPage - 1) * AUDIT_PAGE_SIZE;
    const pageItems = filtrados.slice(startIdx, startIdx + AUDIT_PAGE_SIZE);

    const container = document.getElementById('auditTimelineContainer');
    if (pageItems.length === 0) {
      container.innerHTML = `<div class="py-4 text-center text-muted small">No se encontraron eventos auditados con los filtros actuales.</div>`;
    } else {
      container.innerHTML = pageItems.map(ev => `
       <div class="audit-timeline-item">
          <span class="audit-node ${ev.categoria}"></span>
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="badge ${ev.badgeClass}">${ev.badge}</span>
              <span class="fw-semibold text-dark small">${ev.accion}</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
              <span class="actor-pill">
                <span class="actor-initials">${ev.iniciales}</span>
                ${ev.actor}
              </span>
              <span class="text-muted small d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7l0 5l3 3" /></svg>
                ${ev.fecha}
              </span>
            </div>
          </div>
        </div>
      `).join('');
    }

    const fromNum = total === 0 ? 0 : startIdx + 1;
    const toNum = Math.min(startIdx + AUDIT_PAGE_SIZE, total);
    document.getElementById('auditPageInfo').textContent = `Mostrando ${fromNum}–${toNum} de ${total} eventos críticos`;
    document.getElementById('btnAuditPrev').disabled = auditCurrentPage <= 1;
    document.getElementById('btnAuditNext').disabled = auditCurrentPage >= totalPages;
  }

  function switchExecTab(tab) {
    const tabs = ['proyectos', 'plantilla', 'auditoria'];
    tabs.forEach(t => {
      const isSelected = t === tab;
      const btn = document.getElementById('tabExec' + t.charAt(0).toUpperCase() + t.slice(1));
      const pane = document.getElementById('paneExec' + t.charAt(0).toUpperCase() + t.slice(1));
      if (btn) btn.classList.toggle('active', isSelected);
      if (pane) pane.classList.toggle('active', isSelected);
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    actualizarCorteIndicadores();
    renderAuditoria();
  });
</script>
<?= $this->endSection() ?>