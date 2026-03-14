<?php
$pageTitle = 'Projects';
require 'includes/layout.php';
$projects = json_decode(file_get_contents('../data/projects.json'), true) ?? [];
?>

<div class="admin-header">
  <div>
    <h1>projects</h1>
    <div class="sub"><?= count($projects) ?> total · manage your project showcase</div>
  </div>
  <button class="btn btn-primary" onclick="openModal('add')">+ add_project()</button>
</div>

<div id="alert-box"></div>

<!-- Project list -->
<div class="item-list" id="project-list">
  <?php foreach ($projects as $p): ?>
  <div class="item-row" id="row-<?= $p['id'] ?>">
    <div class="item-abbr"><?= htmlspecialchars($p['abbr']) ?></div>
    <div class="item-info">
      <div class="item-name"><?= htmlspecialchars($p['name']) ?></div>
      <div class="item-meta"><?= implode(' · ', $p['tags']) ?> — <?= htmlspecialchars(substr($p['desc'],0,80)) ?>...</div>
    </div>
    <div class="item-actions">
      <button class="btn-sm edit" onclick='editProject(<?= json_encode($p) ?>)'>edit</button>
      <button class="btn-sm danger" onclick="deleteProject('<?= $p['id'] ?>')">delete</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="project-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="terminal-bar" style="background:transparent;border:none;padding:0;flex:1">
        <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
        <span class="modal-title" id="modal-title" style="margin-left:0.8rem">project.add()</span>
      </div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <form id="project-form">
        <input type="hidden" id="proj-id" name="id" />
        <div class="form-row">
          <div class="field">
            <label class="field-label">project name <span class="req">*</span></label>
            <input type="text" id="proj-name" name="name" class="field-input" placeholder="AI Dashboard" required />
          </div>
          <div class="field">
            <label class="field-label">abbreviation (3 chars)</label>
            <input type="text" id="proj-abbr" name="abbr" class="field-input" placeholder="AI" maxlength="3" />
          </div>
        </div>
        <div class="field">
          <label class="field-label">tags <span class="req">*</span></label>
          <input type="text" id="proj-tags" name="tags" class="field-input" placeholder="Python, Streamlit, Pandas" required />
          <div class="field-hint">comma-separated</div>
        </div>
        <div class="field">
          <label class="field-label">description <span class="req">*</span></label>
          <textarea id="proj-desc" name="desc" class="field-textarea" placeholder="What does this project do?" required></textarea>
        </div>
        <div class="field">
          <label class="field-label">github / live link</label>
          <input type="url" id="proj-link" name="link" class="field-input" placeholder="https://github.com/..." />
        </div>
        <div style="display:flex;gap:0.8rem;justify-content:flex-end;margin-top:0.5rem">
          <button type="button" class="btn btn-outline" onclick="closeModal()">cancel</button>
          <button type="submit" class="btn btn-primary" id="modal-submit">save_project()</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let editMode = false;

function openModal(mode, data) {
  editMode = mode === 'edit';
  document.getElementById('modal-title').textContent = editMode ? 'project.edit()' : 'project.add()';
  document.getElementById('modal-submit').textContent = editMode ? 'update_project()' : 'save_project()';
  if (data) {
    document.getElementById('proj-id').value   = data.id;
    document.getElementById('proj-name').value = data.name;
    document.getElementById('proj-abbr').value = data.abbr;
    document.getElementById('proj-tags').value = data.tags.join(', ');
    document.getElementById('proj-desc').value = data.desc;
    document.getElementById('proj-link').value = data.link || '';
  } else {
    document.getElementById('project-form').reset();
  }
  document.getElementById('project-modal').classList.add('open');
}
function closeModal() { document.getElementById('project-modal').classList.remove('open'); }
function editProject(data) { openModal('edit', data); }

document.getElementById('project-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  fd.append('action', editMode ? 'edit' : 'add');
  fd.append('resource', 'projects');
  const res = await fetch('../api/admin.php', { method: 'POST', body: fd });
  const json = await res.json();
  if (json.ok) { showAlert('project.saved() → ✓ success', 'success'); closeModal(); setTimeout(()=>location.reload(), 800); }
  else showAlert('Error saving project', 'error');
});

async function deleteProject(id) {
  if (!confirm('delete this project?')) return;
  const fd = new FormData();
  fd.append('action', 'delete'); fd.append('resource', 'projects'); fd.append('id', id);
  const res = await fetch('../api/admin.php', { method: 'POST', body: fd });
  const json = await res.json();
  if (json.ok) { document.getElementById('row-' + id)?.remove(); showAlert('project.deleted() → ✓', 'success'); }
}

function showAlert(msg, type) {
  const box = document.getElementById('alert-box');
  box.innerHTML = `<div class="admin-alert admin-alert-${type}">${msg}</div>`;
  setTimeout(() => box.innerHTML = '', 3000);
}

document.getElementById('project-modal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>

<?php require 'includes/layout_end.php'; ?>
