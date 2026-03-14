<?php
session_start();
if (empty($_SESSION['admin'])) { http_response_code(403); exit('Forbidden'); }

header('Content-Type: application/json');

$action   = $_POST['action']   ?? '';
$resource = $_POST['resource'] ?? '';

$paths = [
  'projects' => __DIR__ . '/../data/projects.json',
  'skills'   => __DIR__ . '/../data/skills.json',
  'certs'    => __DIR__ . '/../data/certs.json',
];

function readJson($path) {
  return json_decode(file_get_contents($path), true) ?? [];
}
function writeJson($path, $data) {
  file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
function genId($items) {
  if (empty($items)) return '1';
  return (string)(max(array_column($items, 'id')) + 1);
}

// ── PROJECTS ──────────────────────────────────────────────
if ($resource === 'projects') {
  $file = $paths['projects'];
  $items = readJson($file);

  if ($action === 'add' || $action === 'edit') {
    $tags = array_filter(array_map('trim', explode(',', $_POST['tags'] ?? '')));
    $entry = [
      'id'   => $action === 'edit' ? $_POST['id'] : genId($items),
      'abbr' => strtoupper(substr(trim($_POST['abbr'] ?? $_POST['name']), 0, 3)),
      'name' => trim($_POST['name']),
      'tags' => array_values($tags),
      'desc' => trim($_POST['desc']),
      'link' => trim($_POST['link'] ?? ''),
    ];
    if ($action === 'add') {
      $items[] = $entry;
    } else {
      foreach ($items as &$p) { if ($p['id'] === $entry['id']) { $p = $entry; break; } }
    }
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }

  if ($action === 'delete') {
    $id = $_POST['id'];
    $items = array_values(array_filter($items, fn($p) => $p['id'] !== $id));
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }
}

// ── SKILLS ────────────────────────────────────────────────
if ($resource === 'skills') {
  $file  = $paths['skills'];
  $items = readJson($file);

  if ($action === 'add_skill') {
    $cat   = trim($_POST['category']);
    $skill = trim($_POST['skill']);
    if ($cat && $skill) {
      if (!isset($items[$cat])) $items[$cat] = [];
      if (!in_array($skill, $items[$cat])) $items[$cat][] = $skill;
    }
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }

  if ($action === 'remove_skill') {
    $cat   = $_POST['category'];
    $skill = $_POST['skill'];
    if (isset($items[$cat])) {
      $items[$cat] = array_values(array_filter($items[$cat], fn($s) => $s !== $skill));
      if (empty($items[$cat])) unset($items[$cat]);
    }
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }

  if ($action === 'add_category') {
    $cat = trim($_POST['category']);
    if ($cat && !isset($items[$cat])) $items[$cat] = [];
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }

  if ($action === 'delete_category') {
    $cat = $_POST['category'];
    unset($items[$cat]);
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }
}

// ── CERTS ─────────────────────────────────────────────────
if ($resource === 'certs') {
  $file  = $paths['certs'];
  $items = readJson($file);

  if ($action === 'add' || $action === 'edit') {
    $entry = [
      'id'     => $action === 'edit' ? $_POST['id'] : genId($items),
      'issuer' => trim($_POST['issuer']),
      'name'   => trim($_POST['name']),
      'date'   => trim($_POST['date']),
      'link'   => trim($_POST['link'] ?? ''),
    ];
    if ($action === 'add') {
      $items[] = $entry;
    } else {
      foreach ($items as &$c) { if ($c['id'] === $entry['id']) { $c = $entry; break; } }
    }
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }

  if ($action === 'delete') {
    $id = $_POST['id'];
    $items = array_values(array_filter($items, fn($c) => $c['id'] !== $id));
    writeJson($file, $items);
    echo json_encode(['ok' => true]);
  }
}
