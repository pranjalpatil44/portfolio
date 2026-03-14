<?php
$file = __DIR__ . '/assets/resume.pdf';

if (!file_exists($file)) {
  http_response_code(404);
  // Show a friendly page instead of a blank 404
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Resume Not Found</title>
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:2rem">
    <div style="text-align:center;font-family:var(--mono)">
      <div style="font-size:3rem;margin-bottom:1rem">📭</div>
      <div style="color:var(--yellow);font-size:1rem;margin-bottom:0.5rem">FileNotFoundError</div>
      <div style="color:var(--muted);font-size:0.8rem;margin-bottom:1.5rem">resume.pdf has not been uploaded yet.</div>
      <a href="index.php" style="color:var(--muted2);font-size:0.75rem;text-decoration:none">← back to portfolio</a>
    </div>
  </body>
  </html>
  <?php
  exit;
}

// Serve the PDF inline so it opens in the browser
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Pranjal_Patil_Resume.pdf"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: public, max-age=3600');
readfile($file);
exit;
