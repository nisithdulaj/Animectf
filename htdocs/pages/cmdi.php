<?php
session_start();
include "../includes/header.php";

$user_input = $_POST['ip'] ?? '';
$revealed = false;
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = $_POST['ip'] ?? '';
    $normalized = strtolower(trim($user_input));
    $normalized = preg_replace('/\s+/', ' ', $normalized);

    // detect ping to localhost / 127.0.0.1 (safe regex, no execution)
    $ping_regex = '/\bping\b[^;|&]*?(?:-c\s*\d+|-n\s*\d+)?[^;|&]*?(?:127\.0\.0\.1|localhost)\b/';
    if (preg_match($ping_regex, $normalized)) {
        $revealed = true;
        $_SESSION['silent_guardian_found'] = true;
    } else {
        $notice = 'The guardian remains silent. Try sending a machine command that targets the system (e.g. a ping to localhost).';
    }
}
?>

<div class="page-container">
  <h2 class="neon-title">[The Silent Guardian]</h2>

  <div class="story-panel">
      <p class="story">
        You step into a darkened chamber of neon lights. Screens flicker, showing lines of corrupted code.
        A digital guardian appears, its presence cold and unyielding:
        <em>'I exist in the network... I only stir when someone reaches out to me. Find the way, and I may reveal my secret.'</em>
      </p>
      <p class="story">A small terminal awaits your command. The air vibrates with possibility.</p>
  </div>

  <div class="hint-panel"><strong>Hint 1:</strong> The guardian does not respond to silence. It listens only when you send the right <em>signal</em>.</div>
  <div class="hint-panel"><strong>Hint 2:</strong> The guardian speaks in the language of the machine. Reach it with something the system will understand — a command.</div>
  <div class="hint-panel"><strong>Hint 3:</strong> Some commands don’t end where you think. They can be chained, linked, or extended to go further than expected.</div>
  <div class="hint-panel"><strong>Hint 4:</strong> Echoes leave trails. Try repeating your words in different ways to see what resonates with the guardian.</div>

  <form method="POST" class="terminal-form" autocomplete="off">
      <input type="text" name="ip" placeholder="Enter target address or command" value="<?= htmlspecialchars($user_input); ?>">
      <button>Send</button>
  </form>

  <?php if ($notice !== ''): ?>
      <div class="notice"><?= htmlspecialchars($notice); ?></div>
  <?php endif; ?>

  <?php if ($revealed): ?>
      <?php 
      $flagpath = __DIR__ . "/../flags/flag_cmdi.txt";
      if (file_exists($flagpath)) {
          $flag_content = htmlspecialchars(file_get_contents($flagpath));
          echo "<div id='flagBox' class='flag revealed'>{$flag_content}</div>";
      } else {
          echo "<div id='flagBox' class='flag revealed'>FLAG{cmdi_sample_flag}</div>";
      }
      ?>
  <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
