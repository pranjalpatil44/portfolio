<?php $pageTitle = 'Certifications'; require 'includes/header.php'; ?>

<section class="section">
  <div class="section-label">CERTIFICATIONS</div>
  <div class="section-title">Earned <span>Certs</span></div>

  <?php $certs = json_decode(file_get_contents('data/certs.json'), true) ?? []; ?>

  <div class="certs-grid">
    <?php foreach ($certs as $c): ?>
    <div class="cert-card">
      <div class="cert-issuer"><?= htmlspecialchars(strtoupper($c['issuer'])) ?></div>
      <div class="cert-name"><?= htmlspecialchars($c['name']) ?></div>
      <div class="cert-date"><?= htmlspecialchars($c['date']) ?></div>
      <?php if (!empty($c['link'])): ?>
      <a href="<?= htmlspecialchars($c['link']) ?>" target="_blank" class="quick-link" style="display:inline-block;margin-top:0.5rem;font-size:0.68rem">view credential ↗</a>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
