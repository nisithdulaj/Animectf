<?php include "../includes/header.php"; ?>
<?php
session_start();
$login_notice = '';
$flag_revealed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $norm = strtolower(preg_replace('/\s+/', ' ', trim($username)));

    // detect classic SQLi payload patterns
    $payloads = [
        "' or '1'='1", "or 1=1", "' OR 1=1 --", "' OR '1'='1' --",
        "') OR ('a'='a", "1==1", "true || true", "admin'--", "admin' --",
        "admin'#", "admin' #", "' or 1=1--", "' or 1=1 --", "' or 1=1#",
        "' or 1=1 #", "admin' or '1'='1", "admin' or '1'='1'--", 
        "admin' or '1'='1' --", "admin'/*", "' union select"
    ];
    foreach ($payloads as $p) {
        if (strpos($norm, strtolower($p)) !== false) {
            $flag_revealed = true;
            $_SESSION['sqli_solved'] = true;
            break;
        }
    }
    if (!$flag_revealed) {
        $login_notice = 'Login failed!';
    }
}
?>

<div class="page-container">
  <h2 class="neon-title">[Broken Login Portal]</h2>

  <div class="story-panel">
      <p class="story">
        You find an old login portal. It seems fragile, almost begging for experimentation.
        Some gates are more trusting than they appear.
      </p>
      <p class="story">Perhaps typing the right pattern instead of real credentials could trick the system…</p>
  </div>

  <div class="hint-panel"><strong>Hint 1:</strong> Some gates read patterns, not truth. A subtle twist may work.</div>
  <div class="hint-panel"><strong>Hint 2:</strong> Look for symbols that change logic silently.</div>
  <div class="hint-panel"><strong>Hint 3:</strong> The wall of checks can be crossed with a clever statement.</div>
  <div class="hint-panel"><strong>Hint 4:</strong> The prize hides where the gate forgets to validate carefully.</div>

  <form method="POST" class="terminal-form" autocomplete="off">
      <input type="text" name="username" placeholder="Username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      <input type="text" name="password" placeholder="Password" value="">
      <button>Login</button>
  </form>

  <?php if ($login_notice !== ''): ?>
      <div class="notice"><?= htmlspecialchars($login_notice); ?></div>
  <?php endif; ?>

  <?php if ($flag_revealed): ?>
      <?php 
      $flagpath = __DIR__ . "/../flags/flag_sqli.txt";
      if (file_exists($flagpath)) {
          $flag_content = htmlspecialchars(file_get_contents($flagpath));
          echo "<div id='flagBox' class='flag revealed'>{$flag_content}</div>";
      } else {
          echo "<div id='flagBox' class='flag revealed'>FLAG{sqli_sample_flag}</div>";
      }
      ?>
  <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
