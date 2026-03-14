<?php
$pageTitle = 'Certifications';
require 'includes/layout.php';
$certs = json_decode(file_get_contents('../data/certs.json'), true) ?? [];
?>

<div class="admin-header">
  <div>
    <h1>certifications</h1>
    <div class="sub"><?= count($certs) ?> total · manage your credentials</div>
  </div>
  <button class="btn btn-primary" onclick="openModal('add')">+ add_cert()</button>
</div>

<div id="alert-box"></div>

<div class="item-list" id="cert-list">
  <?php foreach ($certs as $c): ?>
  <div class="item-row" id="row-<?= $c['id'] ?>">
    <div class="item-abbr" style="font-size:1rem">◉</div>
    <div class="item-info">
      <div class="item-name"><?= htmlspecialchars($c['name']) ?></div>
      <div class="item-meta"><?= htmlspecialchars($c['issuer']) ?> · <?= htmlspecialchars($c['date']) ?></div>
    </div>
    <div class="item-actions">
      <button class="btn-sm edit" onclick='editCert(<?= json_encode($c) ?>)'>edit</button>
      <button class="btn-sm danger" onclick="deleteCert('<?= $c['id'] ?>')">delete</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="cert-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="terminal-bar" style="background:transparent;border:none;padding:0;flex:1">
        <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
        <span class="modal-title" id="modal-title" style="margin-left:0.8rem">cert.add()</span>
      </div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <form id="cert-form">
        <input type="hidden" id="cert-id" name="id" />
        <div class="field">
          <label class="field-label">certificate name <span class="req">*</span></label>
          <input type="text" id="cert-name" name="name" class="field-input" placeholder="Machine Learning Specialization" required />
        </div>
        <div class="form-row">
          <div class="field">
            <label class="field-label">issuer <span class="req">*</span></label>
            <input type="text" id="cert-issuer" name="issuer" class="field-input" placeholder="Coursera" required />
          </div>
          <div class="field">
            <label class="field-label">year <span class="req">*</span></label>
            <input type="text" id="cert-date" name="date" class="field-input" placeholder="2024" required />
          </div>
        </div>
        <div class="field">
          <label class="field-label">credential link</label>
          <input type="url" id="cert-link" name="link" class="field-input" placeholder="https://coursera.org/verify/..." />
        </div>
        <div style="display:flex;gap:0.8rem;justify-content:flex-end;margin-top:0.5rem">
          <button type="button" class="btn btn-outline" onclick="closeModal()">cancel</button>
          <button type="submit" class="btn btn-primary" id="modal-submit">save_cert()</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let editMode = false;

function openModal(mode, data) {
  editMode = mode === 'edit';
  document.getElementById('modal-title').textContent = editMode ? 'cert.edit()' : 'cert.add()';
  document.getElementById('modal-submit').textContent = editMode ? 'update_cert()' : 'save_cert()';
  if (data) {
    document.getElementById('cert-id').value     = data.id;
    document.getElementById('cert-name').value   = data.name;
    document.getElementById('cert-issuer').value = data.issuer;
    document.getElementById('cert-date').value   = data.date;
    document.getElementById('cert-link').value   = data.link || '';
  } else {
    document.getElementById('cert-form').reset();
  }
  document.getElementById('cert-modal').classList.add('open');
}
function closeModal() { document.getElementById('cert-modal').classList.remove('open'); }
function editCert(data) { openModal('edit', data); }

document.getElementById('cert-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  fd.append('action', editMode ? 'edit' : 'add');
  fd.append('resource', 'certs');
  const res = await fetch('../api/admin.php', { method: 'POST', body: fd });
  const json = await res.json();
  if (json.ok) { showAlert('cert.saved() → ✓ success', 'success'); closeModal(); setTimeout(()=>location.reload(), 800); }
  else showAlert('Error saving cert', 'error');
});

async function deleteCert(id) {
  if (!confirm('delete this certification?')) return;
  const fd = new FormData();
  fd.append('action','delete'); fd.append('resource','certs'); fd.append('id', id);
  const res = await fetch('../api/admin.php', { method:'POST', body:fd });
  const json = await res.json();
  if (json.ok) { document.getElementById('row-' + id)?.remove(); showAlert('cert.deleted() → ✓', 'success'); }
}

function showAlert(msg, type) {
  const box = document.getElementById('alert-box');
  box.innerHTML = `<div class="admin-alert admin-alert-${type}">${msg}</div>`;
  setTimeout(() => box.innerHTML = '', 3000);
}

document.getElementById('cert-modal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>

<?php require 'includes/layout_end.php'; ?>
