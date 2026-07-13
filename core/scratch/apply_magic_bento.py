import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. REMOVE BULLET POINT BACKGROUNDS & BORDERS ──
print("Removing background and border from .mod-feat inside modules...")

old_mod_feat_css = """      #modules .mod-feat {
        background: rgba(255, 255, 255, 0.04) !important;
        color: rgba(255, 255, 255, 0.8) !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
      }"""

new_mod_feat_css = """      #modules .mod-feat {
        background: transparent !important;
        color: rgba(255, 255, 255, 0.8) !important;
        border: none !important;
        padding: 0 !important;
      }"""

content = content.replace(old_mod_feat_css, new_mod_feat_css)


# ── 2. ADD MAGIC BENTO CARD STYLES ──
print("Adding Magic Bento card border glow and particle CSS rules...")

bento_card_css = """
    /* ── MAGIC BENTO CARD BORDER GLOW AND PARTICLES ── */
    .module-card {
      position: relative !important;
      overflow: hidden !important;
      --glow-x: 50%;
      --glow-y: 50%;
      --glow-intensity: 0;
      --glow-radius: 260px;
      transition: box-shadow 0.3s ease, border-color 0.3s ease !important;
    }
    
    /* Fine border glow overlay */
    .module-card::after {
      content: '';
      position: absolute;
      inset: 0;
      padding: 1px;
      background: radial-gradient(
        var(--glow-radius) circle at var(--glow-x) var(--glow-y),
        rgba(var(--glow-color, 132, 0, 255), calc(var(--glow-intensity) * 0.85)) 0%,
        rgba(var(--glow-color, 132, 0, 255), calc(var(--glow-intensity) * 0.4)) 35%,
        transparent 65%
      );
      border-radius: inherit;
      -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
      -webkit-mask-composite: xor;
      mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
      mask-composite: exclude;
      pointer-events: none;
      opacity: 1;
      transition: opacity 0.3s ease;
      z-index: 5;
    }
    
    .module-card:hover {
      border-color: rgba(var(--glow-color, 132, 0, 255), 0.3) !important;
      box-shadow: 
        0 12px 30px rgba(0, 0, 0, 0.3),
        0 0 25px rgba(var(--glow-color, 132, 0, 255), 0.18) !important;
    }
    
    /* Star particles */
    .particle {
      position: absolute;
      width: 4px;
      height: 4px;
      border-radius: 50%;
      pointer-events: none;
      z-index: 4;
    }
    .particle::before {
      content: '';
      position: absolute;
      inset: -2px;
      background: rgba(var(--glow-color, 132, 0, 255), 0.2);
      border-radius: 50%;
      z-index: -1;
    }
"""

content = content.replace(
    '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)',
    bento_card_css + '\n    /* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)'
)


# ── 3. ADD INLINE GLOW COLORS TO HTML CARDS ──
print("Adding specific glow color custom properties to each module card...")

# Card 1
content = content.replace(
    '<div class="module-card core-module reveal-inview">',
    '<div class="module-card core-module reveal-inview" style="--glow-color: 76, 111, 255;">'
)
# Card 2
content = content.replace(
    '<div class="module-card reveal-inview" style="transition-delay: 80ms;">',
    '<div class="module-card reveal-inview" style="transition-delay: 80ms; --glow-color: 0, 212, 168;">'
)
# Card 3
content = content.replace(
    '<div class="module-card reveal-inview" style="transition-delay: 160ms;">',
    '<div class="module-card reveal-inview" style="transition-delay: 160ms; --glow-color: 255, 139, 0;">'
)
# Card 4
content = content.replace(
    '<div class="module-card reveal-inview" style="transition-delay: 240ms;">',
    '<div class="module-card reveal-inview" style="transition-delay: 240ms; --glow-color: 180, 100, 255;">'
)
# Card 5
content = content.replace(
    '<div class="module-card reveal-inview" style="transition-delay: 320ms;">',
    '<div class="module-card reveal-inview" style="transition-delay: 320ms; --glow-color: 0, 191, 255;">'
)
# Card 6
content = content.replace(
    '<div class="module-card core-module reveal-inview" style="transition-delay: 400ms;">',
    '<div class="module-card core-module reveal-inview" style="transition-delay: 400ms; --glow-color: 201, 168, 76;">'
)


# ── 4. LOAD GSAP SCRIPT TAG FOR STANDALONE LANDING2.HTML ──
print("Inserting GSAP CDN tag for the preview page...")

gsap_cdn_tag = '<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>\n  <!-- Interactive Logic script using Lenis modules -->'
content = content.replace(
    '<!-- Interactive Logic script using Lenis modules -->',
    gsap_cdn_tag
)


# ── 5. ADD JAVASCRIPT INITIALIZATION FOR MAGIC BENTO EFFECTS ──
print("Adding Magic Bento JS implementation to scripts...")

magic_bento_js = """    // ── MAGIC BENTO EFFECTS FOR BUSINESS MODULES ──
    function initMagicBentoModules() {
      const cards = document.querySelectorAll('#modules .module-card');
      if (cards.length === 0) return;

      const isMobile = window.innerWidth <= 768;

      cards.forEach(card => {
        let particles = [];
        let timeouts = [];
        let isHovered = false;
        const glowColor = card.style.getPropertyValue('--glow-color').trim() || '132, 0, 255';

        function createParticle(x, y) {
          const el = document.createElement('div');
          el.className = 'particle';
          el.style.left = `${x}px`;
          el.style.top = `${y}px`;
          el.style.background = `rgba(${glowColor}, 1)`;
          return el;
        }

        function animateParticles() {
          if (!isHovered || isMobile) return;
          const rect = card.getBoundingClientRect();
          const count = 12; // 12 particles per card

          for (let i = 0; i < count; i++) {
            const timeoutId = setTimeout(() => {
              if (!isHovered) return;
              const px = Math.random() * rect.width;
              const py = Math.random() * rect.height;
              const p = createParticle(px, py);
              card.appendChild(p);
              particles.push(p);

              gsap.fromTo(p, { scale: 0, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, ease: 'back.out(1.7)' });
              
              gsap.to(p, {
                x: (Math.random() - 0.5) * 80,
                y: (Math.random() - 0.5) * 80,
                rotation: Math.random() * 360,
                duration: 2 + Math.random() * 2,
                ease: 'none',
                repeat: -1,
                yoyo: true
              });

              gsap.to(p, {
                opacity: 0.3,
                duration: 1.5,
                ease: 'power2.inOut',
                repeat: -1,
                yoyo: true
              });
            }, i * 120);
            timeouts.push(timeoutId);
          }
        }

        function clearParticles() {
          timeouts.forEach(clearTimeout);
          timeouts = [];
          particles.forEach(p => {
            gsap.to(p, {
              scale: 0,
              opacity: 0,
              duration: 0.3,
              ease: 'back.in(1.7)',
              onComplete: () => p.remove()
            });
          });
          particles = [];
        }

        // Mouse listeners
        card.addEventListener('mouseenter', () => {
          isHovered = true;
          card.style.setProperty('--glow-intensity', '1');
          animateParticles();
        });

        card.addEventListener('mouseleave', () => {
          isHovered = false;
          card.style.setProperty('--glow-intensity', '0');
          clearParticles();

          // Reset tilt & magnetism
          gsap.to(card, {
            rotateX: 0,
            rotateY: 0,
            x: 0,
            y: 0,
            duration: 0.4,
            ease: 'power2.out'
          });
        });

        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const mouseX = e.clientX - rect.left;
          const mouseY = e.clientY - rect.top;

          const relativeX = (mouseX / rect.width) * 100;
          const relativeY = (mouseY / rect.height) * 100;
          
          card.style.setProperty('--glow-x', `${relativeX}%`);
          card.style.setProperty('--glow-y', `${relativeY}%`);
          card.style.setProperty('--glow-intensity', '1');

          if (isMobile) return;

          const centerX = rect.width / 2;
          const centerY = rect.height / 2;

          // 3D Tilt calculation (max 6deg)
          const rotateX = ((mouseY - centerY) / centerY) * -6;
          const rotateY = ((mouseX - centerX) / centerX) * 6;

          // Magnetism calculation (max 6px)
          const magnetX = (mouseX - centerX) * 0.04;
          const magnetY = (mouseY - centerY) * 0.04;

          gsap.to(card, {
            rotateX,
            rotateY,
            x: magnetX,
            y: magnetY,
            duration: 0.2,
            ease: 'power2.out',
            transformPerspective: 1000
          });
        });

        card.addEventListener('click', (e) => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;

          const maxDistance = Math.max(
            Math.hypot(x, y),
            Math.hypot(x - rect.width, y),
            Math.hypot(x, y - rect.height),
            Math.hypot(x - rect.width, y - rect.height)
          );

          const ripple = document.createElement('div');
          ripple.style.cssText = `
            position: absolute;
            width: ${maxDistance * 2}px;
            height: ${maxDistance * 2}px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(${glowColor}, 0.25) 0%, rgba(${glowColor}, 0.1) 40%, transparent 70%);
            left: ${x - maxDistance}px;
            top: ${y - maxDistance}px;
            pointer-events: none;
            z-index: 10;
            opacity: 1;
            transform: scale(0);
          `;
          card.appendChild(ripple);

          gsap.to(ripple, {
            scale: 1,
            opacity: 0,
            duration: 0.7,
            ease: 'power2.out',
            onComplete: () => ripple.remove()
          });
        });
      });
    }

    // Call initMagicBentoModules on DOMContentLoaded and Resize
    document.addEventListener('DOMContentLoaded', initMagicBentoModules);
    window.addEventListener('resize', initMagicBentoModules);
    initMagicBentoModules();
"""

content = content.replace(
    '// ── POS SYNC REAL-TIME VISUAL LOOP ──',
    magic_bento_js + '\n\n    // ── POS SYNC REAL-TIME VISUAL LOOP ──'
)


# ── 6. SAVE CHANGES ──
print("Writing changes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Magic Bento effects added successfully!")
