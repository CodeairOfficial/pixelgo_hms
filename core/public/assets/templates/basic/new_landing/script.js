// PixelGo HMS — 180-Frame Canvas Scrolltelling Engine (5-Phase Progressive Layering)
(() => {
    'use strict';

    const canvas = document.getElementById('heroCanvas');
    const heroSection = document.getElementById('heroScrollSection');

    if (canvas && heroSection) {
        const ctx = canvas.getContext('2d');
        const totalFrames = 180;
        const frames = new Array(totalFrames);
        let imagesLoaded = 0;
        let targetFrame = 0;
        let currentFrame = 0;
        const easeFactor = 0.22;

        const basePath = window.location.origin + '/assets/templates/basic/new_landing/gif/ezgif-frame-';

        function padZero(num, size) {
            let s = num + "";
            while (s.length < size) s = "0" + s;
            return s;
        }

        function renderFrame(index) {
            if (!ctx || !canvas) return;

            let activeImg = frames[index];
            if (!activeImg || !activeImg.complete || activeImg.naturalWidth === 0) {
                for (let j = index; j >= 0; j--) {
                    if (frames[j] && frames[j].complete && frames[j].naturalWidth > 0) {
                        activeImg = frames[j];
                        break;
                    }
                }
            }
            if (!activeImg || !activeImg.complete || activeImg.naturalWidth === 0) {
                for (let j = index; j < totalFrames; j++) {
                    if (frames[j] && frames[j].complete && frames[j].naturalWidth > 0) {
                        activeImg = frames[j];
                        break;
                    }
                }
            }

            ctx.fillStyle = '#090200';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            if (activeImg && activeImg.complete && activeImg.naturalWidth > 0) {
                const hRatio = canvas.width / activeImg.width;
                const vRatio = canvas.height / activeImg.height;
                const ratio = Math.max(hRatio, vRatio); // 100% Full Viewport Cover (Zero Black Bars)

                const centerShiftX = (canvas.width - activeImg.width * ratio) / 2;
                const centerShiftY = (canvas.height - activeImg.height * ratio) / 2;

                ctx.drawImage(
                    activeImg,
                    0, 0, activeImg.width, activeImg.height,
                    centerShiftX, centerShiftY, activeImg.width * ratio, activeImg.height * ratio
                );
            }
        }

        function resizeCanvas() {
            if (!canvas) return;
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            renderFrame(Math.round(currentFrame));
        }

        window.addEventListener('resize', resizeCanvas);

        // Queue Concurrency Preloader (Max 6 concurrent downloads)
        const maxConcurrency = 6;
        let activeDownloads = 0;
        let queueIndex = 1;

        function loadNextInQueue() {
            while (activeDownloads < maxConcurrency && queueIndex <= totalFrames) {
                const idx = queueIndex - 1;
                const i = queueIndex++;
                activeDownloads++;

                const img = new Image();
                img.src = `${basePath}${padZero(i, 3)}.webp`;
                img.onload = img.onerror = () => {
                    activeDownloads--;
                    imagesLoaded++;
                    frames[idx] = img;
                    if (imagesLoaded === 1 || Math.round(currentFrame) === idx) {
                        renderFrame(Math.round(currentFrame));
                    }
                    loadNextInQueue();
                };
            }
        }

        loadNextInQueue();
        resizeCanvas();

        // Sticky Scroll Mapping Engine (5 Progressive Storytelling Phases)
        function updateScrollProgress() {
            if (!heroSection) return;

            const rect = heroSection.getBoundingClientRect();
            const heroHeight = heroSection.offsetHeight;
            const viewHeight = window.innerHeight;
            const maxScroll = heroHeight - viewHeight;
            if (maxScroll <= 0) return;

            const currentScroll = -rect.top;
            const rawProgress = Math.max(0, Math.min(1, currentScroll / maxScroll));

            targetFrame = Math.min(totalFrames - 1, Math.floor(rawProgress * totalFrames));

            const phase1 = document.querySelector('.hero-scroll-phase.phase-1');
            const phase2 = document.querySelector('.hero-scroll-phase.phase-2');
            const phase3 = document.querySelector('.hero-scroll-phase.phase-3');
            const phase4 = document.querySelector('.hero-scroll-phase.phase-4');
            const phase5 = document.querySelector('.hero-scroll-phase.phase-5');

            if (phase1 && phase2 && phase3 && phase4 && phase5) {
                if (rawProgress < 0.18) {
                    phase1.classList.add('active');
                    phase2.classList.remove('active');
                    phase3.classList.remove('active');
                    phase4.classList.remove('active');
                    phase5.classList.remove('active');
                } else if (rawProgress >= 0.18 && rawProgress < 0.36) {
                    phase1.classList.remove('active');
                    phase2.classList.add('active');
                    phase3.classList.remove('active');
                    phase4.classList.remove('active');
                    phase5.classList.remove('active');
                } else if (rawProgress >= 0.36 && rawProgress < 0.54) {
                    phase1.classList.remove('active');
                    phase2.classList.remove('active');
                    phase3.classList.add('active');
                    phase4.classList.remove('active');
                    phase5.classList.remove('active');
                } else if (rawProgress >= 0.54 && rawProgress < 0.75) {
                    phase1.classList.remove('active');
                    phase2.classList.remove('active');
                    phase3.classList.remove('active');
                    phase4.classList.add('active');
                    phase5.classList.remove('active');
                } else {
                    phase1.classList.remove('active');
                    phase2.classList.remove('active');
                    phase3.classList.remove('active');
                    phase4.classList.remove('active');
                    phase5.classList.add('active');
                }
            }
        }

        window.addEventListener('scroll', updateScrollProgress, { passive: true });
        updateScrollProgress();

        function animLoop() {
            const diff = targetFrame - currentFrame;
            if (Math.abs(diff) > 0.01) {
                currentFrame += diff * easeFactor;
                renderFrame(Math.round(currentFrame));
            }
            requestAnimationFrame(animLoop);
        }

        requestAnimationFrame(animLoop);
    }

    // Section Load Observer
    const inviewObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                entry.target.classList.add('in-view');
                inviewObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('.reveal-inview, section:not(.hero-scroll-section), .stat-cell, .pain-card, .hiw-card, .testimonial-card, .blog-card').forEach(el => {
        el.classList.add('reveal-inview');
        inviewObserver.observe(el);
    });

    // Smooth Header Scroll Transition Observer (Transparent in Hero, Dark Glass Past Hero, Hidden at Footer)
    function handleHeaderScroll() {
        const header = document.querySelector('.site-sticky-header');
        const heroSection = document.getElementById('heroScrollSection');
        const footer = document.querySelector('footer#contact') || document.querySelector('footer');
        if (!header || !heroSection) return;

        // 1. Hero transparent vs scrolled dark glass
        const heroBottom = heroSection.getBoundingClientRect().bottom;
        if (heroBottom > 76) {
            header.classList.remove('scrolled-header');
        } else {
            header.classList.add('scrolled-header');
        }

        // 2. Hide header when footer is in view
        if (footer) {
            const footerTop = footer.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            // When footer top enters viewport, hide header
            if (footerTop <= windowHeight) {
                header.classList.add('header-hidden');
            } else {
                header.classList.remove('header-hidden');
            }
        }
    }

    window.addEventListener('scroll', handleHeaderScroll, { passive: true });
    document.addEventListener('DOMContentLoaded', handleHeaderScroll);
    handleHeaderScroll();

})();

