<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Roles, Usuarios y Permisos<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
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
    transition: color 0.2s ease;
  }

  .workspace-tab-btn:hover {
    color: #0f172a;
  }

  .workspace-tab-btn.active {
    color: #0054a6;
    border-bottom-color: #0054a6;
  }

  /* Módulos de permisos RBAC */
  .perm-module-box {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #f8fafc;
    padding: 1.25rem;
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .perm-item-row {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.72rem 0.95rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    transition: border-color 0.15s ease;
  }

  .perm-item-row:hover {
    border-color: #cbd5e1;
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
    padding: 0.85rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
  }

  /* Modales Liquid Glass Mate */
  .modal-backdrop.show {
    background-color: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(4px);
  }

  .modal-glass-matte .modal-content {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.94) 0%, rgba(248, 250, 252, 0.90) 100%);
    backdrop-filter: blur(20px) saturate(145%);
    -webkit-backdrop-filter: blur(20px) saturate(145%);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.9);
    overflow: hidden;
  }

  .modal-glass-matte .modal-header.header-civika-blue {
    background: linear-gradient(135deg, rgba(0, 84, 166, 0.94) 0%, rgba(15, 23, 42, 0.94) 100%);
    color: #ffffff;
    border-bottom: none;
    padding: 1.15rem 1.5rem;
  }

  .modal-glass-matte .modal-body { padding: 1.5rem; }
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

<!-- Banner Hero CIVIKA -->
<div class="civika-hero-banner p-4 mb-4">
  <div class="row align-items-center g-3">
    <div class="col-md-8">
      <span class="badge civika-glass-pill rounded-pill px-3 py-1 mb-2">Seguridad y Gobernanza </span>
      <h2 class="h2 text-white fw-bold mb-1">Roles, Permisos y Cuentas de Usuario</h2>
      <p class="text-white-50 mb-0 small">Define los permisos operativos por rol y administra las credenciales de acceso del personal interno y operativo.</p>
    </div>
    <div class="col-md-4 text-md-end">
      <button type="button" class="btn btn-light text-primary fw-bold px-3" onclick="abrirModalNuevoRol()">
        Nuevo Rol
      </button>
    </div>
  </div>
</div>

<!-- Alerta de confirmación -->
<div class="alert alert-success alert-dismissible fade d-none mb-4" role="alert" id="rbacToastAlert">
  <span class="fw-semibold" id="rbacToastMessage">Cambios guardados correctamente.</span>
  <button type="button" class="btn-close" onclick="ocultarAlertaRbac()"></button>
</div>

<!-- Tarjeta Maestra -->
<div class="admin-master-card">

  <div class="workspace-tabs-header">
    <div class="workspace-nav-tabs" role="tablist">
      <button type="button" class="workspace-tab-btn active" id="btnTabMatriz" onclick="switchAccessTab('matriz')">
        Permisos por Rol
      </button>
      <button type="button" class="workspace-tab-btn" id="btnTabCuentas" onclick="switchAccessTab('cuentas')">
        Cuentas de Usuario y Contraseñas
      </button>
    </div>
  </div>

  <!-- pestaña 1: matriz de permisos por rol -->
  <div class="p-4" id="paneMatriz">
    
    <div class="row align-items-end g-3 mb-4 pb-3 border-bottom">
      <div class="col-md-5">
        <label class="form-label fw-bold text-dark">Rol a Configurar</label>
        <select class="form-select" id="selectRolConfig" onchange="cargarPermisosRol()">
          <option value="trabajador">Trabajador (Operativo / Campo)</option>
          <option value="rh">Recursos Humanos (RH)</option>
          <option value="supervisor">Supervisor de Proyecto (Consulta)</option>
        </select>
      </div>
      <div class="col-md-7 d-flex flex-wrap justify-content-md-end gap-2">
        <button type="button" class="btn btn-outline-secondary fw-semibold" onclick="restaurarDefaultsRol()">
          Restaurar Valores
        </button>
        <button type="button" class="btn btn-primary px-4 fw-semibold" onclick="guardarMatrizPermisos()">
          Guardar Permisos del Rol
        </button>
      </div>
    </div>

    <div class="row g-4" id="contenedorModulosPermisos">
      
    </div>

  </div>

  <!-- pestaña 2: cunetas y contraseñas-->
  <div class="d-none" id="paneCuentas">

    <!-- Barra de filtro rápido de usuarios -->
    <div class="p-3 bg-light border-bottom">
      <div class="row g-2 align-items-center">
        <div class="col-md-5">
          <input type="text" class="form-control form-control-sm" id="searchUserAccount" placeholder="Buscar por correo o nombre del titular..." oninput="renderCuentas()">
        </div>
        <div class="col-sm-6 col-md-3">
          <select class="form-select form-select-sm" id="filterUserRole" onchange="renderCuentas()">
            <option value="">Todos los roles</option>
            <option value="Trabajador">Trabajador</option>
            <option value="Recursos Humanos">Recursos Humanos</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Administrador">Administrador</option>
          </select>
        </div>
        <div class="col-sm-6 col-md-4 text-sm-end">
          <span class="text-muted small" id="countCuentasLabel">Mostrando 0 cuentas</span>
        </div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-civika mb-0">
        <thead>
          <tr>
            <th class="ps-4">Usuario / Correo</th>
            <th>Titular</th>
            <th>Rol Asignado</th>
            <th>Estado de Acceso</th>
            <th class="text-end pe-4">Operaciones</th>
          </tr>
        </thead>
        <tbody id="tbodyCuentasUsuarios"></tbody>
      </table>
    </div>
  </div>

</div>

<!-- MODAL 1: restablecer contraseña -->
<div class="modal fade modal-glass-matte" id="modalResetPassword" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Restablecer Contraseña de Usuario</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <div class="small text-muted">Cuenta seleccionada</div>
          <div class="fw-bold text-dark" id="resetUserLabel">usuario@civika.com</div>
        </div>
        <label class="form-label small fw-bold">Contraseña Temporal Generada</label>
        <div class="input-group mb-2">
          <input type="text" class="form-control fw-bold text-primary" id="modalTempPassInput" readonly>
          <button type="button" class="btn btn-outline-secondary" id="btnCopyTempPass" onclick="copiarPassModal()">Copiar</button>
        </div>
        <div class="small text-muted">Entrega esta clave al usuario; el sistema solicitará actualizarla en su próximo inicio de sesión.</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="regenerarPassModal()">Generar Otra</button>
      </div>
    </div>
  </div>
</div>

<!--modal 2: cambiar rol de usuario -->
<div class="modal fade modal-glass-matte" id="modalCambiarRolUsuario" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Asignar Rol de Acceso</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editRoleUserId">
        <div class="mb-3">
          <div class="small text-muted">Usuario</div>
          <div class="fw-bold text-dark" id="editRoleUserTitle">Nombre</div>
        </div>
        <div class="mb-1">
          <label class="form-label fw-bold required">Rol en Plataforma CIVIKA</label>
          <select class="form-select" id="selectNuevoRolUsuario">
            <option value="Trabajador">Trabajador</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Recursos Humanos">Recursos Humanos</option>
            <option value="Administrador">Administrador</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary px-4" onclick="guardarNuevoRolUsuario()">Actualizar Rol</button>
      </div>
    </div>
  </div>
</div>

<!-- modal 3: Crear nuevo rol -->
<div class="modal fade modal-glass-matte" id="modalNuevoRol" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header header-civika-blue">
        <h5 class="modal-title fw-bold">Registrar Nuevo Rol</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold required">Nombre del Rol</label>
          <input type="text" class="form-control" id="nuevoRolNombre" placeholder="Ej. Auditor Externo">
        </div>
        <div class="mb-1">
          <label class="form-label fw-bold">Plantilla Base de Permisos</label>
          <select class="form-select" id="nuevoRolBase">
            <option value="supervisor">Basado en Supervisor (Solo consulta)</option>
            <option value="trabajador">Basado en Trabajador</option>
            <option value="rh">Basado en Recursos Humanos</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary px-4" onclick="crearNuevoRol()">Crear Rol</button>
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

  function mostrarAlertaRbac(texto) {
    const alertEl = document.getElementById('rbacToastAlert');
    document.getElementById('rbacToastMessage').textContent = texto;
    alertEl.classList.remove('d-none');
    alertEl.classList.add('show');
  }

  function ocultarAlertaRbac() {
    const alertEl = document.getElementById('rbacToastAlert');
    alertEl.classList.remove('show');
    alertEl.classList.add('d-none');
  }

  // Matriz RBAC alineada a cat_modulo + cat_permiso + roles_permiso
  const permisosPorRol = {
    trabajador: {
      'Expediente y Datos Personales': [
        { clave: 'exp.crear', label: 'Capturar registro CIVIKA ID (3 pasos)', activo: true },
        { clave: 'exp.editar_datos', label: 'Solicitar modificación de datos personales', activo: true },
        { clave: 'exp.ver_credencial', label: 'Visualizar y descargar su CIVIKA ID', activo: true }
      ],
      'Gestión Documental': [
        { clave: 'doc.subir', label: 'Cargar documentos requeridos (INE, IMSS, Médico)', activo: true },
        { clave: 'doc.reemplazar', label: 'Reemplazar documentos rechazados', activo: true },
        { clave: 'doc.aprobar', label: 'Aprobar o rechazar documentos de otros', activo: false }
      ],
      'Administración': [
        { clave: 'adm.bajas', label: 'Registrar bajas o despidos', activo: false },
        { clave: 'adm.usuarios', label: 'Restablecer contraseñas y permisos', activo: false }
      ]
    },
    rh: {
      'Expediente y Datos Personales': [
        { clave: 'exp.crear', label: 'Registrar nuevos trabajadores', activo: true },
        { clave: 'exp.editar_datos', label: 'Autorizar cambios de datos personales', activo: true },
        { clave: 'exp.ver_credencial', label: 'Emitir y descargar credenciales CIVIKA ID', activo: true }
      ],
      'Gestión Documental': [
        { clave: 'doc.subir', label: 'Cargar documentos en nombre del trabajador', activo: true },
        { clave: 'doc.reemplazar', label: 'Autorizar reemplazo de documentos aprobados', activo: true },
        { clave: 'doc.aprobar', label: 'Validar, aprobar o rechazar documentos', activo: true }
      ],
      'Administración': [
        { clave: 'adm.bajas', label: 'Registrar bajas temporales o despidos', activo: true },
        { clave: 'adm.usuarios', label: 'Gestionar matriz de roles y permisos', activo: false }
      ]
    },
    supervisor: {
      'Expediente y Datos Personales': [
        { clave: 'exp.crear', label: 'Registrar nuevos trabajadores', activo: false },
        { clave: 'exp.editar_datos', label: 'Editar datos del personal', activo: false },
        { clave: 'exp.ver_credencial', label: 'Consultar estatus de credencial CIVIKA ID', activo: true }
      ],
      'Gestión Documental': [
        { clave: 'doc.subir', label: 'Cargar documentos', activo: false },
        { clave: 'doc.reemplazar', label: 'Reemplazar documentos', activo: false },
        { clave: 'doc.aprobar', label: 'Validar documentos', activo: false }
      ],
      'Administración': [
        { clave: 'adm.bajas', label: 'Registrar bajas laborales', activo: false },
        { clave: 'adm.usuarios', label: 'Gestionar usuarios y permisos', activo: false }
      ]
    }
  };

  let cuentasUsuarios = [
    { id: 1, usuario: 'cmendoza@civika.com', titular: 'Carlos Mendoza Ruiz', rol: 'Supervisor', activa: true },
    { id: 2, usuario: 'mlopez@civika.com', titular: 'María Fernanda López', rol: 'Trabajador', activa: true },
    { id: 3, usuario: 'rh.tlaxcala@civika.com', titular: 'Ana Patricia Morales', rol: 'Recursos Humanos', activa: true },
    { id: 4, usuario: 'admin@civika.com', titular: 'Administrador General', rol: 'Administrador', activa: true },
    { id: 5, usuario: 'ltorres@civika.com', titular: 'Luis Alberto Torres', rol: 'Trabajador', activa: false }
  ];

  function switchAccessTab(tab) {
    const isMatriz = tab === 'matriz';
    document.getElementById('btnTabMatriz').classList.toggle('active', isMatriz);
    document.getElementById('btnTabCuentas').classList.toggle('active', !isMatriz);
    document.getElementById('paneMatriz').classList.toggle('d-none', !isMatriz);
    document.getElementById('paneCuentas').classList.toggle('d-none', isMatriz);
  }

  function cargarPermisosRol() {
    const rol = document.getElementById('selectRolConfig').value;
    const modulos = permisosPorRol[rol];
    const container = document.getElementById('contenedorModulosPermisos');

    container.innerHTML = Object.keys(modulos).map(modNombre => {
      const todosActivos = modulos[modNombre].every(p => p.activo);
      const itemsHtml = modulos[modNombre].map((perm, idx) => `
        <div class="perm-item-row">
          <span class="small fw-medium text-dark">${perm.label}</span>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" ${perm.activo ? 'checked' : ''}
              onchange="togglePermiso('${rol}', '${modNombre}', ${idx}, this.checked)">
          </div>
        </div>
      `).join('');

      return `
        <div class="col-lg-4">
          <div class="perm-module-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="fw-bold text-primary mb-0" style="font-size: 0.95rem;">${modNombre}</h4>
              <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none small fw-semibold"
                onclick="toggleModuloCompleto('${rol}', '${modNombre}', ${!todosActivos})">
                ${todosActivos ? 'Desmarcar todo' : 'Marcar todo'}
              </button>
            </div>
            <div class="d-flex flex-column gap-2">
              ${itemsHtml}
            </div>
          </div>
        </div>
      `;
    }).join('');
  }

  function togglePermiso(rol, modulo, idx, checked) {
    permisosPorRol[rol][modulo][idx].activo = checked;
    cargarPermisosRol();
  }

  function toggleModuloCompleto(rol, modulo, estado) {
    permisosPorRol[rol][modulo].forEach(p => p.activo = estado);
    cargarPermisosRol();
  }

  function restaurarDefaultsRol() {
    cargarPermisosRol();
    mostrarAlertaRbac('Se recargó la configuración actual del rol.');
  }

  function guardarMatrizPermisos() {
    const rolText = document.getElementById('selectRolConfig').selectedOptions[0].text;
    mostrarAlertaRbac('Permisos guardados correctamente para el rol: ' + rolText);
  }

  function abrirModalNuevoRol() {
    document.getElementById('nuevoRolNombre').value = '';
    const m = getModal('modalNuevoRol');
    if (m) m.show();
  }

  function crearNuevoRol() {
    const nombre = document.getElementById('nuevoRolNombre').value.trim();
    const baseKey = document.getElementById('nuevoRolBase').value;
    if (!nombre) return;

    const slug = nombre.toLowerCase().replace(/[^a-z0-9]+/g, '_');
    permisosPorRol[slug] = JSON.parse(JSON.stringify(permisosPorRol[baseKey]));

    const select = document.getElementById('selectRolConfig');
    const opt = document.createElement('option');
    opt.value = slug;
    opt.textContent = nombre;
    select.appendChild(opt);
    select.value = slug;

    cargarPermisosRol();
    const m = getModal('modalNuevoRol');
    if (m) m.hide();
    mostrarAlertaRbac('Se creó el nuevo rol "' + nombre + '" y se cargó su matriz de permisos.');
  }

  // gestion de cuentas 
  function renderCuentas() {
    const q = document.getElementById('searchUserAccount').value.toLowerCase().trim();
    const rolFilter = document.getElementById('filterUserRole').value;

    const filtrados = cuentasUsuarios.filter(u => {
      const matchText = u.usuario.toLowerCase().includes(q) || u.titular.toLowerCase().includes(q);
      const matchRol = !rolFilter || u.rol === rolFilter;
      return matchText && matchRol;
    });

    document.getElementById('countCuentasLabel').textContent = `Mostrando ${filtrados.length} de ${cuentasUsuarios.length} cuentas`;

    const tbody = document.getElementById('tbodyCuentasUsuarios');
    tbody.innerHTML = filtrados.map(u => `
      <tr>
        <td class="ps-4 fw-semibold text-dark">${u.usuario}</td>
        <td>${u.titular}</td>
        <td><span class="badge bg-blue-lt text-blue">${u.rol}</span></td>
        <td>
          ${u.activa
            ? '<span class="badge bg-success-lt text-success">Habilitada</span>'
            : '<span class="badge bg-danger-lt text-danger">Suspendida</span>'}
        </td>
        <td class="text-end pe-4">
          <div class="d-inline-flex flex-wrap justify-content-end gap-1">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="abrirModalCambiarRol(${u.id})">
              Rol
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="abrirResetPass('${u.usuario}')">
              Restablecer Clave
            </button>
            <button type="button" class="btn btn-sm ${u.activa ? 'btn-outline-danger' : 'btn-outline-success'}" onclick="toggleEstadoCuenta(${u.id})">
              ${u.activa ? 'Bloquear' : 'Activar'}
            </button>
          </div>
        </td>
      </tr>
    `).join('');
  }

  function abrirModalCambiarRol(id) {
    const u = cuentasUsuarios.find(x => x.id === id);
    if (!u) return;
    document.getElementById('editRoleUserId').value = u.id;
    document.getElementById('editRoleUserTitle').textContent = `${u.titular} (${u.usuario})`;
    document.getElementById('selectNuevoRolUsuario').value = u.rol;

    const m = getModal('modalCambiarRolUsuario');
    if (m) m.show();
  }

  function guardarNuevoRolUsuario() {
    const id = parseInt(document.getElementById('editRoleUserId').value);
    const u = cuentasUsuarios.find(x => x.id === id);
    if (!u) return;
    u.rol = document.getElementById('selectNuevoRolUsuario').value;
    renderCuentas();
    const m = getModal('modalCambiarRolUsuario');
    if (m) m.hide();
    mostrarAlertaRbac(`Rol actualizado a "${u.rol}" para ${u.titular}.`);
  }

  function toggleEstadoCuenta(id) {
    const u = cuentasUsuarios.find(x => x.id === id);
    if (!u) return;
    u.activa = !u.activa;
    renderCuentas();
    mostrarAlertaRbac(`La cuenta ${u.usuario} ahora está ${u.activa ? 'Habilitada' : 'Suspendida'}.`);
  }

  function abrirResetPass(usuario) {
    document.getElementById('resetUserLabel').textContent = usuario;
    regenerarPassModal();
    const m = getModal('modalResetPassword');
    if (m) m.show();
  }

  function regenerarPassModal() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let pass = 'CIVIKA-';
    for (let i = 0; i < 6; i++) pass += chars.charAt(Math.floor(Math.random() * chars.length));
    document.getElementById('modalTempPassInput').value = pass;
    document.getElementById('btnCopyTempPass').textContent = 'Copiar';
  }

  function copiarPassModal() {
    const val = document.getElementById('modalTempPassInput').value;
    navigator.clipboard.writeText(val);
    document.getElementById('btnCopyTempPass').textContent = 'Copiado';
  }

  document.addEventListener('DOMContentLoaded', function() {
    cargarPermisosRol();
    renderCuentas();
  });
</script>
<?= $this->endSection() ?>