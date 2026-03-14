<?php
$pageTitle = 'Settings';
require 'includes/layout.php';

$assetsDir   = dirname(__DIR__) . '/assets/';
$resumePath  = $assetsDir . 'resume.pdf';
$avatarExts  = ['png','jpg','jpeg','webp'];
$avatarPath  = null;
foreach ($avatarExts as $ext) {
  if (file_exists($assetsDir . 'avatar.' . $ext)) {
    $avatarPath = $assetsDir . 'avatar.' . $ext;
    $avatarFile = 'avatar.' . $ext;
    break;
  }
}
$resumeExists = file_exists($resumePath);
$success = $error = '';

// ── RESUME UPLOAD ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['resume'])) {
  $f = $_FILES['resume'];
  if ($f['error'] !== UPLOAD_ERR_OK) {
    $error = 'UploadError: code ' . $f['error'];
  } elseif ($f['type'] !== 'application/pdf') {
    $error = 'TypeError: Only PDF files allowed.';
  } elseif ($f['size'] > 10 * 1024 * 1024) {
    $error = 'SizeError: Max 10MB.';
  } elseif (move_uploaded_file($f['tmp_name'], $resumePath)) {
    $success = 'resume.upload() → ✓ saved successfully';
    $resumeExists = true;
  } else {
    $error = 'IOError: Could not save. Check folder permissions on assets/.';
  }
}

// ── AVATAR UPLOAD ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
  $f    = $_FILES['avatar'];
  $mime = mime_content_type($f['tmp_name']);
  $allowed = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'];
  if ($f['error'] !== UPLOAD_ERR_OK) {
    $error = 'UploadError: code ' . $f['error'];
  } elseif (!isset($allowed[$mime])) {
    $error = 'TypeError: Only PNG, JPG, WEBP allowed.';
  } elseif ($f['size'] > 5 * 1024 * 1024) {
    $error = 'SizeError: Max 5MB.';
  } else {
    // Remove old avatar files
    foreach ($avatarExts as $ext) {
      $old = $assetsDir . 'avatar.' . $ext;
      if (file_exists($old)) unlink($old);
    }
    $newPath = $assetsDir . 'avatar.' . $allowed[$mime];
    if (move_uploaded_file($f['tmp_name'], $newPath)) {
      $success    = 'avatar.upload() → ✓ saved successfully';
      $avatarPath = $newPath;
      $avatarFile = 'avatar.' . $allowed[$mime];
    } else {
      $error = 'IOError: Could not save avatar. Check folder permissions on assets/.';
    }
  }
}

// ── DELETES ──
if (isset($_POST['delete_resume']) && $resumeExists) {
  unlink($resumePath); $resumeExists = false;
  $success = 'resume.delete() → ✓ removed';
}
if (isset($_POST['delete_avatar']) && $avatarPath) {
  unlink($avatarPath); $avatarPath = null;
  $success = 'avatar.delete() → ✓ removed';
}
?>

<div class="admin-header">
  <div>
    <h1>settings</h1>
    <div class="sub">manage resume and avatar</div>
  </div>
</div>

<?php if ($success): ?>
<div class="admin-alert admin-alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="admin-alert admin-alert-error"><?= $error ?></div>
<?php endif; ?>

<!-- ── AVATAR ── -->
<div class="terminal" style="margin-bottom:1.5rem">
  <div class="terminal-bar">
    <span class="dot"></span><span class="dot"></span><span class="dot"></span>
    <span class="terminal-title">avatar.manage()</span>
  </div>
  <div class="terminal-body">
    <div class="asset-status <?= $avatarPath ? 'exists' : 'missing' ?>">
      <?php if ($avatarPath): ?>
        <img src="../assets/<?= $avatarFile ?>" alt="avatar"
             style="width:56px;height:56px;border-radius:6px;object-fit:cover;border:1px solid var(--border);flex-shrink:0" />
      <?php else: ?>
        <div style="width:56px;height:56px;border-radius:6px;background:var(--bg3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0">👤</div>
      <?php endif; ?>
      <div>
        <div class="asset-status-title"><?= $avatarPath ? $avatarFile . ' — uploaded' : 'avatar — not found' ?></div>
        <div class="asset-status-sub">
          <?= $avatarPath ? round(filesize($avatarPath)/1024) . ' KB · last modified ' . date('d M Y, H:i', filemtime($avatarPath)) : 'No avatar uploaded yet.' ?>
        </div>
      </div>
      <?php if ($avatarPath): ?>
      <div style="margin-left:auto;flex-shrink:0">
        <form method="POST" onsubmit="return confirm('Delete avatar?')">
          <button type="submit" name="delete_avatar" class="btn-sm danger">delete</button>
        </form>
      </div>
      <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data" style="margin-top:1.2rem">
      <div class="upload-zone" id="avatar-zone">
        <input type="file" name="avatar" id="avatar-input" accept=".png,.jpg,.jpeg,.webp" style="display:none" />
        <div class="upload-icon">🖼️</div>
        <div class="upload-label">drag & drop your photo here</div>
        <div class="upload-sub">or</div>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('avatar-input').click()">browse file</button>
        <div class="upload-filename" id="avatar-filename" style="display:none"></div>
        <div class="upload-hint">PNG / JPG / WEBP · max 5MB · square image recommended</div>
      </div>
      <div style="margin-top:1rem;display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary" id="avatar-btn" disabled>▶ upload_avatar()</button>
      </div>
    </form>
  </div>
</div>

<!-- ── RESUME ── -->
<div class="terminal">
  <div class="terminal-bar">
    <span class="dot"></span><span class="dot"></span><span class="dot"></span>
    <span class="terminal-title">resume.manage()</span>
  </div>
  <div class="terminal-body">
    <div class="asset-status <?= $resumeExists ? 'exists' : 'missing' ?>">
      <div style="font-size:1.8rem;flex-shrink:0"><?= $resumeExists ? '📄' : '📭' ?></div>
      <div>
        <div class="asset-status-title"><?= $resumeExists ? 'resume.pdf — uploaded' : 'resume.pdf — not found' ?></div>
        <div class="asset-status-sub">
          <?= $resumeExists ? round(filesize($resumePath)/1024) . ' KB · last modified ' . date('d M Y, H:i', filemtime($resumePath)) : 'No resume uploaded yet.' ?>
        </div>
      </div>
      <?php if ($resumeExists): ?>
      <div style="margin-left:auto;display:flex;gap:0.6rem;flex-shrink:0">
        <a href="../resume.php" target="_blank" class="btn btn-outline" style="font-size:0.72rem">▶ preview</a>
        <form method="POST" onsubmit="return confirm('Delete resume.pdf?')">
          <button type="submit" name="delete_resume" class="btn-sm danger">delete</button>
        </form>
      </div>
      <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data" style="margin-top:1.2rem">
      <div class="upload-zone" id="resume-zone">
        <input type="file" name="resume" id="resume-input" accept=".pdf" style="display:none" />
        <div class="upload-icon">📁</div>
        <div class="upload-label">drag & drop your PDF here</div>
        <div class="upload-sub">or</div>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('resume-input').click()">browse file</button>
        <div class="upload-filename" id="resume-filename" style="display:none"></div>
        <div class="upload-hint">PDF only · max 10MB</div>
      </div>
      <div style="margin-top:1rem;display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary" id="resume-btn" disabled>▶ upload_resume()</button>
      </div>
    </form>
  </div>
</div>

<style>
.asset-status {
  display:flex; align-items:center; gap:1rem;
  padding:1rem 1.2rem; border-radius:6px;
  border:1px solid var(--border); background:var(--bg3);
}
.asset-status.exists  { border-color: rgba(76,175,80,0.3); }
.asset-status.missing { border-color: rgba(245,197,24,0.2); }
.asset-status-title { font-size:0.82rem; font-weight:600; color:var(--text); }
.asset-status-sub   { font-size:0.68rem; color:var(--muted); margin-top:0.2rem; }

.upload-zone {
  border:2px dashed var(--border); border-radius:8px;
  padding:2rem; text-align:center; cursor:pointer;
  background:var(--bg3); transition:border-color 0.2s, background 0.2s;
}
.upload-zone.dragover { border-color:var(--yellow); background:rgba(245,197,24,0.04); }
.upload-icon  { font-size:1.8rem; margin-bottom:0.6rem; }
.upload-label { font-size:0.82rem; color:var(--text); margin-bottom:0.3rem; }
.upload-sub   { font-size:0.68rem; color:var(--muted); margin-bottom:0.7rem; }
.upload-hint  { font-size:0.63rem; color:var(--muted); margin-top:0.7rem; }
.upload-filename {
  margin-top:0.7rem; font-size:0.72rem; color:var(--yellow);
  padding:0.25rem 0.7rem; background:rgba(245,197,24,0.08);
  border-radius:4px; display:inline-block;
}
</style>

<script>
function initUpload(zoneId, inputId, filenameId, btnId) {
  const zone = document.getElementById(zoneId);
  const input = document.getElementById(inputId);
  const fname = document.getElementById(filenameId);
  const btn   = document.getElementById(btnId);

  function setFile(file) {
    fname.textContent = '📄 ' + file.name + ' (' + Math.round(file.size/1024) + ' KB)';
    fname.style.display = 'inline-block';
    btn.disabled = false;
  }

  input.addEventListener('change', function() { if (this.files[0]) setFile(this.files[0]); });
  zone.addEventListener('click', function(e) { if (e.target.tagName !== 'BUTTON' && e.target !== input) input.click(); });
  zone.addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('dragover'); });
  zone.addEventListener('dragleave', function() { this.classList.remove('dragover'); });
  zone.addEventListener('drop', function(e) {
    e.preventDefault(); this.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) {
      const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
      setFile(file);
    }
  });
}

initUpload('avatar-zone', 'avatar-input', 'avatar-filename', 'avatar-btn');
initUpload('resume-zone', 'resume-input', 'resume-filename', 'resume-btn');
</script>

<?php require 'includes/layout_end.php'; ?>
