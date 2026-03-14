<?php $pageTitle = 'Home'; require 'includes/header.php'; ?>

<section class="hero">
  <div class="hero-inner">

    <!-- LEFT: terminal -->
    <div class="hero-left">
      <div class="terminal">
        <div class="terminal-bar">
          <span class="dot red"></span>
          <span class="dot yellow"></span>
          <span class="dot green"></span>
          <span class="terminal-title">pranjal_profile.py — Python 3.11.x</span>
        </div>
        <div class="terminal-body">
          <div class="line"><span class="ln">1</span><span><span class="kw">import</span> <span class="fn">DataScientist</span></span></div>
          <div class="line"><span class="ln">2</span><span><span class="kw">from</span> <span class="param">skills</span> <span class="kw">import</span> <span class="punc">*</span></span></div>
          <div class="line"><span class="ln">3</span><span></span></div>
          <div class="line"><span class="ln">4</span><span><span class="cm"># Initialise subject</span></span></div>
          <div class="line"><span class="ln">5</span><span><span class="var">me</span> <span class="punc">=</span> <span class="fn">DataScientist</span><span class="punc">(</span></span></div>
          <div class="line"><span class="ln">6</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">name</span><span class="punc">=</span><span class="str">"Pranjal Manoj Patil"</span><span class="punc">,</span></span></div>
          <div class="line"><span class="ln">7</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">location</span><span class="punc">=</span><span class="str">"Pune, India"</span><span class="punc">,</span></span></div>
          <div class="line"><span class="ln">8</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">focus</span><span class="punc">=</span><span class="punc">[</span><span class="str">"AI"</span><span class="punc">,</span> <span class="str">"ML"</span><span class="punc">,</span> <span class="str">"Data Science"</span><span class="punc">],</span></span></div>
          <div class="line"><span class="ln">9</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">status</span><span class="punc">=</span><span class="str">"open_to_opportunities"</span></span></div>
          <div class="line"><span class="ln">10</span><span><span class="punc">)</span></span></div>
          <div class="line"><span class="ln">11</span><span></span></div>
          <div class="line"><span class="ln">12</span><span><span class="fn">print</span><span class="punc">(</span><span class="var">me</span><span class="punc">.</span><span class="fn">profile</span><span class="punc">())</span></span></div>
        </div>

        <div class="output-block">
          <div class="out-label">Out [12]:</div>
          <div class="hero-name">Pranjal<br><span>Patil.</span></div>
          <div class="hero-tagline">→ Data Science · AI · Machine Learning</div>
          <div class="hero-desc">
            BCA student passionate about Artificial Intelligence, Machine Learning, data-driven
            applications, and modern web development. I build AI tools, dashboards, and web
            platforms that combine creativity with technology.
          </div>
          <div class="hero-meta">
            <span>status: <span class="live">● available</span></span>
            <span>location: <span style="color:var(--yellow)">Pune, India</span></span>
          </div>
          <div class="hero-btns">
            <a href="projects.php" class="btn btn-primary">explore_projects()</a>
            <a href="contact.php"  class="btn btn-outline">contact.send()</a>
            <a href="https://github.com/pranjalpatil44" target="_blank" class="btn btn-ghost">github.open() ↗</a>
          </div>
          <div style="color:var(--muted);font-size:0.75rem;margin-top:1rem">&gt;&gt;&gt;</div>
        </div>
      </div>
    </div>

    <!-- RIGHT: panels -->
    <div class="hero-right">
      <!-- Profile Metrics -->
      <div class="panel">
        <div class="panel-header">
          <span>PROFILE_METRICS</span>
          <span>DATABASE</span>
        </div>
        <div class="panel-body">
          <div class="panel-row"><span class="key">cgpa</span><span class="val yellow">8.70 / 10</span></div>
          <div class="panel-row"><span class="key">projects</span><span class="val">3+ built</span></div>
          <div class="panel-row"><span class="key">certifications</span><span class="val">5+ earned</span></div>
          <div class="panel-row"><span class="key">primary_lang</span><span class="val blue">Python 🐍</span></div>
          <div class="panel-row"><span class="key">degree</span><span class="val">BCA (in progress)</span></div>
        </div>
      </div>

      <!-- Current Status -->
      <div class="panel">
        <div class="panel-header">
          <span>CURRENT_STATUS</span>
          <span class="live-dot">● LIVE</span>
        </div>
        <div class="panel-body">
          <div class="panel-row"><span class="key">availability</span><span class="val green">open</span></div>
          <div class="panel-row"><span class="key">mode</span><span class="val">internship / freelance</span></div>
        </div>
        <div style="padding:0.8rem 1rem;border-top:1px solid var(--border)">
          <a href="resume.php" target="_blank" class="btn btn-primary" style="width:100%;justify-content:center">▶ run resume.pdf</a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="panel">
        <div class="panel-header"><span>QUICK_LINKS</span></div>
        <div class="panel-body">
          <div class="panel-row">
            <span class="key">github</span>
            <a href="https://github.com/pranjalpatil44" target="_blank" class="quick-link">pranjalpatil44 ↗</a>
          </div>
          <div class="panel-row">
            <span class="key">linkedin</span>
            <a href="https://www.linkedin.com/in/pranjalpatil1805" target="_blank" class="quick-link">pranjalpatil1805 ↗</a>
          </div>
          <div class="panel-row">
            <span class="key">email</span>
            <a href="mailto:pranjalpatil11805@gmail.com" class="quick-link">pranjalpatil11805@gmail.com</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Featured Projects preview -->
<section class="section">
  <div style="font-family:var(--mono);font-size:0.72rem;color:var(--muted);margin-bottom:0.5rem">
    <span style="color:var(--yellow)">In [7]</span> — OUTPUT
  </div>
  <div class="section-title">Featured <span>Projects</span></div>

  <div class="projects-grid">
    <?php
    $all = json_decode(file_get_contents('data/projects.json'), true) ?? [];
    $projects = array_slice($all, 0, 3);
    foreach ($projects as $p): ?>
    <div class="project-card">
      <div class="project-thumb">
        <span class="thumb-label">#HIGHLIGHTED</span>
        <?= $p['abbr'] ?>
        <div class="wave"></div>
      </div>
      <div class="project-info">
        <div class="project-tags">
          <?php foreach ($p['tags'] as $t): ?>
          <span class="tag"><?= $t ?></span>
          <?php endforeach; ?>
        </div>
        <div class="project-name"><?= $p['name'] ?></div>
        <div class="project-desc"><?= $p['desc'] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="center">
    <a href="projects.php" class="btn btn-outline">view_all_projects() →</a>
  </div>
</section>

<!-- Core Stack preview -->
<section class="section" style="padding-top:0">
  <div class="section-label">cell [3]</div>
  <div class="section-title">Core <span>Stack</span></div>
  <div class="skills-tags" style="margin-top:1.5rem">
    <?php
    $allSkills = json_decode(file_get_contents('data/skills.json'), true) ?? [];
    $skills = array_merge(...array_values($allSkills));
    foreach ($skills as $s): ?>
    <span class="skill-tag"><?= $s ?></span>
    <?php endforeach; ?>
  </div>
  <div class="center" style="margin-top:1.5rem">
    <a href="skills.php" class="btn btn-outline">view_full_skills() →</a>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
