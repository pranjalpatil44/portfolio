<?php
$pageTitle = 'Dashboard';
require 'includes/layout.php';

$projects = json_decode(file_get_contents('../data/projects.json'), true) ?? [];
$skills   = json_decode(file_get_contents('../data/skills.json'), true) ?? [];
$certs    = json_decode(file_get_contents('../data/certs.json'), true) ?? [];
$skillCount = array_sum(array_map('count', $skills));
?>

<div class="admin-header">
  <div>
    <h1>dashboard</h1>
    <div class="sub">Welcome back, Pranjal.</div>
  </div>
  <div style="font-size:0.72rem;color:var(--muted)"><?= date('D, d M Y') ?></div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon">◈</div>
    <div>
      <div class="stat-val"><?= count($projects) ?></div>
      <div class="stat-label">projects</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">◇</div>
    <div>
      <div class="stat-val"><?= $skillCount ?></div>
      <div class="stat-label">skills across <?= count($skills) ?> categories</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">◉</div>
    <div>
      <div class="stat-val"><?= count($certs) ?></div>
      <div class="stat-label">certifications</div>
    </div>
  </div>
</div>

<!-- Quick terminal -->
<div class="terminal">
  <div class="terminal-bar">
    <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
    <span class="terminal-title">admin.status()</span>
  </div>
  <div class="terminal-body">
    <div class="line"><span class="ln">1</span><span><span class="cm"># Portfolio CMS — all systems operational</span></span></div>
    <div class="line"><span class="ln">2</span><span><span class="var">status</span> <span class="punc">=</span> <span class="punc">{</span></span></div>
    <div class="line"><span class="ln">3</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="str">"projects"</span><span class="punc">:</span> <span class="val yellow"><?= count($projects) ?></span><span class="punc">,</span></span></div>
    <div class="line"><span class="ln">4</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="str">"skills"</span><span class="punc">:</span> <span class="val yellow"><?= $skillCount ?></span><span class="punc">,</span></span></div>
    <div class="line"><span class="ln">5</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="str">"certs"</span><span class="punc">:</span> <span class="val yellow"><?= count($certs) ?></span></span></div>
    <div class="line"><span class="ln">6</span><span><span class="punc">}</span></span></div>
  </div>
</div>

<!-- Quick links -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:1.5rem">
  <a href="projects.php" class="panel" style="text-decoration:none;padding:1rem;display:flex;align-items:center;gap:0.8rem;transition:border-color 0.2s" onmouseover="this.style.borderColor='var(--yellow)'" onmouseout="this.style.borderColor='var(--border)'">
    <span style="font-size:1.2rem">◈</span>
    <div>
      <div style="font-size:0.78rem;color:var(--text)">Manage Projects</div>
      <div style="font-size:0.65rem;color:var(--muted)">add / edit / delete</div>
    </div>
  </a>
  <a href="skills.php" class="panel" style="text-decoration:none;padding:1rem;display:flex;align-items:center;gap:0.8rem;transition:border-color 0.2s" onmouseover="this.style.borderColor='var(--yellow)'" onmouseout="this.style.borderColor='var(--border)'">
    <span style="font-size:1.2rem">◇</span>
    <div>
      <div style="font-size:0.78rem;color:var(--text)">Manage Skills</div>
      <div style="font-size:0.65rem;color:var(--muted)">add / remove / categorise</div>
    </div>
  </a>
  <a href="certs.php" class="panel" style="text-decoration:none;padding:1rem;display:flex;align-items:center;gap:0.8rem;transition:border-color 0.2s" onmouseover="this.style.borderColor='var(--yellow)'" onmouseout="this.style.borderColor='var(--border)'">
    <span style="font-size:1.2rem">◉</span>
    <div>
      <div style="font-size:0.78rem;color:var(--text)">Manage Certs</div>
      <div style="font-size:0.65rem;color:var(--muted)">add / edit / delete</div>
    </div>
  </a>
</div>

<?php require 'includes/layout_end.php'; ?>
