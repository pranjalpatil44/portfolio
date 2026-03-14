<?php
$pageTitle = 'Contact';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
  $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
  $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
  $message = htmlspecialchars(trim($_POST['message'] ?? ''));

  if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $to      = 'pranjalpatil11805@gmail.com';
    $headers = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
    $body    = "Name: $name\nEmail: $email\nSubject: $subject\n\n$message";
    if (mail($to, $subject ?: "Portfolio Contact from $name", $body, $headers)) {
      $success = 'message.sent() → ✓ I\'ll get back to you soon!';
    } else {
      $error = 'mail() failed — please email directly at pranjalpatil11805@gmail.com';
    }
  } else {
    $error = 'ValidationError: All fields required and email must be valid.';
  }
}

require 'includes/header.php';
?>

<section class="section">
  <div class="contact-center">
    <div class="section-label">CONTACT</div>
    <div class="section-title">Let's <span>Connect</span></div>

    <!-- Collab terminal -->
    <div class="collab-terminal">
      <div class="terminal">
        <div class="terminal-bar">
          <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
          <span class="terminal-title">In [∞]: COLLABORATION</span>
        </div>
        <div class="terminal-body">
          <div class="line"><span class="ln">1</span><span><span class="fn">collaboration</span><span class="punc">.</span><span class="fn">start</span><span class="punc">(</span></span></div>
          <div class="line"><span class="ln">2</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">with_pranjal</span><span class="punc">=</span><span class="kw">True</span><span class="punc">,</span></span></div>
          <div class="line"><span class="ln">3</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">type</span><span class="punc">=[</span><span class="str">"internship"</span><span class="punc">,</span> <span class="str">"project"</span><span class="punc">,</span> <span class="str">"hire"</span><span class="punc">],</span></span></div>
          <div class="line"><span class="ln">4</span><span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="param">expected_output</span><span class="punc">=</span><span class="str">"something amazing"</span></span></div>
          <div class="line"><span class="ln">5</span><span><span class="punc">)</span></span></div>
        </div>
      </div>
    </div>

    <!-- Contact form -->
    <div class="terminal" style="text-align:left;margin-top:2rem">
      <div class="terminal-bar">
        <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
        <span class="terminal-title">contact.send()</span>
      </div>
      <div class="terminal-body">
        <?php if ($success): ?>
        <div style="color:var(--green);font-size:0.82rem;padding:1rem 0"><?= $success ?></div>
        <?php elseif ($error): ?>
        <div style="color:#f44336;font-size:0.82rem;padding:0.5rem 0"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php" style="display:flex;flex-direction:column;gap:1rem">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div>
              <label style="font-size:0.68rem;color:var(--muted);display:block;margin-bottom:0.3rem">name <span style="color:var(--yellow)">*</span></label>
              <input type="text" name="name" required placeholder="your_name"
                style="width:100%;background:var(--bg3);border:1px solid var(--border);color:var(--text);padding:0.6rem 0.8rem;font-family:var(--mono);font-size:0.78rem;border-radius:3px;outline:none"
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
            </div>
            <div>
              <label style="font-size:0.68rem;color:var(--muted);display:block;margin-bottom:0.3rem">email <span style="color:var(--yellow)">*</span></label>
              <input type="email" name="email" required placeholder="you@example.com"
                style="width:100%;background:var(--bg3);border:1px solid var(--border);color:var(--text);padding:0.6rem 0.8rem;font-family:var(--mono);font-size:0.78rem;border-radius:3px;outline:none"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
            </div>
          </div>
          <div>
            <label style="font-size:0.68rem;color:var(--muted);display:block;margin-bottom:0.3rem">subject</label>
            <input type="text" name="subject" placeholder="subject_line"
              style="width:100%;background:var(--bg3);border:1px solid var(--border);color:var(--text);padding:0.6rem 0.8rem;font-family:var(--mono);font-size:0.78rem;border-radius:3px;outline:none"
              value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" />
          </div>
          <div>
            <label style="font-size:0.68rem;color:var(--muted);display:block;margin-bottom:0.3rem">message <span style="color:var(--yellow)">*</span></label>
            <textarea name="message" required rows="5" placeholder="# write your message here..."
              style="width:100%;background:var(--bg3);border:1px solid var(--border);color:var(--text);padding:0.6rem 0.8rem;font-family:var(--mono);font-size:0.78rem;border-radius:3px;outline:none;resize:vertical"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="align-self:flex-start">contact.send() →</button>
        </form>
      </div>
    </div>

    <div class="contact-btns">
      <a href="mailto:pranjalpatil11805@gmail.com" class="btn btn-outline">📧 email directly</a>
      <a href="https://www.linkedin.com/in/pranjalpatil1805" target="_blank" class="btn btn-outline">linkedin ↗</a>
      <a href="https://github.com/pranjalpatil44" target="_blank" class="btn btn-outline">github ↗</a>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
