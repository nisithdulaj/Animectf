<?php include "../includes/header.php"; ?>

<div class="page-container">
  <h2 class="neon-title">[The Haunted Config]</h2>

  <div class="story-panel">
      <p class="story">
        You wander into a shadowy server corridor. Old terminals blink with ghostly light.  
        One screen displays fragmented logs, flickering lines of data:  
        <em>'The knowledge you seek lies hidden... explore the archives carefully, or you may awaken something you cannot contain.'</em>
      </p>

      <p class="story">
        A faint console asks for a filename. Perhaps typing the right name will reveal hidden truths.
      </p>
  </div>

  <div class="hint-panel"><strong>Hint 1:</strong> Echoes repeat where secrets sleep. A name the machine calls itself, folded or mirrored, may part the veil — listen to the path's reflection.</div>
  <div class="hint-panel"><strong>Hint 2:</strong> Files sometimes hide in plain sight. Look closely at directories you think you know.</div>
  <div class="hint-panel"><strong>Hint 3:</strong> Characters matter. Uppercase, lowercase, or reversed paths can all unlock something different.</div>
  <div class="hint-panel"><strong>Hint 4:</strong> Pay attention to the order of commands; even a small misstep can leave the secret hidden.</div>

  <form method="GET" class="access-form" autocomplete="off">
      <input type="text" name="page" placeholder="Enter file name " value="<?= isset($_GET['page']) ? htmlspecialchars($_GET['page']) : ''; ?>">
      <button>Access</button>
  </form>

  <?php
  // sanitize input: allow only alnum, -, _
  if (isset($_GET['page'])) {
      $page = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['page']);
      $target = __DIR__ . "/../flags/flag_{$page}.txt";
      if ($page !== '' && file_exists($target)) {
          $flagText = htmlspecialchars(file_get_contents($target));
          echo "<div id='flagBox' class='flag revealed'><span class='flag-inner' aria-live='polite'>{$flagText}</span></div>";
      } else {
          echo "<div class='warning'>The file remains elusive...</div>";
      }
  }
  ?>
</div>

<?php include "../includes/footer.php"; ?>
