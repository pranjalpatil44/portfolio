<?php $pageTitle = 'About'; require 'includes/header.php'; ?>

<section class="section">
  <!-- terminal header -->
  <div class="terminal" style="margin-bottom:2rem">
    <div class="terminal-bar">
      <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
    </div>
    <div class="terminal-body">
      <div class="line">
        <span class="ln">1</span>
        <span><span class="var">pranjal</span><span class="punc">.</span><span class="fn">introduce</span><span class="punc">()</span> <span class="cm"># Get to know the human behind the models</span></span>
      </div>
    </div>
  </div>

  <div class="section-label">ABOUT</div>

  <div class="about-grid">
    <!-- Left column -->
    <div>
      <?php
      $avatarFile = null;
      foreach (['png','jpg','jpeg','webp'] as $ext) {
        if (file_exists("assets/avatar.$ext")) { $avatarFile = "assets/avatar.$ext"; break; }
      }
      ?>
      <?php if ($avatarFile): ?>
        <img src="<?= $avatarFile ?>" alt="Pranjal Patil"
             style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:6px;border:1px solid var(--border);display:block" />
      <?php else: ?>
        <div class="profile-avatar">P</div>
      <?php endif; ?>

      <div class="panel" style="margin-top:1rem">
        <div class="panel-header"><span>PROFILE_INFO()</span></div>
        <div class="panel-body">
          <div class="panel-row"><span class="key">name</span><span class="val">Pranjal Manoj Patil</span></div>
          <div class="panel-row"><span class="key">location</span><span class="val">Pune, India</span></div>
          <div class="panel-row"><span class="key">email</span><span class="val" style="font-size:0.65rem">pranjalpatil11805@gmail.com</span></div>
          <div class="panel-row"><span class="key">phone</span><span class="val">+91 9860107308</span></div>
          <div class="panel-row"><span class="key">degree</span><span class="val">BCA (in progress)</span></div>
          <div class="panel-row"><span class="key">cgpa</span><span class="val yellow">8.70 / 10</span></div>
          <div class="panel-row"><span class="key">status</span><span class="val green">● available</span></div>
        </div>
      </div>

      <div style="display:flex;flex-direction:column;gap:0.7rem;margin-top:1rem">
        <a href="resume.php" target="_blank" class="btn btn-primary">▶ resume.pdf</a>
        <a href="contact.php" class="btn btn-outline">hire_me() →</a>
        <div style="display:flex;gap:0.7rem">
          <a href="https://github.com/pranjalpatil44" target="_blank" class="btn btn-outline" style="flex:1;justify-content:center">github ↗</a>
          <a href="https://www.linkedin.com/in/pranjalpatil1805" target="_blank" class="btn btn-outline" style="flex:1;justify-content:center">linkedin ↗</a>
        </div>
      </div>
    </div>

    <!-- Right column -->
    <div>
      <h2 style="font-family:var(--sans);font-size:2.5rem;font-weight:900;color:#fff;line-height:1.1">
        Hello, I'm <span style="color:var(--yellow);font-style:italic">Pranjal.</span>
      </h2>
      <p style="color:var(--muted2);font-size:0.82rem;line-height:1.8;margin-top:1rem">
        BCA student passionate about Artificial Intelligence, Machine Learning, data-driven applications,
        and modern web development. I build AI tools, dashboards, and web platforms that combine creativity with technology.
      </p>
      <p style="color:var(--muted2);font-size:0.82rem;line-height:1.8;margin-top:0.8rem">
        I'm driven by the belief that every dataset has a story — and I want to be the one who tells it.
        Whether I'm training a model, building a dashboard, or deploying an AI tool, I bring both technical
        rigour and creative thinking to the table.
      </p>

      <!-- Education -->
      <div class="terminal" style="margin-top:1.5rem">
        <div class="terminal-bar">
          <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
          <span class="terminal-title">education.history()</span>
        </div>
        <div class="terminal-body">
          <div style="font-size:0.68rem;color:var(--yellow);margin-bottom:0.5rem">2023 → PRESENT</div>
          <div style="font-size:1rem;font-weight:600;color:var(--text)">Bachelor of Computer Applications (BCA)</div>
          <div style="font-size:0.75rem;color:var(--muted2);margin-top:0.3rem">Institute of Management and Entrepreneurship Development (IMED) · Pune, India</div>
          <div style="font-size:0.72rem;color:var(--muted);margin-top:0.3rem">
            Specialising in AI, ML, and Web Development · CGPA: <span style="color:var(--yellow)">8.70 / 10</span>
          </div>
        </div>
      </div>

      <!-- Interests -->
      <div style="margin-top:1.5rem">
        <div class="section-label">INTERESTS</div>
        <div class="interests-tags">
          <?php
          $interests = ['Neural Networks','Generative AI','Data Viz','Prediction Modelling','Web Development','Gaming','Open Source'];
          foreach ($interests as $i): ?>
          <span class="interest-tag"><?= $i ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Achievements -->
      <div class="terminal" style="margin-top:1.5rem">
        <div class="terminal-bar">
          <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
          <span class="terminal-title">achievements.summary()</span>
        </div>
        <div class="terminal-body">
          <div class="achievements-grid">
            <div class="achievement-card">
              <div class="achievement-icon">🏆</div>
              <div class="achievement-title">CGPA 8.70</div>
              <div class="achievement-desc">Consistent academic performer at BCA</div>
              <span class="achievement-badge badge-academic">academic</span>
            </div>
            <div class="achievement-card">
              <div class="achievement-icon">🤖</div>
              <div class="achievement-title">AI Builder</div>
              <div class="achievement-desc">End-to-end ML apps & dashboards</div>
              <span class="achievement-badge badge-projects">projects</span>
            </div>
            <div class="achievement-card">
              <div class="achievement-icon">📜</div>
              <div class="achievement-title">5+ Certs</div>
              <div class="achievement-desc">Oracle, Udemy and more</div>
              <span class="achievement-badge badge-learning">learning</span>
            </div>
            <div class="achievement-card">
              <div class="achievement-icon">🌐</div>
              <div class="achievement-title">Full Stack</div>
              <div class="achievement-desc">PHP, JS, Python web platforms</div>
              <span class="achievement-badge badge-web">web</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
