<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime CTF Platform</title>
    <style>
        /* ===============================
           IMPORT FONTS
        =============================== */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Share+Tech+Mono&display=swap');

        /* ===============================
           RESET & GLOBAL
        =============================== */
        * { margin:0; padding:0; box-sizing:border-box; }
        html, body { height:100%; font-family:'Share Tech Mono', monospace; background:#0b0b0b; color:#e0e0e0; }
        body { display:flex; flex-direction:column; min-height:100vh; }
        a { text-decoration:none; color:inherit; }

        /* ===============================
           HEADER (Professional & Creative)
        =============================== */
        header {
            position: relative;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 0;
            height: 80px;
            background: linear-gradient(135deg, 
                rgba(15, 23, 42, 0.95) 0%, 
                rgba(30, 41, 59, 0.95) 50%, 
                rgba(15, 23, 42, 0.95) 100%);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        /* subtle glow effect */
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(0, 255, 255, 0.03) 25%, 
                rgba(255, 0, 255, 0.02) 50%, 
                rgba(0, 255, 255, 0.03) 75%, 
                transparent 100%);
            animation: subtleGlow 8s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes subtleGlow { 
            0%, 100% { opacity: 0.3; } 
            50% { opacity: 0.7; } 
        }

    .header-inner { 
        position: relative; 
        z-index: 2; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        gap: 20px; 
        width: 100%; 
        max-width: 1200px; 
        padding: 0 24px; 
        box-sizing: border-box; 
    }

    /* make the header content clickable */
    .header-link { 
        display: flex; 
        align-items: center; 
        gap: 20px; 
        color: inherit; 
        text-decoration: none; 
        transition: all 0.3s ease;
        animation: slideInDown 0.6s ease-out;
    }
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .header-link:hover {
        transform: translateY(-1px);
    }
    .header-link:focus { 
        outline: 2px solid rgba(0,255,204,0.4); 
        outline-offset: 4px; 
        border-radius: 8px; 
    }

        /* brand block */
        .brand { 
            display: flex; 
            align-items: center; 
            gap: 16px; 
        }
        .logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0ea5e9, #8b5cf6, #f59e0b);
            box-shadow: 0 4px 12px rgba(0, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
            transition: all 0.3s ease;
            animation: logoFloat 3s ease-in-out infinite;
        }
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-2px); }
        }
        .logo:hover {
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 255, 255, 0.3);
            animation-play-state: paused;
        }
        .logo svg { 
            width: 28px; 
            height: 28px; 
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); 
        }

        /* Professional title styling */
        .site-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1.2;
            background: linear-gradient(135deg, #0ea5e9, #8b5cf6, #f59e0b);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            position: relative;
            letter-spacing: -0.025em;
            animation: gradientShift 4s ease-in-out infinite;
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .tagline {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.9rem;
            color: rgba(148, 163, 184, 0.8);
            margin-top: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-weight: 500;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Clean title container */
        .site-title-wrap {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        /* Remove old sparkles and pseudo elements */

        /* responsive tweaks */
        @media (max-width: 768px) {
            header { 
                height: 70px; 
                padding: 12px 0; 
            }
            .header-inner {
                padding: 0 16px;
            }
            .logo { 
                width: 40px; 
                height: 40px; 
            }
            .logo svg {
                width: 24px;
                height: 24px;
            }
            .site-title { 
                font-size: 1.75rem; 
            }
            .tagline { 
                font-size: 0.8rem; 
            }
        }

        /* ===============================
           PAGE CONTAINER
        =============================== */
        .page-container {
            flex:1;
            max-width:1100px;
            margin:50px auto;
            padding:40px;
            background-color: rgba(0,0,0,0.85);
            border-radius:16px;
            box-shadow:0 0 30px rgba(0,255,255,0.2);
            text-align:center;
            display:flex;
            flex-direction:column;
            gap:25px;
        }

        /* ===============================
           INTRO & HIGHLIGHT
        =============================== */
        .intro {
            font-size:1.3rem;
            line-height:1.6;
            margin-bottom:20px;
        }
        .highlight { color:#ff0; font-weight:bold; text-shadow:0 0 10px #ff0; }

        /* ===============================
           STORY PANEL
        =============================== */
        .story-panel {
            background: rgba(0,0,0,0.55);
            border: 2px solid #0ff;
            border-radius:12px;
            padding: 20px 25px;
            margin-bottom: 12px;
            box-shadow: 0 0 20px rgba(0,255,255,0.1);
        }
        .story {
            font-size:1.1rem;
            line-height:1.5;
            margin-bottom:15px;
        }

        /* ===============================
           HINT PANELS
        =============================== */
        .hint-panel {
            background: rgba(255,255,0,0.1);
            border: 1px solid #ff0;
            border-radius:8px;
            padding: 15px;
            margin-bottom: 10px;
            font-size:0.95rem;
            text-align:left;
        }

        /* ===============================
           FORMS
        =============================== */
        .access-form, .terminal-form, .comment-form {
            background: rgba(0,0,0,0.6);
            border: 2px solid #0ff;
            border-radius:10px;
            padding: 20px;
            margin: 20px 0;
        }
        .access-form input, .terminal-form input, .comment-form input, .comment-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: rgba(0,0,0,0.8);
            border: 1px solid #0ff;
            border-radius: 5px;
            color: #e0e0e0;
            font-family: 'Share Tech Mono', monospace;
            font-size: 1rem;
        }
        .comment-form textarea {
            min-height: 100px;
            resize: vertical;
        }
        .access-form button, .terminal-form button, .comment-form button {
            background: linear-gradient(45deg, #0ff, #00ffaa);
            border: none;
            border-radius: 5px;
            padding: 12px 25px;
            color: #000;
            font-weight: bold;
            font-family: 'Share Tech Mono', monospace;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .access-form button:hover, .terminal-form button:hover, .comment-form button:hover {
            box-shadow: 0 0 15px rgba(0,255,255,0.5);
            transform: translateY(-2px);
        }

        /* ===============================
           CHALLENGE GRID
        =============================== */
        .challenge-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 25px;
            margin: 40px 0;
            padding: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        .challenge-card {
            position: relative;
            background: linear-gradient(145deg, rgba(0,0,0,0.9), rgba(20,20,20,0.8));
            border: 2px solid transparent;
            border-radius: 16px;
            padding: 25px 20px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            overflow: hidden;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        .challenge-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .challenge-card:hover::before {
            opacity: 1;
        }
        .challenge-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,255,255,0.3);
        }
        
        /* Card Icons */
        .card-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 15px currentColor);
            transition: all 0.3s ease;
        }
        .challenge-card:hover .card-icon {
            transform: scale(1.2) rotateY(360deg);
            transition: transform 0.6s ease;
        }
        
        /* Card Titles */
        .challenge-card h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.3rem;
            margin: 10px 0;
            background: linear-gradient(45deg, #0ff, #f0f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }
        
        /* Card Descriptions */
        .card-description {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 15px;
            font-family: 'Share Tech Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Difficulty Badges */
        .difficulty-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-family: 'Share Tech Mono', monospace;
        }
        .difficulty-badge.easy {
            background: linear-gradient(45deg, #00ff88, #00cc66);
            color: #000;
            box-shadow: 0 0 15px rgba(0,255,136,0.5);
        }
        .difficulty-badge.medium {
            background: linear-gradient(45deg, #ffaa00, #ff8800);
            color: #000;
            box-shadow: 0 0 15px rgba(255,170,0,0.5);
        }
        .difficulty-badge.hard {
            background: linear-gradient(45deg, #ff3366, #cc0033);
            color: #fff;
            box-shadow: 0 0 15px rgba(255,51,102,0.5);
        }
        
        /* Card Overlays */
        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            padding: 15px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        .challenge-card:hover .card-overlay {
            transform: translateY(0);
        }
        .challenge-hint {
            color: #0ff;
            font-size: 0.8rem;
            font-style: italic;
            text-shadow: 0 0 10px #0ff;
        }
        
        /* Specific Card Colors */
        .lfi-card {
            border-image: linear-gradient(45deg, #ff6b6b, #ff8e8e) 1;
        }
        .lfi-card:hover {
            box-shadow: 0 20px 40px rgba(255,107,107,0.4);
        }
        .lfi-card .card-icon {
            color: #ff6b6b;
        }
        
        .sqli-card {
            border-image: linear-gradient(45deg, #4ecdc4, #6bcf7f) 1;
        }
        .sqli-card:hover {
            box-shadow: 0 20px 40px rgba(78,205,196,0.4);
        }
        .sqli-card .card-icon {
            color: #4ecdc4;
        }
        
        .xss-card {
            border-image: linear-gradient(45deg, #ffe66d, #ffb74d) 1;
        }
        .xss-card:hover {
            box-shadow: 0 20px 40px rgba(255,230,109,0.4);
        }
        .xss-card .card-icon {
            color: #ffe66d;
        }
        
        .cmdi-card {
            border-image: linear-gradient(45deg, #a8e6cf, #88d8a3) 1;
        }
        .cmdi-card:hover {
            box-shadow: 0 20px 40px rgba(168,230,207,0.4);
        }
        .cmdi-card .card-icon {
            color: #a8e6cf;
        }

        /* ===============================
           PROGRESS SECTION
        =============================== */
        .progress-section {
            background: linear-gradient(135deg, rgba(0,255,255,0.1), rgba(255,0,255,0.1));
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
            backdrop-filter: blur(10px);
        }
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .progress-header h3 {
            color: #0ff;
            font-family: 'Orbitron', sans-serif;
            margin: 0;
            font-size: 1.2rem;
            text-shadow: 0 0 10px #0ff;
        }
        .progress-stats {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Orbitron', sans-serif;
        }
        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff0;
            text-shadow: 0 0 15px #ff0;
        }
        .stat-label {
            font-size: 0.7rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .stat-divider {
            font-size: 1.5rem;
            color: #0ff;
            font-weight: bold;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: rgba(0,0,0,0.5);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #0ff, #ff0, #f0f, #0ff);
            background-size: 200% 100%;
            border-radius: 10px;
            width: 0%;
            transition: width 0.8s ease;
            animation: progressShimmer 2s ease-in-out infinite;
        }
        @keyframes progressShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Completed Challenge Styling */
        .challenge-card.completed {
            border-color: #00ff88 !important;
            background: linear-gradient(145deg, rgba(0,255,136,0.1), rgba(20,20,20,0.8));
        }
        .challenge-card.completed::after {
            content: '';
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            background: #00ff88;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .completed-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(45deg, #00ff88, #00cc66);
            color: #000;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 0.6rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 0 10px rgba(0,255,136,0.5);
        }

        /* ===============================
           FLAGS & RESULTS
        =============================== */
        .flag {
            background: linear-gradient(135deg, #0ff, #f0f);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            color: #000;
            font-weight: bold;
            font-size: 1.2rem;
            text-align: center;
            animation: glow 2s ease-in-out infinite alternate, slideInFlag 0.8s ease-out;
            box-shadow: 0 0 20px rgba(0,255,255,0.5);
        }
        .flag.revealed {
            animation: glow 2s ease-in-out infinite alternate, slideInFlag 0.8s ease-out, pulse 1s ease-in-out 0.8s;
        }
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(0,255,255,0.5); }
            to { box-shadow: 0 0 30px rgba(255,0,255,0.8); }
        }
        @keyframes slideInFlag {
            0% { 
                transform: translateY(-50px); 
                opacity: 0; 
                scale: 0.8;
            }
            50% {
                transform: translateY(-10px);
                scale: 1.1;
            }
            100% { 
                transform: translateY(0); 
                opacity: 1; 
                scale: 1;
            }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .warning {
            background: rgba(255,255,0,0.1);
            border: 1px solid #ff0;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            color: #ff0;
        }
        .notice {
            background: rgba(255,0,0,0.1);
            border: 1px solid #f00;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            color: #f00;
        }

        /* ===============================
           COMMENTS SECTION
        =============================== */
        .comments-panel {
            background: rgba(0,0,0,0.4);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .comment-panel {
            background: rgba(0,255,255,0.1);
            border-left: 3px solid #0ff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }

        /* ===============================
           FOOTER
        =============================== */
        footer {
            text-align: center;
            padding: 20px;
            background: rgba(0,0,0,0.9);
            border-top: 1px solid #0ff;
            margin-top: auto;
        }

        /* ===============================
           RESPONSIVE
        =============================== */
        @media (max-width: 768px) {
            .neon-title {
                font-size: 2rem;
            }
            .page-container {
                margin: 20px;
                padding: 20px;
            }
            .challenge-grid {
                grid-template-columns: 1fr;
                grid-template-rows: repeat(4, 1fr);
                gap: 20px;
                padding: 10px;
            }
            .congratulations-container {
                font-size: 0.8em !important;
            }
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Anime CTF loaded!");

            // Close modal
            const modal = document.getElementById('startupModal');
            if(modal){
                modal.style.display = 'flex';
                const closeBtn = modal.querySelector('.close');
                closeBtn.addEventListener('click', e => { e.preventDefault(); modal.style.display='none'; });
                modal.addEventListener('click', e => { if(e.target === modal) modal.style.display='none'; });
            }

            // Trigger confetti if flag exists
            const flag = document.getElementById('flagBox');
            if(flag) setTimeout(spawnConfetti, 200);
            
            // Update progress on home page
            updateProgress();
        });
        
        // Progress tracking function
        function updateProgress() {
            const progressFill = document.getElementById('progressFill');
            const solvedCount = document.getElementById('solvedCount');
            
            if (!progressFill || !solvedCount) return;
            
            // Check localStorage for solved challenges
            const solved = {
                lfi: localStorage.getItem('lfi_solved') === 'true',
                sqli: localStorage.getItem('sqli_solved') === 'true',
                xss: localStorage.getItem('xss_solved') === 'true',
                cmdi: localStorage.getItem('cmdi_solved') === 'true'
            };
            
            const totalSolved = Object.values(solved).filter(Boolean).length;
            const percentage = (totalSolved / 4) * 100;
            
            solvedCount.textContent = totalSolved;
            progressFill.style.width = percentage + '%';
            
            // Update card appearances based on completion
            document.querySelectorAll('.challenge-card').forEach(card => {
                const href = card.getAttribute('href');
                const challengeType = href.split('/').pop().replace('.php', '');
                
                if (solved[challengeType]) {
                    card.classList.add('completed');
                    const completedBadge = document.createElement('div');
                    completedBadge.className = 'completed-badge';
                    completedBadge.innerHTML = '✓ Completed';
                    if (!card.querySelector('.completed-badge')) {
                        card.appendChild(completedBadge);
                    }
                }
            });
        }
        
        // Mark challenge as solved (call this when flag is captured)
        function markChallengeSolved(challengeType) {
            localStorage.setItem(challengeType + '_solved', 'true');
            updateProgress();
        }

        // Confetti function
        function spawnConfetti(){
            // Create congratulations text
            showCongratulationsText();
            
            // Mark challenge as solved based on current page
            const currentPage = window.location.pathname;
            if (currentPage.includes('lfi.php')) markChallengeSolved('lfi');
            else if (currentPage.includes('sqli.php')) markChallengeSolved('sqli');
            else if (currentPage.includes('xss.php')) markChallengeSolved('xss');
            else if (currentPage.includes('cmdi.php')) markChallengeSolved('cmdi');
            
            const colors = ['#0ff','#ff0','#f0f','#66ff99','#ff66cc','#00ffaa','#ff3366'];
            for(let i=0;i<60;i++){
                const piece = document.createElement('div');
                piece.className = 'confetti-piece';
                piece.style.position='fixed';
                piece.style.top='-10px';
                piece.style.left=Math.random()*100+'vw';
                piece.style.width=8+Math.random()*12+'px';
                piece.style.height=14+Math.random()*16+'px';
                piece.style.background=colors[Math.floor(Math.random()*colors.length)];
                piece.style.opacity=0.9;
                piece.style.zIndex=9999;
                piece.style.transform=`rotate(${Math.random()*360}deg)`;
                piece.style.borderRadius='2px';
                document.body.appendChild(piece);
                animateConfetti(piece);
            }
        }

        // Show congratulations text animation
        function showCongratulationsText(){
            const congrats = document.createElement('div');
            congrats.innerHTML = '� CONGRATULATIONS! �<br><span style="font-size:0.7em; color:#ff0;">You solved the flag!</span><br><span style="font-size:0.6em; color:#f0f;">⭐ VICTORY ACHIEVED ⭐</span>';
            congrats.style.position = 'fixed';
            congrats.style.top = '20%';
            congrats.style.left = '50%';
            congrats.style.transform = 'translateX(-50%)';
            congrats.style.fontSize = '2.5rem';
            congrats.style.fontWeight = 'bold';
            congrats.style.color = '#0ff';
            congrats.style.textAlign = 'center';
            congrats.style.zIndex = '10000';
            congrats.style.textShadow = '0 0 20px #0ff, 0 0 40px #0ff';
            congrats.style.pointerEvents = 'none';
            congrats.style.fontFamily = '"Orbitron", sans-serif';
            
            // Add glassy background styling
            congrats.style.background = 'linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05))';
            congrats.style.backdropFilter = 'blur(10px)';
            congrats.style.webkitBackdropFilter = 'blur(10px)';
            congrats.style.border = '1px solid rgba(255, 255, 255, 0.2)';
            congrats.style.borderRadius = '20px';
            congrats.style.padding = '30px 40px';
            congrats.style.boxShadow = '0 8px 32px rgba(0, 255, 255, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2)';
            congrats.style.overflow = 'hidden';
            
            // Add CSS animation keyframes if they don't exist
            if (!document.querySelector('#congratsAnimation')) {
                const style = document.createElement('style');
                style.id = 'congratsAnimation';
                style.textContent = `
                    @keyframes celebrationBounce {
                        0% { 
                            transform: translateX(-50%) scale(0.2) rotate(-15deg); 
                            opacity: 0; 
                        }
                        25% { 
                            transform: translateX(-50%) scale(1.2) rotate(5deg); 
                            opacity: 0.8; 
                        }
                        50% { 
                            transform: translateX(-50%) scale(0.9) rotate(-2deg); 
                            opacity: 1; 
                        }
                        75% { 
                            transform: translateX(-50%) scale(1.05) rotate(1deg); 
                        }
                        100% { 
                            transform: translateX(-50%) scale(1) rotate(0deg); 
                            opacity: 1; 
                        }
                    }
                    @keyframes rainbowGlow {
                        0% { 
                            color: #0ff; 
                            text-shadow: 0 0 30px #0ff, 0 0 60px #0ff;
                            box-shadow: 0 8px 32px rgba(0, 255, 255, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2);
                        }
                        25% { 
                            color: #ff0; 
                            text-shadow: 0 0 30px #ff0, 0 0 60px #ff0;
                            box-shadow: 0 8px 32px rgba(255, 255, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2);
                        }
                        50% { 
                            color: #f0f; 
                            text-shadow: 0 0 30px #f0f, 0 0 60px #f0f;
                            box-shadow: 0 8px 32px rgba(255, 0, 255, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2); 
                        }
                        75% { 
                            color: #00ffaa; 
                            text-shadow: 0 0 30px #00ffaa, 0 0 60px #00ffaa;
                            box-shadow: 0 8px 32px rgba(0, 255, 170, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2);
                        }
                        100% { 
                            color: #0ff; 
                            text-shadow: 0 0 30px #0ff, 0 0 60px #0ff;
                            box-shadow: 0 8px 32px rgba(0, 255, 255, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2);
                        }
                    }
                    @keyframes victorySpin {
                        0% { 
                            transform: translateX(-50%) scale(1); 
                        }
                        25% { 
                            transform: translateX(-50%) scale(1.1) rotate(5deg); 
                        }
                        50% { 
                            transform: translateX(-50%) scale(1.05) rotate(-3deg); 
                        }
                        75% { 
                            transform: translateX(-50%) scale(1.08) rotate(2deg); 
                        }
                        100% { 
                            transform: translateX(-50%) scale(1) rotate(0deg); 
                        }
                    }
                    @keyframes fadeOutGrandly {
                        0% { 
                            transform: translateX(-50%) scale(1); 
                            opacity: 1; 
                        }
                        50% { 
                            transform: translateX(-50%) scale(1.2); 
                            opacity: 0.5; 
                        }
                        100% { 
                            transform: translateX(-50%) translateY(-100px) scale(0.3); 
                            opacity: 0; 
                        }
                    }
                    @keyframes shimmer {
                        0% {
                            background-position: -100px 0;
                        }
                        100% {
                            background-position: 100px 0;
                        }
                    }
                    .congratulations-text::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: -100%;
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
                        animation: shimmer 2s ease-in-out infinite;
                        border-radius: 20px;
                    }
                    @media (max-width: 768px) {
                        .congratulations-text {
                            font-size: 1.8rem !important;
                            padding: 20px 25px !important;
                        }
                    }
                    @media (max-width: 480px) {
                        .congratulations-text {
                            font-size: 1.4rem !important;
                        }
                    }
                `;
                document.head.appendChild(style);
            }
            
            congrats.className = 'congratulations-text';
            congrats.style.animation = 'celebrationBounce 1.2s ease-out, rainbowGlow 1.5s ease-in-out infinite 1.2s, victorySpin 0.8s ease-in-out 2s, fadeOutGrandly 1.2s ease-in 3.5s forwards';
            
            document.body.appendChild(congrats);
            
            // Remove after animation
            setTimeout(() => {
                if (congrats.parentNode) {
                    congrats.parentNode.removeChild(congrats);
                }
            }, 5500);
        }

        function animateConfetti(piece){
            const fall = () => {
                let top = parseFloat(piece.style.top);
                let left = parseFloat(piece.style.left);
                top += 3 + Math.random()*5;
                left += Math.sin(top/10) * 2;
                piece.style.top = top+'px';
                piece.style.left = left+'px';
                if(top<window.innerHeight+20) requestAnimationFrame(fall);
                else piece.remove();
            }
            requestAnimationFrame(fall);
        }
    </script>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="/index.php" class="header-link" aria-label="Go to home">
                <div class="brand">
                    <div class="logo" aria-hidden="true">
                        <!-- Professional emblem SVG -->
                        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="logo">
                            <defs>
                                <linearGradient id="logoGrad" x1="0" x2="1" y1="0" y2="1">
                                    <stop offset="0%" stop-color="#ffffff" />
                                    <stop offset="100%" stop-color="#e2e8f0" />
                                </linearGradient>
                            </defs>
                            <path d="M16 4l8 6v12l-8 6-8-6V10l8-6z" fill="url(#logoGrad)" opacity="0.9"/>
                            <circle cx="16" cy="16" r="6" fill="none" stroke="currentColor" stroke-width="2" opacity="0.7"/>
                            <path d="M12 14l3 2 5-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="site-title-wrap">
                        <h1 class="site-title">Anime CTF Platform</h1>
                        <div class="tagline">Security Challenges • Capture The Flag</div>
                    </div>
                </div>
            </a>
        </div>
    </header>

<main>
