<?php $pageTitle = 'Projects'; require 'includes/header.php'; ?>

<section class="section">
  <div class="section-label">PROJECTS</div>
  <div class="section-title">All <span>Projects</span></div>

  <?php $projects = json_decode(file_get_contents('data/projects.json'), true) ?? []; ?>

  <div class="projects-grid">
    <?php foreach ($projects as $p): ?>
    <div class="project-card">
      <div class="project-thumb">
        <span class="thumb-label">#HIGHLIGHTED</span>
        <?= htmlspecialchars($p['abbr']) ?>
        <div class="wave"></div>
      </div>
      <div class="project-info">
        <div class="project-tags">
          <?php foreach ($p['tags'] as $t): ?>
          <span class="tag"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="project-name"><?= htmlspecialchars($p['name']) ?></div>
        <div class="project-desc"><?= htmlspecialchars($p['desc']) ?></div>
        <?php if (!empty($p['link'])): ?>
        <a href="<?= htmlspecialchars($p['link']) ?>" target="_blank" class="quick-link" style="display:inline-block;margin-top:0.6rem;font-size:0.68rem">view project ↗</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
