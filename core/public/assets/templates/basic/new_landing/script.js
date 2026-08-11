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

            // Skiper UI Dynamic Right Context Updates per Phase (NO CARD BACKGROUND)
            const skiperTitle = document.getElementById('skiperHeroTitle');
            const skiperBadge = document.getElementById('skiperContextBadge');
            const skiperDesc = document.getElementById('skiperContextDesc');
            const skiperExtra = document.getElementById('skiperContextExtra');
            const skiperMeta1 = document.getElementById('skiperMeta1');
            const skiperMeta2 = document.getElementById('skiperMeta2');
            const skiperMeta3 = document.getElementById('skiperMeta3');

            if (skiperTitle && skiperDesc && skiperMeta1 && skiperMeta2 && skiperMeta3) {
                if (rawProgress < 0.18) {
                    skiperTitle.innerHTML = 'The All-in-One Operating System for Hotels &amp; Resorts';
                    // skiperBadge.innerHTML = 'THE ALL-IN-ONE HOTEL OS';
                    skiperDesc.innerHTML = 'PixelGo runs your entire hotel operations, room check-ins, restaurant POS, automated billing and guest management in one unified platform.';
                    if (skiperExtra) skiperExtra.style.display = 'none';
                    skiperMeta1.innerHTML = 'PAN-INDIA &amp; CLOUD SYNC';
                    skiperMeta2.innerHTML = 'HOTELS • RESTAURANTS • BARS';
                    skiperMeta3.innerHTML = 'DPDP ACT 2023 COMPLIANT';
                } else if (rawProgress >= 0.18 && rawProgress < 0.36) {
                    skiperTitle.innerHTML = 'Unified Hospitality';
                    // skiperBadge.innerHTML = 'UNIFIED HOSPITALITY OS';
                    skiperDesc.innerHTML = 'Zero delayed billing and zero revenue leakage. Every restaurant &amp; bar charge syncs directly to the room invoice in real time.';
                    if (skiperExtra) skiperExtra.style.display = 'none';
                    skiperMeta1.innerHTML = 'SINGLE CORE DATABASE';
                    skiperMeta2.innerHTML = 'GUEST &amp; ROOM MANAGEMENT';
                    skiperMeta3.innerHTML = 'ZERO REVENUE LEAKAGE';
                } else if (rawProgress >= 0.36 && rawProgress < 0.54) {
                    skiperTitle.innerHTML = 'Real Time Operational Sync';
                    // skiperBadge.innerHTML = 'REAL-TIME OPERATIONAL SYNC';
                    skiperDesc.innerHTML = 'Instant charge flow eliminating manual entry and forgotten charges.';
                    if (skiperExtra) {
                        skiperExtra.style.display = 'block';
                        skiperExtra.innerHTML = '<div class="sync-flow-row" style="margin-top:8px;"><span class="flow-step">POS</span><span class="flow-arrow">➔</span><span class="flow-step">Room Folio</span><span class="flow-arrow">➔</span><span class="flow-step">Analytics</span></div>';
                    }
                    skiperMeta1.innerHTML = 'INSTANT RESTAURANT CHARGES';
                    skiperMeta2.innerHTML = 'BAR ML LIQUOR TRACKING';
                    skiperMeta3.innerHTML = 'AUTOMATED KOT FIRING';
                } else if (rawProgress >= 0.54 && rawProgress < 0.75) {
                    skiperTitle.innerHTML = '5 Business Worlds';
                    // skiperBadge.innerHTML = '5 BUSINESS WORLDS. ONE OS.';
                    skiperDesc.innerHTML = 'Eliminate fragmented software stacks. Manage multi-outlet hospitality properties under one ecosystem.';
                    if (skiperExtra) {
                        skiperExtra.style.display = 'block';
                        skiperExtra.innerHTML = '<div class="outlet-inline-list" style="margin-top:8px;"><span>Hotel</span><span class="dot-sep">•</span><span>Restaurant</span><span class="dot-sep">•</span><span>Bar</span><span class="dot-sep">•</span><span>Resort</span><span class="dot-sep">•</span><span>Banquet</span></div>';
                    }
                    skiperMeta1.innerHTML = 'MULTI-OUTLET UNIFICATION';
                    skiperMeta2.innerHTML = 'BANQUET BUFFER LOCK';
                    skiperMeta3.innerHTML = 'KITCHEN DISPLAY ENGINE';
                } else {
                    skiperTitle.innerHTML = 'Trusted by Taj Hotels, Marriott Luxury Collection, Oberoi &amp; Hyatt';
                    // skiperBadge.innerHTML = 'TRUSTED HOSPITALITY CHAINS';
                    skiperDesc.innerHTML = 'Trusted by 500+ active luxury hotels, resorts &amp; boutique properties across India with 99.99% system uptime.';
                    if (skiperExtra) skiperExtra.style.display = 'none';
                    skiperMeta1.innerHTML = '500+ ACTIVE PROPERTIES';
                    skiperMeta2.innerHTML = '99.99% SYSTEM UPTIME';
                    skiperMeta3.innerHTML = 'ENTERPRISE RATED OS';
                }
            }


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

        // 1. Hero transparent vs scrolled dark glass (Past Hero = Dark Blue Glass)
        const heroBottom = heroSection.getBoundingClientRect().bottom;
        if (heroBottom > 80) {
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



    // -----------------------------------------------------------
    // Real-Time Live Sync Flow Animation Loop
    // -----------------------------------------------------------
    (() => {
        let syncStep = 0;
        const node1 = document.getElementById('nodeRestaurant');
        const node2 = document.getElementById('nodePOS');
        const node3 = document.getElementById('nodeRoom');
        const rFood = document.getElementById('receiptFood');
        const rDrink = document.getElementById('receiptDrink');
        const rTotal = document.getElementById('receiptTotal');

        if (!node1 || !node2 || !node3) return;

        setInterval(() => {
            syncStep = (syncStep + 1) % 4;

            node1.classList.remove('node-active');
            node2.classList.remove('node-active');
            node3.classList.remove('node-active');

            if (rFood) rFood.classList.remove('highlight-add');
            if (rDrink) rDrink.classList.remove('highlight-add');

            if (syncStep === 0) {
                if (rTotal) rTotal.innerHTML = '₹2,511';
                if (rFood) rFood.style.display = 'none';
                if (rDrink) rDrink.style.display = 'none';
            } else if (syncStep === 1) {
                node1.classList.add('node-active');
            } else if (syncStep === 2) {
                node2.classList.add('node-active');
                if (rFood) {
                    rFood.style.display = 'flex';
                    rFood.classList.add('highlight-add');
                }
                if (rTotal) rTotal.innerHTML = '₹2,987';
            } else if (syncStep === 3) {
                node3.classList.add('node-active');
                if (rDrink) {
                    rDrink.style.display = 'flex';
                    rDrink.classList.add('highlight-add');
                }
                if (rTotal) rTotal.innerHTML = '₹3,435';
            }
        }, 1300);
    })();


    // -----------------------------------------------------------
    // Live Triple-Threat Booking Engine Interaction & Cycle Loop
    // -----------------------------------------------------------
    (() => {
        const btnDaily = document.getElementById('btnDailyMode');
        const btnHourly = document.getElementById('btnHourlyMode');
        const btnMonthly = document.getElementById('btnMonthlyMode');
        const titleText = document.getElementById('modeTitleText');
        const rateTag = document.getElementById('modeRateTag');
        const cardSub = document.getElementById('modeCardSub');
        const cell2 = document.getElementById('calCell2');
        const lbl2 = document.getElementById('calLbl2');

        if (!btnDaily || !btnHourly || !btnMonthly) return;

        function setMode(mode) {
            btnDaily.classList.remove('active');
            btnHourly.classList.remove('active');
            btnMonthly.classList.remove('active');

            if (mode === 'daily') {
                btnDaily.classList.add('active');
                if (titleText) titleText.innerHTML = 'Daily Stay Booking';
                if (rateTag) rateTag.innerHTML = '₹2,242 / night';
                if (cardSub) cardSub.innerHTML = 'Standard check-in / checkout with auto-GST invoice generation.';
                if (cell2) { cell2.className = 'cal-day-cell booked'; }
                if (lbl2) { lbl2.innerHTML = 'Daily'; }
            } else if (mode === 'hourly') {
                btnHourly.classList.add('active');
                if (titleText) titleText.innerHTML = 'Hourly Micro-Stay Booking';
                if (rateTag) rateTag.innerHTML = '₹400 / hour';
                if (cardSub) cardSub.innerHTML = 'Grace buffers, auto-pricing & room readiness tracking for transit guests.';
                if (cell2) { cell2.className = 'cal-day-cell booked-gold'; }
                if (lbl2) { lbl2.innerHTML = '2h Transit'; }
            } else if (mode === 'monthly') {
                btnMonthly.classList.add('active');
                if (titleText) titleText.innerHTML = 'Monthly Long-Stay Engine';
                if (rateTag) rateTag.innerHTML = '₹18,000 / month';
                if (cardSub) cardSub.innerHTML = 'Long-stay logic for service apartments with auto-rent billing cycles.';
                if (cell2) { cell2.className = 'cal-day-cell booked-mint'; }
                if (lbl2) { lbl2.innerHTML = 'Monthly'; }
            }
        }

        btnDaily.addEventListener('click', () => setMode('daily'));
        btnHourly.addEventListener('click', () => setMode('hourly'));
        btnMonthly.addEventListener('click', () => setMode('monthly'));

        let userInteracted = false;
        let autoModeStep = 0;
        const modes = ['daily', 'hourly', 'monthly'];

        function handleUserClick(mode) {
            userInteracted = true;
            setMode(mode);
            setTimeout(() => { userInteracted = false; }, 8000);
        }

        btnDaily.addEventListener('click', () => handleUserClick('daily'));
        btnHourly.addEventListener('click', () => handleUserClick('hourly'));
        btnMonthly.addEventListener('click', () => handleUserClick('monthly'));

        setInterval(() => {
            if (!userInteracted) {
                autoModeStep = (autoModeStep + 1) % 3;
                setMode(modes[autoModeStep]);
            }
        }, 2500);
    })();


    // -----------------------------------------------------------
    // PixelGo Workflow Seamless 3-Second Continuous Infinite Carousel
    // -----------------------------------------------------------
    (() => {
        const track = document.getElementById('workflowTrack');
        const navItems = document.querySelectorAll('.hiw-nav-item');
        if (!track || !navItems.length) return;

        let currentIndex = 0;
        let timer = null;
        const totalSlides = 3; // 0, 1, 2 (plus index 3 clone)

        function updateProgressBars(activeIdx) {
            navItems.forEach((item, idx) => {
                const fill = document.getElementById('hiwProgress' + idx);
                item.classList.remove('active');
                if (fill) {
                    fill.style.transition = 'none';
                    fill.style.width = '0%';
                }
                if (idx === activeIdx) {
                    item.classList.add('active');
                    setTimeout(() => {
                        if (fill) {
                            fill.style.transition = 'width 3s linear';
                            fill.style.width = '100%';
                        }
                    }, 50);
                }
            });
        }

        function goToSlide(index, animate = true) {
            currentIndex = index;
            if (animate) {
                track.style.transition = 'transform 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
            } else {
                track.style.transition = 'none';
            }
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            updateProgressBars(currentIndex % totalSlides);
        }

        function nextSlide() {
            if (currentIndex < totalSlides) {
                goToSlide(currentIndex + 1, true);
            }
        }

        track.addEventListener('transitionend', () => {
            if (currentIndex === totalSlides) {
                track.style.transition = 'none';
                currentIndex = 0;
                track.style.transform = 'translateX(0%)';
            }
        });

        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                const targetIdx = parseInt(item.getAttribute('data-index'), 10);
                clearInterval(timer);
                goToSlide(targetIdx, true);
                startAutoLoop();
            });
        });

        function startAutoLoop() {
            clearInterval(timer);
            updateProgressBars(currentIndex % totalSlides);
            timer = setInterval(() => {
                nextSlide();
            }, 3000);
        }

        startAutoLoop();
    })();


    // -----------------------------------------------------------
    // Header Dropdowns Click-To-Toggle & Click-To-Close Engine
    // -----------------------------------------------------------
    (() => {
        const dropdownWraps = document.querySelectorAll('.header-dropdown-wrap');
        
        dropdownWraps.forEach(wrap => {
            const btn = wrap.querySelector('.header-dropdown-btn');
            if (!btn) return;

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = wrap.classList.contains('active');
                
                // Close all other open dropdowns
                dropdownWraps.forEach(w => {
                    if (w !== wrap) w.classList.remove('active');
                });

                // Toggle current dropdown: if open -> close, if closed -> open
                if (isOpen) {
                    wrap.classList.remove('active');
                    btn.blur();
                } else {
                    wrap.classList.add('active');
                }
            });
        });

        // Close dropdowns when clicking anywhere outside
        document.addEventListener('click', (e) => {
            dropdownWraps.forEach(wrap => {
                if (!wrap.contains(e.target)) {
                    wrap.classList.remove('active');
                }
            });
        });
    })();


    // -----------------------------------------------------------
    // Strict Header Dropdown Click-To-Toggle & Click-To-Close Engine
    // -----------------------------------------------------------
    (() => {
        const dropdownBtns = document.querySelectorAll('.header-dropdown-btn');
        if (!dropdownBtns.length) return;

        dropdownBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const wrap = btn.closest('.header-dropdown-wrap');
                if (!wrap) return;

                const wasActive = wrap.classList.contains('active');

                // Close all open dropdowns
                document.querySelectorAll('.header-dropdown-wrap').forEach(w => w.classList.remove('active'));

                // Toggle current dropdown: if was active -> stays closed; if wasn't -> open it
                if (!wasActive) {
                    wrap.classList.add('active');
                } else {
                    btn.blur();
                }
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.header-dropdown-wrap')) {
                document.querySelectorAll('.header-dropdown-wrap').forEach(w => w.classList.remove('active'));
            }
        });
    })();
