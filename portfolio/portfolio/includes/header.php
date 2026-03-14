<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pranjal Patil | <?= $pageTitle ?? 'Portfolio' ?></title>
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>

<canvas id="particles"></canvas>

<nav>
  <a href="index.php" class="nav-logo">
    <span class="bracket">[</span> Pranjal <span class="bracket">]</span>
    <span class="path">~/portfolio $</span>
  </a>

  <ul class="nav-links">
    <li><a href="index.php"   <?= $page==='index.php'   ? 'class="active"':'' ?>>home</a></li>
    <li><a href="about.php"   <?= $page==='about.php'   ? 'class="active"':'' ?>>about</a></li>
    <li><a href="projects.php"<?= $page==='projects.php'? 'class="active"':'' ?>>projects</a></li>
    <li><a href="skills.php"  <?= $page==='skills.php'  ? 'class="active"':'' ?>>skills</a></li>
    <li><a href="certs.php"   <?= $page==='certs.php'   ? 'class="active"':'' ?>>certs</a></li>
    <li><a href="contact.php" <?= $page==='contact.php' ? 'class="active"':'' ?>>contact</a></li>
  </ul>

  <a href="admin/index.php" class="btn-resume" style="background:transparent;border:1px solid var(--border);color:var(--muted2);margin-right:0.5rem">⚙ admin</a>
  <a href="resume.php" target="_blank" class="btn-resume">▶ run resume.pdf</a>

  <div class="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<main>
