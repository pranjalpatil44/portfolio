<?php
session_start();
if (empty($_SESSION['admin'])) { header('Location: index.php'); exit; }
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin | <?= $pageTitle ?? 'Dashboard' ?></title>
  <link rel="stylesheet" href="assets/css/admin.css" />
</head>
<body class="admin-body">

<div class="admin-wrap">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <div class="sidebar-brand">
        <span class="bracket">[</span> Pranjal <span class="bracket">]</span>
      </div>
      <div class="sidebar-sub">~/admin $</div>
    </div>

    <nav class="sidebar-nav">
      <a href="dashboard.php" class="<?= $currentPage==='dashboard.php'?'active':'' ?>">
        <span class="nav-icon">▣</span> dashboard
      </a>
      <a href="projects.php" class="<?= $currentPage==='projects.php'?'active':'' ?>">
        <span class="nav-icon">◈</span> projects
      </a>
      <a href="skills.php" class="<?= $currentPage==='skills.php'?'active':'' ?>">
        <span class="nav-icon">◇</span> skills
      </a>
      <a href="certs.php" class="<?= $currentPage==='certs.php'?'active':'' ?>">
        <span class="nav-icon">◉</span> certs
      </a>
      <a href="settings.php" class="<?= $currentPage==='settings.php'?'active':'' ?>">
        <span class="nav-icon">⚙</span> settings
      </a>
    </nav>

    <div class="sidebar-footer">
      <a href="../index.php" target="_blank">↗ view portfolio</a>
      <a href="logout.php">⏻ logout</a>
    </div>
  </aside>

  <!-- Main content -->
  <main class="admin-main">
