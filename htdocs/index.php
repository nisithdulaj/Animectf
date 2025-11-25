<?php include "includes/header.php"; ?>

<div class="page-container">
        <p class="intro">
      Welcome to the neon-infused <span class="highlight">Anime CTF Platform</span>! 
      Your mission: explore the challenges below and capture all the flags.
    </p>

    <div class="challenge-grid">
      <!-- First Row -->
      <a href="/pages/lfi.php" class="challenge-card lfi-card">
        <div class="card-icon">📁</div>
        <h2>The Haunted Config</h2>
        <div class="card-description"></div>
        <div class="difficulty-badge easy">Easy</div>
        <div class="card-overlay">
          <span class="challenge-hint">Explore hidden files...</span>
        </div>
      </a>
      
      <a href="/pages/sqli.php" class="challenge-card sqli-card">
        <div class="card-icon">🔐</div>
        <h2>Broken Login Portal</h2>
        <div class="card-description"></div>
        <div class="difficulty-badge medium">Medium</div>
        <div class="card-overlay">
          <span class="challenge-hint">Bypass the authentication...</span>
        </div>
      </a>
      
      <!-- Second Row -->
      <a href="/pages/xss.php" class="challenge-card xss-card">
        <div class="card-icon">💬</div>
        <h2>Mischievous Comment Board</h2>
        <div class="card-description"></div>
        <div class="difficulty-badge medium">Medium</div>
        <div class="card-overlay">
          <span class="challenge-hint">Execute malicious scripts...</span>
        </div>
      </a>
      
      <a href="/pages/cmdi.php" class="challenge-card cmdi-card">
        <div class="card-icon">⚡</div>
        <h2>The Silent Guardian</h2>
        <div class="card-description"></div>
        <div class="difficulty-badge hard">Hard</div>
        <div class="card-overlay">
          <span class="challenge-hint">Execute system commands...</span>
        </div>
      </a>
    </div>

    <p class="intro">
      Defeat all challenges and claim your <span class="highlight">glory!</span>
    </p>
</div>

<?php include "includes/footer.php"; ?>
