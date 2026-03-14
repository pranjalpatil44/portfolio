<?php
$pageTitle = 'Skills';
require 'includes/layout.php';
$skills = json_decode(file_get_contents('../data/skills.json'), true) ?? [];
?>

<div class="admin-header">
  <div>
    <h1>skills</h1>
    <div class="sub"><?= array_sum(array_map('count',$skills)) ?> skills across <?= count($skills) ?> categories</div>
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('cat-modal').classList.add('open')">+ add_category()</button>
</div>

<div id="alert-box"></div>

<!-- Add skill form (inline) -->
<div class="terminal" style="margin-bottom:1.5rem">
  <div class="terminal-bar">
    <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
    <span class="terminal-title">skills.add()</span>
  </div>
  <div class="terminal-body">
    <form id="add-skill-form" style="display:flex;gap:0.8rem;align-items:flex-end;flex-wrap:wrap">
      <div class="field" style="margin:0;flex:1;min-width:160px">
        <label class="field-label">category <span class="req">*</span></label>
        <select name="category" id="skill-cat" class="field-select" required>
          <?php foreach (array_keys($skills) as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="margin:0;flex:2;min-width:200px">
        <label class="field-label">skill name <span class="req">*</span></label>
        <input type="text" name="skill" id="skill-name" class="field-input" placeholder="e.g. PyTorch" required />
      </div>
      <button type="submit" class="btn btn-primary" style="flex-shrink:0">add_skill()</button>
    </form>
  </div>
</div>

<!-- Skills by category -->
<div id="skills-container">
  <?php foreach ($skills as $cat => $list): ?>
  <div class="skill-category" id="cat-<?= base64_encode($cat) ?>">
    <div class="skill-cat-header">
      <span class="skill-cat-name"><?= htmlspecialchars($cat) ?></span>
      <button class="btn-sm danger" onclick="deleteCategory('<?= htmlspecialchars(addslashes($cat)) ?>')">remove category</button>
    </div>
    <div class="skill-chips" id="chips-<?= base64_encode($cat) ?>">
      <?php foreach ($list as $skill): ?>
      <span class="skill-chip">
        <?= htmlspecialchars($skill) ?>
        <button onclick="removeSkill('<?= htmlspecialchars(addslashes($cat)) ?>','<?= htmlspecialchars(addslashes($skill)) ?>', this)" title="remove">✕</button>
      </span>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Add Category Modal -->
<div class="modal-overlay" id="cat-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="terminal-bar" style="background:transparent;border:none;padding:0;flex:1">
        <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
        <span class="modal-title" style="margin-left:0.8rem">category.add()</span>
      </div>
      <button class="modal-close" onclick="document.getElementById('cat-modal').classList.remove('open')">✕</button>
    </div>
    <div class="modal-body">
      <form id="cat-form">
        <div class="field">
          <label class="field-label">category name <span class="req">*</span></label>
          <input type="text" name="category" id="cat-name" class="field-input" placeholder="e.g. DevOps" required />
        </div>
        <div style="display:flex;gap:0.8rem;justify-content:flex-end">
          <button type="button" class="btn btn-outline" onclick="document.getElementById('cat-modal').classList.remove('open')">cancel</button>
          <button type="submit" class="btn btn-primary">create_category()</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function showAlert(msg, type) {
  const box = document.getElementById('alert-box');
  box.innerHTML = `<div class="admin-alert admin-alert-${type}">${msg}</div>`;
  setTimeout(() => box.innerHTML = '', 3000);
}

document.getElementById('add-skill-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  fd.append('action', 'add_skill'); fd.append('resource', 'skills');
  const res = await fetch('../api/admin.php', { method: 'POST', body: fd });
  const json = await res.json();
  if (json.ok) {
    const cat   = fd.get('category');
    const skill = fd.get('skill');
    const chips = document.getElementById('chips-' + btoa(unescape(encodeURIComponent(cat))).replace(/=/g,''));
    if (chips) {
      const chip = document.createElement('span');
      chip.className = 'skill-chip';
      chip.innerHTML = `${escHtml(skill)} <button onclick="removeSkill('${escJs(cat)}','${escJs(skill)}', this)" title="remove">✕</button>`;
      chips.appendChild(chip);
    }
    document.getElementById('skill-name').value = '';
    showAlert('skill.added() → ✓', 'success');
  }
});

async function removeSkill(cat, skill, btn) {
  const fd = new FormData();
  fd.append('action','remove_skill'); fd.append('resource','skills');
  fd.append('category', cat); fd.append('skill', skill);
  const res = await fetch('../api/admin.php', { method:'POST', body:fd });
  const json = await res.json();
  if (json.ok) { btn.closest('.skill-chip').remove(); showAlert('skill.removed() → ✓', 'success'); }
}

document.getElementById('cat-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData(this);
  fd.append('action','add_category'); fd.append('resource','skills');
  const res = await fetch('../api/admin.php', { method:'POST', body:fd });
  const json = await res.json();
  if (json.ok) { showAlert('category.created() → ✓', 'success'); setTimeout(()=>location.reload(), 800); }
});

async function deleteCategory(cat) {
  if (!confirm('Delete entire category "' + cat + '"?')) return;
  const fd = new FormData();
  fd.append('action','delete_category'); fd.append('resource','skills'); fd.append('category', cat);
  const res = await fetch('../api/admin.php', { method:'POST', body:fd });
  const json = await res.json();
  if (json.ok) {
    const el = document.getElementById('cat-' + btoa(unescape(encodeURIComponent(cat))).replace(/=/g,''));
    if (el) el.remove();
    showAlert('category.deleted() → ✓', 'success');
  }
}

// simple md5 for DOM IDs (matches PHP md5)
function md5(s) {
  // We use a data attribute approach instead — reload handles it
  return btoa(unescape(encodeURIComponent(s))).replace(/[^a-z0-9]/gi,'').substring(0,8);
}
function escHtml(s) { return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function escJs(s)   { return s.replace(/\\/g,'\\\\').replace(/'/g,"\\'"); }
</script>

<?php require 'includes/layout_end.php'; ?>
