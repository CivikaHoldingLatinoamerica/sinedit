<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Registro de Expediente CIVIKA ID<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
 
  .wizard-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    padding: 0.5rem 0;
  }

 
  .wizard-progress-track {
    position: absolute;
    top: 28px;
    left: 16.66%;
    right: 16.66%;
    height: 4px;
    background-color: #e2e8f0;
    border-radius: 4px;
    z-index: 1;
    overflow: hidden;
  }

  
  .wizard-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #10b981 0%, #0054a6 100%);
    transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .wizard-step-item {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 2;
    cursor: pointer;
  }

  .wizard-step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #cbd5e1;
    color: #64748b;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.45rem;
    transition: all 0.3s ease;
  }

  .wizard-step-item.active .wizard-step-circle {
    background: #0054a6;
    border-color: #0054a6;
    color: #ffffff;
    box-shadow: 0 0 0 5px rgba(0, 84, 166, 0.18);
  }

  .wizard-step-item.completed .wizard-step-circle {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
  }

  .wizard-step-label {
    font-size: 0.88rem;
    font-weight: 600;
    color: #64748b;
  }

  .wizard-step-item.active .wizard-step-label {
    color: #0f172a;
  }

  .wizard-step-item.completed .wizard-step-label {
    color: #059669;
  }

  @keyframes fadeStep {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .step-panel {
    display: none;
    animation: fadeStep 0.35s ease forwards;
  }

  .step-panel.active {
    display: block;
  }

  /* Tarjetas de carga de documentos */
  .upload-drop-card {
    border: 1.5px dashed #cbd5e1;
    border-radius: 14px;
    background: #f8fafc;
    height: 100%;
    transition: all 0.25s ease;
  }

  .upload-drop-card:not(.dc3-locked):hover {
    border-color: #0054a6;
    background: #f0f7ff;
  }

  /* Estado deshabilitado para DC3 no marcados */
  .dc3-locked {
    opacity: 0.48;
    background-color: #f1f5f9;
    border-color: #e2e8f0;
    pointer-events: none;
  }

  .dc3-unlocked {
    opacity: 1;
    background-color: #eff6ff;
    border-color: #0054a6;
    pointer-events: auto;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Banner Superior Estilo CIVIKA -->
<div class="civika-hero-banner p-4 mb-4">
  <div class="row align-items-center">
    <div class="col-md-8">
      <span class="badge civika-glass-pill rounded-pill px-3 py-1 mb-2">Expediente Digital</span>
      <h2 class="h2 text-white fw-bold mb-1">Registro de Expediente para CIVIKA ID</h2>
      <p class="text-white-50 mb-0 small">Completa cada etapa. Tu avance se guarda automáticamente para que puedas continuar en cualquier momento.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
      <span class="badge civika-glass-pill px-3 py-2" id="autoSaveBadge">
        Progreso sincronizado
      </span>
    </div>
  </div>
</div>

<!-- Barra de Pasos con Línea de Progreso -->
<div class="card card-civika mb-4">
  <div class="card-body py-3">
    <div class="wizard-steps mb-0">

      <!-- Línea continua que atraviesa los círculos -->
      <div class="wizard-progress-track">
        <div class="wizard-progress-fill" id="wizardProgressFill"></div>
      </div>

      <div class="wizard-step-item active" data-step="1" id="stepIndicator1">
        <div class="wizard-step-circle">1</div>
        <div class="wizard-step-label">Datos Iniciales</div>
      </div>
      <div class="wizard-step-item" data-step="2" id="stepIndicator2">
        <div class="wizard-step-circle">2</div>
        <div class="wizard-step-label">Datos de Credencial</div>
      </div>
      <div class="wizard-step-item" data-step="3" id="stepIndicator3">
        <div class="wizard-step-circle">3</div>
        <div class="wizard-step-label">Áreas y Documentos</div>
      </div>
    </div>
  </div>
</div>

<!-- Alerta de Validación Interna -->
<div class="alert alert-danger d-none mb-3" id="stepAlert" role="alert"></div>

<form action="#" method="post" enctype="multipart/form-data" id="wizardForm" novalidate>

  <!-- PASO 1: datos iniciales -->
  <div class="step-panel active" id="step1">
    <div class="card card-civika">
      <div class="card-header bg-white py-3">
        <h3 class="card-title text-primary fw-bold">Paso 1 de 3: Datos Iniciales y Adscripción</h3>
      </div>
      <div class="card-body p-4">

        <div class="hr-text hr-text-left text-muted fw-semibold mt-0 mb-3">Identificación del Trabajador</div>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label required">Apellido Paterno</label>
            <input type="text" class="form-control save-field step1-req" name="paterno" id="paterno">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Apellido Materno</label>
            <input type="text" class="form-control save-field step1-req" name="materno" id="materno">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Nombre(s)</label>
            <input type="text" class="form-control save-field step1-req" name="nombres" id="nombres">
          </div>
        </div>

        <!-- Fila 2: N. IMSS  -->
        <div class="row g-3 mb-4">
          <div class="col-md-5">
            <label class="form-label required">Número de Seguridad Social (N. IMSS)</label>
            <input type="text" class="form-control save-field step1-req" name="imss" id="imss" maxlength="11" placeholder="11 dígitos numéricos" style="max-width: 240px;">
            <small class="form-hint">Debe contener exactamente 11 caracteres numéricos.</small>
          </div>
          <div class="col-md-7">
            <label class="form-label required">Correo Electrónico</label>
            <input type="email" class="form-control save-field step1-req" name="email" id="email">
            <small class="form-hint">El documento credencial se enviará a este correo.</small>
          </div>
        </div>

        <!--Adscripción Laboral -->
        <div class="hr-text hr-text-left text-muted fw-semibold mt-2 mb-3">Adscripción Laboral</div>

        <!-- Fila 3: Empresa y Puesto de Trabajo-->
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label required">Empresa</label>
            <select class="form-select save-field step1-req" name="empresa" id="empresa">
              <option value="CIVIKA">CIVIKA</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Puesto de Trabajo</label>
            <select class="form-select save-field step1-req" name="puesto" id="puesto">
              <option value="">Selecciona un puesto...</option>
              <option value="SUPERVISOR DE SEGURIDAD">SUPERVISOR DE SEGURIDAD</option>
              <option value="OPERADOR">OPERADOR</option>
              <option value="TÉCNICO ESPECIALISTA">TÉCNICO ESPECIALISTA</option>
            </select>
          </div>
        </div>

      </div>
      <div class="card-footer bg-white py-3 d-flex justify-content-between">
        <a href="<?= base_url('dashboard/trabajador') ?>" class="btn btn-outline-secondary">Salir</a>
        <button type="button" class="btn btn-primary px-4" onclick="nextStep(1)">Guardar y Continuar</button>
      </div>
    </div>
  </div>

  <!-- PASO 2: datos de credencial  -->
  <div class="step-panel" id="step2">
    <div class="card card-civika">
      <div class="card-header bg-white py-3">
        <h3 class="card-title text-primary fw-bold">Paso 2 de 3: Información para Credencial de Identificación</h3>
      </div>
      <div class="card-body p-4">

        <!-- Fila 1-->
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label required">CURP</label>
            <input type="text" class="form-control save-field step2-req text-uppercase" name="curp" id="curp" maxlength="18">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Tipo de Sangre</label>
            <select class="form-select save-field step2-req" name="sangre" id="sangre">
              <option value="O+">O+</option>
              <option value="O-">O-</option>
              <option value="A+">A+</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B-">B-</option>
              <option value="AB+">AB+</option>
              <option value="AB-">AB-</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label required">Alergias</label>
            <input type="text" class="form-control save-field step2-req" name="alergias" id="alergias" value="NINGUNA">
          </div>
        </div>

        <!-- Fila 2 -->
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label required">Teléfono de Contacto Laboral</label>
            <input type="tel" class="form-control save-field step2-req" name="tel_laboral" id="tel_laboral" maxlength="10">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Teléfono de Contacto Personal / Emergencia</label>
            <input type="tel" class="form-control save-field step2-req" name="tel_personal" id="tel_personal" maxlength="10">
          </div>
        </div>

        <!-- Fila 3 -->
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label required">Nombre del Proyecto</label>
            <input type="text" class="form-control save-field step2-req" name="proyecto" id="proyecto">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Antigüedad en la Empresa</label>
            <input type="text" class="form-control save-field step2-req" name="antiguedad" id="antiguedad">
          </div>
          <div class="col-md-4">
            <label class="form-label required">Validación de Experiencia</label>
            <input type="text" class="form-control save-field step2-req" name="experiencia" id="experiencia">
          </div>
        </div>

      </div>
      <div class="card-footer bg-white py-3 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="goToStep(1)">Paso Anterior</button>
        <button type="button" class="btn btn-primary px-4" onclick="nextStep(2)">Guardar y Continuar</button>
      </div>
    </div>
  </div>

  <!-- PASO 3: Áreas de trabajo y carga de documentos -->
  <div class="step-panel" id="step3">
    <div class="card card-civika">
      <div class="card-header bg-white py-3">
        <h3 class="card-title text-primary fw-bold">Paso 3 de 3: Áreas de Trabajo y Documentación Comprobatoria</h3>
      </div>
      <div class="card-body p-4">

        <!-- 1. Documentos Base Obligatorios -->
        <h4 class="fw-bold mb-1">1. Documentos Base Obligatorios</h4>
        <p class="text-muted small mb-3">Archivos en formato PDF o JPG no mayores a 4 MB.</p>
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="upload-drop-card p-3 text-center">
              <label class="form-label fw-bold required">Alta IMSS</label>
              <input type="file" class="form-control form-control-sm" name="doc_imss" accept=".pdf,.jpg">
            </div>
          </div>
          <div class="col-md-4">
            <div class="upload-drop-card p-3 text-center">
              <label class="form-label fw-bold required">Certificado Médico</label>
              <input type="file" class="form-control form-control-sm" name="doc_medico" accept=".pdf,.jpg">
            </div>
          </div>
          <div class="col-md-4">
            <div class="upload-drop-card p-3 text-center">
              <label class="form-label fw-bold required">Identificación Oficial (INE)</label>
              <input type="file" class="form-control form-control-sm" name="doc_ine" accept=".pdf,.jpg">
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- 2. Selección de Áreas de Trabajo Específicas -->
        <h4 class="fw-bold mb-1">2. Áreas de Trabajo Específicas</h4>
        <p class="text-muted small mb-3">Marca las casillas correspondientes a tus actividades para habilitar la carga de su constancia DC3.</p>

        <?php
          $areas = [
            'dc3_alturas' => 'Alturas',
            'dc3_maniobras' => 'Maniobras e izajes',
            'dc3_electricos' => 'Eléctricos',
            'dc3_caliente' => 'Trabajos en caliente',
            'dc3_confinado' => 'Espacio Confinado',
            'dc3_excavaciones' => 'Excavaciones y trincheras',
            'dc3_maquinaria' => 'Maquinaria'
          ];
        ?>

        <div class="row g-2 mb-4">
          <?php foreach ($areas as $id => $label): ?>
          <div class="col-sm-6 col-md-3">
            <label class="form-selectgroup-item flex-fill">
              <input type="checkbox" class="form-selectgroup-input area-checkbox save-check" id="chk_<?= $id ?>" data-target="<?= $id ?>">
              <span class="form-selectgroup-label d-flex align-items-center p-2">
                <span class="me-2"><span class="form-selectgroup-check"></span></span>
                <span class="form-selectgroup-label-content fw-medium small"><?= $label ?></span>
              </span>
            </label>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- 3. Tarjetas DC3 -->
        <div class="row g-3 mb-4">
          <?php foreach ($areas as $id => $label): ?>
          <div class="col-md-4">
            <div class="upload-drop-card dc3-locked p-3 text-center" id="card_<?= $id ?>">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold small text-start">DC3 <?= $label ?></span>
                <span class="badge bg-secondary-lt" id="badge_<?= $id ?>">Bloqueado</span>
              </div>
              <input type="file" class="form-control form-control-sm" name="<?= $id ?>" id="input_<?= $id ?>" accept=".pdf,.jpg" disabled>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <hr class="my-4">

        <!-- 4. Fotografía y Otros Documentos -->
        <h4 class="fw-bold mb-3">3. Fotografía para Credencial y Documentos Adicionales</h4>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="upload-drop-card p-3 text-center">
              <label class="form-label fw-bold required">Fotografía a Color (PNG máx. 3 MB)</label>
              <input type="file" class="form-control form-control-sm" name="foto_credencial" accept=".png">
            </div>
          </div>
          <div class="col-md-6">
            <div class="upload-drop-card p-3 text-center">
              <label class="form-label fw-bold">Carga de Otros Documentos (Hasta 4 archivos)</label>
              <input type="file" class="form-control form-control-sm" name="otros_docs[]" accept=".pdf,.jpg" multiple>
            </div>
          </div>
        </div>

      </div>
      <div class="card-footer bg-white py-3 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="goToStep(2)">Paso Anterior</button>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-primary" onclick="guardarProgreso(true)">Guardar Avance</button>
          <button type="submit" class="btn btn-success px-4">Finalizar y Enviar</button>
        </div>
      </div>
    </div>
  </div>

</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const STORAGE_KEY = 'civika_expediente_draft_v2';
  let currentStep = 1;

  function goToStep(stepNumber) {
    currentStep = stepNumber;
    document.getElementById('stepAlert').classList.add('d-none');

    // Cambiar panel activo
    document.querySelectorAll('.step-panel').forEach(panel => panel.classList.remove('active'));
    document.getElementById('step' + stepNumber).classList.add('active');

    // Actualizar indicadores circulares
    document.querySelectorAll('.wizard-step-item').forEach(item => {
      const s = parseInt(item.getAttribute('data-step'));
      item.classList.remove('active', 'completed');
      if (s < stepNumber) item.classList.add('completed');
      if (s === stepNumber) item.classList.add('active');
    });

    // Actualizar barra horizontal que atraviesa los puntos (0%, 50%, 100%)
    const progressFill = document.getElementById('wizardProgressFill');
    if (progressFill) {
      const percentage = ((stepNumber - 1) / 2) * 100;
      progressFill.style.width = percentage + '%';
    }

    sincronizarBloqueoDC3();
    guardarProgreso(false);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function nextStep(stepFrom) {
    const reqFields = document.querySelectorAll('.step' + stepFrom + '-req');
    let valid = true;

    reqFields.forEach(field => {
      if (field.value.trim() === '') {
        field.classList.add('is-invalid');
        valid = false;
      } else {
        field.classList.remove('is-invalid');
      }
    });

    const alertBox = document.getElementById('stepAlert');
    if (!valid) {
      alertBox.textContent = 'Por favor completa todos los campos obligatorios marcados antes de continuar.';
      alertBox.classList.remove('d-none');
      return;
    }

    goToStep(stepFrom + 1);
  }

  // Habilitar / Deshabilitar carga de archivos DC3 según las casillas marcadas
  function sincronizarBloqueoDC3() {
    document.querySelectorAll('.area-checkbox').forEach(chk => {
      const targetId = chk.getAttribute('data-target');
      const card = document.getElementById('card_' + targetId);
      const fileInput = document.getElementById('input_' + targetId);
      const badge = document.getElementById('badge_' + targetId);

      if (!card || !fileInput) return;

      if (chk.checked) {
        card.classList.remove('dc3-locked');
        card.classList.add('dc3-unlocked');
        fileInput.removeAttribute('disabled');
        badge.className = 'badge bg-primary text-white';
        badge.textContent = 'Habilitado';
      } else {
        card.classList.add('dc3-locked');
        card.classList.remove('dc3-unlocked');
        fileInput.setAttribute('disabled', 'true');
        fileInput.value = '';
        badge.className = 'badge bg-secondary-lt';
        badge.textContent = 'Bloqueado';
      }
    });
  }

  function guardarProgreso(mostrarNotificacion) {
    const data = { step: currentStep, fields: {}, checks: {} };

    document.querySelectorAll('.save-field').forEach(el => {
      data.fields[el.id] = el.value;
    });

    document.querySelectorAll('.save-check').forEach(chk => {
      data.checks[chk.id] = chk.checked;
    });

    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));

    const badge = document.getElementById('autoSaveBadge');
    badge.textContent = mostrarNotificacion ? '✔ Borrador guardado' : 'Avance guardado • Paso ' + currentStep;
  }

  function restaurarProgreso() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) {
      sincronizarBloqueoDC3();
      return;
    }

    const data = JSON.parse(saved);
    if (data.fields) {
      Object.keys(data.fields).forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = data.fields[id];
      });
    }
    if (data.checks) {
      Object.keys(data.checks).forEach(id => {
        const chk = document.getElementById(id);
        if (chk) chk.checked = data.checks[id];
      });
    }
    if (data.step && data.step >= 1 && data.step <= 3) {
      goToStep(data.step);
    } else {
      sincronizarBloqueoDC3();
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    restaurarProgreso();

    document.querySelectorAll('.area-checkbox').forEach(chk => {
      chk.addEventListener('change', function() {
        sincronizarBloqueoDC3();
        guardarProgreso(false);
      });
    });

    document.querySelectorAll('.save-field').forEach(el => {
      el.addEventListener('change', () => guardarProgreso(false));
      el.addEventListener('input', () => {
        el.classList.remove('is-invalid');
        guardarProgreso(false);
      });
    });

    document.getElementById('wizardForm').addEventListener('submit', function(e) {
      e.preventDefault();
      localStorage.removeItem(STORAGE_KEY);
      alert('¡Expediente enviado a validación correctamente!');
      window.location.href = "<?= base_url('dashboard/trabajador') ?>";
    });
  });
</script>
<?= $this->endSection() ?>