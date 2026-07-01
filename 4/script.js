const loader = document.getElementById('loader');
const music = document.getElementById('music');
const openBtn = document.getElementById('openInvitation');
const chatBox = document.getElementById('chatBox');
const musicToggle = document.getElementById('musicToggle');
const btnCopy = document.getElementById('btnCopyRek');

// 1. SYSTEM ENGINE PRELOADER SMOOTH FADE OUT
window.addEventListener('load', () => {
    setTimeout(() => {
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.remove();
            }, 600);
        }
    }, 600);
});

// 2. TRIGGER OPEN INVITATION WITH SMOOTH SCROLL EFFECT
if (openBtn) {
    openBtn.addEventListener('click', function() {
        document.body.classList.remove('lock-scroll');
        if (music) {
            music.play().catch(function(error) {
                console.log('Autoplay ditangguhkan browser:', error);
            });
        }
        
        // Mengarahkan scroll dengan transisi yang sangat mulus melewati cover hero
        const nextSection = document.querySelector('.quote');
        if(nextSection) {
            nextSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
}

// 3. TARGET WEDDING COUNTDOWN TIMER ACCURATE
const targetDate = new Date('2026-12-27T10:00:00').getTime();
function updateCountdown() {
    const now = Date.now();
    const distance = targetDate - now;
    if (distance < 0) return;

    const daysElem = document.getElementById('days');
    const hoursElem = document.getElementById('hours');
    const minsElem = document.getElementById('minutes');
    const secsElem = document.getElementById('seconds');

    if (daysElem) daysElem.textContent = Math.floor(distance / (1000 * 60 * 60 * 24));
    if (hoursElem) hoursElem.textContent = Math.floor((distance / (1000 * 60 * 60)) % 24);
    if (minsElem) minsElem.textContent = Math.floor((distance / (1000 * 60)) % 60);
    if (secsElem) secsElem.textContent = Math.floor((distance / 1000) % 60);
}
setInterval(updateCountdown, 1000);
updateCountdown();

// 4. LOAD GUEST SYSTEM NATIVE ASYNC
async function loadChats() {
    if (!chatBox) return;
    try {
        const res = await fetch('get_rsvp.php');
        if (!res.ok) return;
        const data = await res.json();
        chatBox.innerHTML = '';

        if (!data || data.length === 0) {
            chatBox.innerHTML = '<p style="text-align:center; opacity:0.5; color:#fff; font-weight:300;">Belum ada ucapan doa dari tamu.</p>';
            return;
        }

        data.forEach(item => {
            chatBox.innerHTML += `
                <div class="chat-item">
                    <h3>${item.name}</h3>
                    <small style="color:#d4af37 !important; display:block; margin:4px 0 2px 0; font-size:0.8rem; letter-spacing:1px;">Kehadiran: ${item.attendance}</small>
                    <p style="color:#e0e0e0 !important; margin-top:6px; font-family:'Arial', sans-serif; font-size:0.95rem; font-weight:300; line-height:1.4; word-break: break-word;">${item.message}</p>
                    <span style="font-size:0.7rem; opacity:0.4; display:block; text-align:right; color:#ccc !important; margin-top:8px;">${item.time || ''}</span>
                </div>
            `;
        });
    } catch (err) {
        console.log("Gagal memuat list ucapan:", err);
    }
}
loadChats();

// 5. FLOATING CONTROLLER BACKGROUND MUSIC
musicToggle?.addEventListener('click', () => {
    if (music) {
        if (music.paused) {
            music.play();
            musicToggle.innerText = '🎵';
        } else {
            music.pause();
            musicToggle.innerText = '⏸';
        }
    }
});

// 6. PREMIUM COPY ACTION (TANPA POP-UP ALERT)
btnCopy?.addEventListener('click', () => {
    navigator.clipboard.writeText('123456789');
    
    // Ganti teks tombol secara interaktif agar terlihat mewah
    const originalText = btnCopy.innerText;
    btnCopy.innerText = 'Berhasil Disalin! ✓';
    btnCopy.style.background = 'linear-gradient(135deg, #2ecc71 0%, #27ae60 100%)';
    btnCopy.style.color = '#fff';
    
    setTimeout(() => {
        btnCopy.innerText = originalText;
        btnCopy.style.background = '';
        btnCopy.style.color = '';
    }, 2500);
});