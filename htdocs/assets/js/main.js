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
});

// Confetti function
function spawnConfetti(){
    const colors = ['#0ff','#ff0','#f0f','#66ff99','#ff66cc'];
    for(let i=0;i<40;i++){
        const piece = document.createElement('div');
        piece.className = 'confetti-piece';
        piece.style.position='fixed';
        piece.style.top='-10px';
        piece.style.left=Math.random()*100+'vw';
        piece.style.width=8+Math.random()*8+'px';
        piece.style.height=14+Math.random()*10+'px';
        piece.style.background=colors[Math.floor(Math.random()*colors.length)];
        piece.style.opacity=0.9;
        piece.style.zIndex=9999;
        piece.style.transform=`rotate(${Math.random()*360}deg)`;
        document.body.appendChild(piece);
        animateConfetti(piece);
    }
}

