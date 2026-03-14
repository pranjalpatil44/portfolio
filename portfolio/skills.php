<?php $pageTitle = 'Skills'; require 'includes/header.php'; ?>

<section class="section">
  <div class="section-label">SKILLS</div>
  <div class="section-title">Core <span>Stack</span></div>

  <?php $categories = json_decode(file_get_contents('data/skills.json'), true) ?? []; ?>

  <?php foreach ($categories as $cat => $skills): ?>
  <div style="margin-top:2.5rem">
    <div class="terminal">
      <div class="terminal-bar">
        <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
        <span class="terminal-title"><?= htmlspecialchars(strtolower(str_replace(' ','_',$cat))) ?>.skills()</span>
      </div>
      <div class="terminal-body">
        <div class="line">
          <span class="ln">1</span>
          <span><span class="var"><?= htmlspecialchars(strtolower(str_replace([' ','/'],['-',''],$cat))) ?></span> <span class="punc">=</span> <span class="punc">[</span></span>
        </div>
        <div class="line">
          <span class="ln">2</span>
          <span>&nbsp;&nbsp;&nbsp;&nbsp;
            <?php foreach ($skills as $i => $s): ?>
            <span class="str">"<?= htmlspecialchars($s) ?>"</span><?= $i < count($skills)-1 ? '<span class="punc">, </span>' : '' ?>
            <?php endforeach; ?>
          </span>
        </div>
        <div class="line"><span class="ln">3</span><span><span class="punc">]</span></span></div>
      </div>
    </div>
    <div class="skills-tags" style="margin-top:0.8rem">
      <?php foreach ($skills as $s): ?>
      <span class="skill-tag"><?= htmlspecialchars($s) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
</section>

<?php require 'includes/footer.php'; ?>
