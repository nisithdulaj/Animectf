<?php include "includes/header.php"; ?>

<div class="page-container">
    <h2 class="neon-title">Admin Panel - All Flags</h2>
    
    <div class="story-panel">
        <p class="story">Administrator access granted. Here are all the flags and solutions for the CTF challenges.</p>
    </div>

    <div class="challenge-grid">
        <?php
        $challenges = [
            'lfi' => 'The Haunted Config (LFI)',
            'sqli' => 'Broken Login Portal (SQL Injection)', 
            'xss' => 'Mischievous Comment Board (XSS)',
            'cmdi' => 'The Silent Guardian (Command Injection)'
        ];

        $solutions = [
            'lfi' => 'Enter: lfi',
            'sqli' => 'Username: \' or \'1\'=\'1',
            'xss' => 'Comment: &lt;script&gt;alert(\'flag\')&lt;/script&gt;',
            'cmdi' => 'Command: ping localhost'
        ];

        foreach ($challenges as $key => $title) {
            $flagFile = __DIR__ . "/flags/flag_{$key}.txt";
            $flag = file_exists($flagFile) ? trim(file_get_contents($flagFile)) : "Flag not found";
            echo "<div class='challenge-card'>";
            echo "<h3>{$title}</h3>";
            echo "<div class='flag revealed' style='margin: 10px 0; font-size: 0.9rem;'>{$flag}</div>";
            echo "<div class='hint-panel'><strong>Solution:</strong> {$solutions[$key]}</div>";
            echo "</div>";
        }
        ?>
    </div>

    <div class="story-panel">
        <h3>Quick Test Links:</h3>
        <p><a href="/pages/lfi.php?page=lfi" class="highlight">Test LFI Challenge</a></p>
        <p><a href="/pages/sqli.php" class="highlight">Test SQL Injection Challenge</a></p>
        <p><a href="/pages/xss.php" class="highlight">Test XSS Challenge</a></p>
        <p><a href="/pages/cmdi.php" class="highlight">Test Command Injection Challenge</a></p>
    </div>
</div>

<?php include "includes/footer.php"; ?>