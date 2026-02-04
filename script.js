/**
 * Anniversary Script - Nightfall Effect
 * Mengelola animasi kembang api dan partikel latar belakang
 */

const canvas = document.getElementById('fxCanvas');
const ctx = canvas.getContext('2d');

// Set ukuran canvas memenuhi layar
function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}

window.addEventListener('resize', resizeCanvas);
resizeCanvas();

let particles = [];

// Class untuk partikel kembang api
class Particle {
    constructor(x, y, color, velocity) {
        this.x = x;
        this.y = y;
        this.color = color;
        this.velocity = velocity;
        this.alpha = 1;
        this.friction = 0.96; // Menghambat gerakan perlahan
        this.gravity = 0.12;  // Tarikan ke bawah
    }

    draw() {
        ctx.save();
        ctx.globalAlpha = this.alpha;
        ctx.beginPath();
        ctx.arc(this.x, this.y, 2.5, 0, Math.PI * 2); // Ukuran partikel sedikit lebih besar
        ctx.fillStyle = this.color;
        ctx.shadowBlur = 10;
        ctx.shadowColor = this.color;
        ctx.fill();
        ctx.restore();
    }

    update() {
        this.velocity.x *= this.friction;
        this.velocity.y *= this.friction;
        this.velocity.y += this.gravity;
        this.x += this.velocity.x;
        this.y += this.velocity.y;
        this.alpha -= 0.012; // Partikel menghilang perlahan
    }
}

// Fungsi membuat ledakan kembang api
function createFirework(x, y) {
    const particleCount = 50;
    const angleIncrement = (Math.PI * 2) / particleCount;
    const hue = Math.random() * 360;
    const color = `hsl(${hue}, 80%, 60%)`;

    for (let i = 0; i < particleCount; i++) {
        const velocityMultiplier = Math.random() * 8 + 2;
        particles.push(new Particle(x, y, color, {
            x: Math.cos(angleIncrement * i) * velocityMultiplier,
            y: Math.sin(angleIncrement * i) * velocityMultiplier
        }));
    }
}

// Loop Animasi
function animate() {
    requestAnimationFrame(animate);
    
    // Memberikan efek trail (jejak) gelap
    ctx.fillStyle = 'rgba(5, 3, 10, 0.15)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    particles.forEach((particle, index) => {
        if (particle.alpha > 0) {
            particle.update();
            particle.draw();
        } else {
            particles.splice(index, 1);
        }
    });
}

// Ledakan saat layar diklik
window.addEventListener('mousedown', (e) => {
    createFirework(e.clientX, e.clientY);
});

// Kembang api otomatis di latar belakang (setiap 4 detik)
setInterval(() => {
    // Hanya muncul jika sedang di halaman utama (Home)
    const isHomePage = new URLSearchParams(window.location.search).get('p') === null;
    if (isHomePage || window.location.search.includes('p=0')) {
        const randomX = Math.random() * canvas.width;
        const randomY = Math.random() * (canvas.height * 0.4);
        createFirework(randomX, randomY);
    }
}, 4000);

// Mulai animasi
animate();