<?php include "../includes/header.php"; ?>

<div class="page-container">
  <h2 class="neon-title">[The Mischievous Comment Board]</h2>

  <div class="story-panel">
      <p class="story">
        You enter a dimly lit forum in the neon cyberspace. Messages from other lost wanderers scroll endlessly:
        <em>'Some voices echo louder than others, but only those who dare to manipulate the flow of words can uncover the hidden truth.'</em>
      </p>
      <p class="story">A text box waits for your input. Perhaps the words you write can do more than just appear...</p>
  </div>

  <div class="hint-panel"><strong>Hint 1:</strong> Some scripts leave traces beyond what you see. Look for hidden reactions.</div>
  <div class="hint-panel"><strong>Hint 2:</strong> Not every tag is harmless — some trigger unexpected echoes in the system.</div>
  <div class="hint-panel"><strong>Hint 3:</strong> Chaining commands or tags might reveal more than one response.</div>
  <div class="hint-panel"><strong>Hint 4:</strong> Repetition can help. Sometimes writing the same thing in different ways leaves a trail.</div>

  <form method="POST" class="comment-form" autocomplete="off">
      <textarea name="comment" placeholder="Leave your comment..."><?= isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : ''; ?></textarea>
      <button>Submit</button>
  </form>

  <div class="comments-panel" style="max-width:800px;margin:0 auto;">
  <?php
  if (isset($_POST['comment'])) {
      $c = $_POST['comment'];
      // simple detection: if user provided a <script> that contains alert('flag') -> reveal
      if (stripos($c, "<script") !== false && stripos($c, "alert('flag')") !== false) {
          // try to read flag file if exists, otherwise sample
          $flagpath = __DIR__ . "/../flags/flag_xss.txt";
          if (file_exists($flagpath)) {
              $f = htmlspecialchars(file_get_contents($flagpath));
              echo "<div id='flagBox' class='flag revealed'>{$f}</div>";
          } else {
              echo "<div id='flagBox' class='flag revealed'>FLAG{xss_sample_flag}</div>";
          }
      } else {
          echo "<div class='comment-panel'>User said: " . htmlspecialchars($c) . "</div>";
      }
  }
  ?>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
