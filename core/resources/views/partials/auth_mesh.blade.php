<canvas id="auth-mesh-canvas" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; opacity: 0.4;"></canvas>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    (function() {
        const canvas = document.getElementById('auth-mesh-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let width, height, particles = [];

        function init() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
            particles = [];
            
            // Create particles
            const particleCount = Math.min(Math.floor(width / 40), 60);
            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: (Math.random() - 0.5) * 0.4,
                    size: Math.random() * 2 + 1,
                    pulse: Math.random() * Math.PI
                });
            }
        }

        function draw() {
            ctx.clearRect(0, 0, width, height);
            
            // Gradient style
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark' || true;
            const color = isDark ? '99, 102, 241' : '79, 70, 229';
            
            ctx.strokeStyle = `rgba(${color}, 0.1)`;
            ctx.fillStyle = `rgba(${color}, 0.2)`;
            
            for (let i = 0; i < particles.length; i++) {
                let p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.pulse += 0.02;

                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;

                const opacity = (Math.sin(p.pulse) + 1) / 2;
                ctx.globalAlpha = opacity * 0.5;
                
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    let p2 = particles[j];
                    let dist = Math.hypot(p.x - p2.x, p.y - p2.y);
                    if (dist < 180) {
                        ctx.globalAlpha = (1 - dist / 180) * 0.3;
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                }
            }
            ctx.globalAlpha = 1;
            requestAnimationFrame(draw);
        }

        window.addEventListener('resize', init);
        init();
        draw();
        
        // Add some mouse interaction
        window.addEventListener('mousemove', (e) => {
            const mouseX = e.clientX;
            const mouseY = e.clientY;
            
            particles.forEach(p => {
                const dist = Math.hypot(p.x - mouseX, p.y - mouseY);
                if (dist < 100) {
                    const angle = Math.atan2(p.y - mouseY, p.x - mouseX);
                    p.vx += Math.cos(angle) * 0.02;
                    p.vy += Math.sin(angle) * 0.02;
                }
            });
        });
    })();
</script>
