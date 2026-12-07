/**
 * PerSkull Landing Page Scripts
 * Smooth scroll, scrollspy (IntersectionObserver), akordeon aksesibel, salin email,
 * serta animasi GSAP & ScrollTrigger (hanya transform & opacity, tanpa pin).
 */

document.addEventListener('DOMContentLoaded', () => {
    const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                            document.documentElement.classList.contains('reduced-motion');
    const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // ----------------------------------------------------
    // 1. Bilah Progres Gulir
    // ----------------------------------------------------
    const progressBar = document.getElementById('scroll-progress');
    const updateScrollProgress = () => {
        if (!progressBar) return;
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        progressBar.style.width = progress + '%';
    };
    window.addEventListener('scroll', updateScrollProgress, { passive: true });
    updateScrollProgress();

    // ----------------------------------------------------
    // 2. Navbar Melayang
    // ----------------------------------------------------
    const landingHeader = document.getElementById('landingHeader');
    const landingNav = document.getElementById('landingNav');
    let lastScrollY = window.scrollY;

    const handleNavbarScroll = () => {
        const currentScrollY = window.scrollY;
        if (currentScrollY > 40) {
            landingNav?.classList.add('nav-scrolled');
        } else {
            landingNav?.classList.remove('nav-scrolled');
        }

        if (currentScrollY > 180 && currentScrollY > lastScrollY + 6) {
            landingHeader?.classList.add('nav-hidden');
        } else if (currentScrollY < lastScrollY - 6 || currentScrollY <= 80) {
            landingHeader?.classList.remove('nav-hidden');
        }
        lastScrollY = currentScrollY;
    };
    window.addEventListener('scroll', handleNavbarScroll, { passive: true });

    // ----------------------------------------------------
    // 3. Smooth Scroll Jangkar + Scrollspy + Deep Link
    // ----------------------------------------------------
    const sectionIds = ['beranda', 'koleksi', 'panduan', 'tentang', 'kontak'];
    const sectionEls = sectionIds.map(id => document.getElementById(id)).filter(Boolean);
    const spyLinks = Array.from(document.querySelectorAll('.landing-nav-links .landing-link[data-spy]'));

    const getNavbarOffset = () => {
        const navHeight = landingNav ? landingNav.getBoundingClientRect().height : 64;
        return Math.ceil(navHeight + 28);
    };

    const setActiveSpy = (activeId, updateHistory = false) => {
        if (!activeId) return;
        spyLinks.forEach(link => {
            const match = link.getAttribute('data-spy') === activeId;
            link.classList.toggle('active', match);
            if (match) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
        if (updateHistory && window.location.hash !== '#' + activeId) {
            try {
                history.replaceState(null, '', '#' + activeId);
            } catch {}
        }
    };

    const scrollToSection = (targetId, moveFocus = true) => {
        const target = document.getElementById(targetId);
        if (!target) return;

        // Pastikan navbar terlihat sebelum menghitung offset
        landingHeader?.classList.remove('nav-hidden');

        const heading = target.querySelector('h1, h2');
        const anchorEl = heading || target;
        const rectTop = target.getBoundingClientRect().top + window.scrollY;
        const destinationY = targetId === 'beranda' ? 0 : Math.max(0, rectTop - getNavbarOffset());

        window.scrollTo({
            top: destinationY,
            behavior: isReducedMotion ? 'auto' : 'smooth'
        });

        setActiveSpy(targetId, true);

        if (moveFocus && anchorEl) {
            if (!anchorEl.hasAttribute('tabindex')) {
                anchorEl.setAttribute('tabindex', '-1');
            }
            anchorEl.focus({ preventScroll: true });
        }
    };

    // Intercept semua klik tautan jangkar di halaman beranda
    document.querySelectorAll('a[href*="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href') || '';
            const hashIdx = href.indexOf('#');
            if (hashIdx === -1) return;
            const targetId = href.slice(hashIdx + 1);
            if (!sectionIds.includes(targetId)) return;

            // Pastikan link mengarah ke halaman beranda yang sedang terbuka
            const linkPath = href.slice(0, hashIdx);
            const isSameHome = linkPath === '' || linkPath === '/' || linkPath.endsWith('//' + window.location.host + '/');
            if (!isSameHome) return;

            e.preventDefault();
            // Tutup menu mobile jika sedang terbuka
            const mobileOverlay = document.getElementById('mobileMenuOverlay');
            if (mobileOverlay && mobileOverlay.classList.contains('active')) {
                mobileOverlay.classList.remove('active');
                mobileOverlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                document.getElementById('mobileMenuOpen')?.setAttribute('aria-expanded', 'false');
            }

            scrollToSection(targetId, true);
        });
    });

    // Scrollspy menggunakan IntersectionObserver + pengaman puncak & dasar halaman
    if (sectionEls.length > 0 && 'IntersectionObserver' in window) {
        let manualScrollLockUntil = 0;

        const spyObserver = new IntersectionObserver((entries) => {
            if (Date.now() < manualScrollLockUntil) return;
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.target.id) {
                    setActiveSpy(entry.target.id, true);
                }
            });
        }, {
            rootMargin: '-38% 0px -55% 0px',
            threshold: 0
        });

        sectionEls.forEach(sec => spyObserver.observe(sec));

        window.addEventListener('scroll', () => {
            if (Date.now() < manualScrollLockUntil) return;
            const scrollY = window.scrollY || document.documentElement.scrollTop;
            const docBottom = document.documentElement.scrollHeight - window.innerHeight;
            if (scrollY < 80) {
                setActiveSpy('beranda', false);
            } else if (docBottom > 0 && scrollY >= docBottom - 20) {
                setActiveSpy('kontak', true);
            }
        }, { passive: true });
    }

    // ----------------------------------------------------
    // 4. Akordeon Tanya Jawab & Tombol Salin Email (#kontak)
    // ----------------------------------------------------
    const faqTriggers = document.querySelectorAll('.landing-faq-trigger');
    faqTriggers.forEach(btn => {
        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            const panelId = btn.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            if (panel) {
                if (expanded) {
                    panel.setAttribute('hidden', '');
                } else {
                    panel.removeAttribute('hidden');
                }
            }
            if (typeof ScrollTrigger !== 'undefined') {
                setTimeout(() => ScrollTrigger.refresh(), 50);
            }
        });
    });

    const btnSalinEmail = document.getElementById('btnSalinEmail');
    const feedbackEmail = document.getElementById('salinEmailFeedback');
    if (btnSalinEmail) {
        btnSalinEmail.addEventListener('click', async () => {
            const email = btnSalinEmail.getAttribute('data-email') || '';
            if (!email) return;
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(email);
                } else {
                    const tmp = document.createElement('input');
                    tmp.value = email;
                    document.body.appendChild(tmp);
                    tmp.select();
                    document.execCommand('copy');
                    tmp.remove();
                }
                if (feedbackEmail) {
                    feedbackEmail.textContent = 'Email disalin: ' + email;
                    setTimeout(() => { feedbackEmail.textContent = ''; }, 3000);
                }
            } catch {
                if (feedbackEmail) {
                    feedbackEmail.textContent = email;
                }
            }
        });
    }

    // ----------------------------------------------------
    // 5. Garis Waktu Interaktif & Helper Tampil Segera
    // ----------------------------------------------------
    const revealNow = (element) => {
        if (!element) return;
        element.style.opacity = '1';
        element.style.transform = 'none';
    };

    const stepsSection = document.getElementById('panduan');
    const stepsTimelineContainer = document.getElementById('stepsTimelineContainer');
    const timelineTrackLine = document.getElementById('timelineTrackLine');
    const timelineFillLine = document.getElementById('timelineFillLine');
    const timelineTipDot = document.getElementById('timelineTipDot');
    const stepsStickyChip = document.getElementById('stepsStickyChip');
    const stepsStickyText = document.getElementById('stepsStickyText');
    const stepsStickyIcon = document.getElementById('stepsStickyIcon');
    const timelineItems = Array.from(document.querySelectorAll('.timeline-item'));
    const timelineClosingWrapper = document.getElementById('timelineClosingWrapper');
    const timelineClosingCard = document.getElementById('timelineClosingCard');
    const timelineFinishNode = document.getElementById('timelineFinishNode');
    const finishCheckIcon = document.getElementById('finishCheckIcon');
    const timelineParticlesContainer = document.getElementById('timelineParticlesContainer');

    let stepThresholds = [0.05, 0.30, 0.56, 0.82];

    const adjustTrackLineHeight = () => {
        if (!timelineTrackLine || !timelineClosingWrapper) return;
        const targetHeight = Math.max(100, timelineClosingWrapper.offsetTop - timelineTrackLine.offsetTop);
        timelineTrackLine.style.height = targetHeight + 'px';

        // Hitung posisi simpul relatif terhadap tinggi track agar simpul menyala tepat saat ujung garis tiba
        const trackRect = timelineTrackLine.getBoundingClientRect();
        if (trackRect.height > 0) {
            stepThresholds = timelineItems.map((item, idx) => {
                const node = item.querySelector('.timeline-node');
                if (!node) return idx * 0.25;
                const nr = node.getBoundingClientRect();
                const nodeCenterY = nr.top + nr.height / 2;
                const rel = (nodeCenterY - trackRect.top) / trackRect.height;
                return Math.max(0.02, Math.min(0.95, rel));
            });
        }
    };

    adjustTrackLineHeight();
    window.addEventListener('resize', adjustTrackLineHeight, { passive: true });
    window.addEventListener('orientationchange', () => setTimeout(adjustTrackLineHeight, 120), { passive: true });

    // Penanganan Deep Link (#panduan, #tentang, #kontak) setelah tata letak stabil
    const handleInitialHash = () => {
        const hashId = window.location.hash ? window.location.hash.slice(1) : '';
        if (hashId && sectionIds.includes(hashId) && hashId !== 'beranda') {
            setTimeout(() => {
                scrollToSection(hashId, true);
            }, 80);
        }
    };

    if (isReducedMotion || typeof gsap === 'undefined') {
        document.querySelectorAll('[data-reveal], [data-reveal-child], .landing-book-card, .hero-word').forEach(revealNow);
        const underline = document.querySelector('.hero-amber-underline');
        if (underline) underline.classList.add('drawn');

        // Keadaan selesai langsung pada garis waktu tanpa animasi & tanpa partikel
        timelineItems.forEach(item => item.classList.add('active-step'));
        document.querySelectorAll('.node-check-badge').forEach(b => {
            b.style.opacity = '1';
            b.style.transform = 'scale(1)';
        });
        if (timelineFinishNode) timelineFinishNode.classList.add('active-finish');
        if (finishCheckIcon) {
            finishCheckIcon.style.opacity = '1';
            finishCheckIcon.style.transform = 'scale(1)';
        }
        if (timelineClosingCard) timelineClosingCard.classList.add('active-closing');
        if (timelineFillLine) timelineFillLine.style.transform = 'scaleY(1)';
        if (timelineTipDot) timelineTipDot.style.display = 'none';
        if (stepsStickyText) stepsStickyText.textContent = 'Semua langkah selesai';
        if (stepsStickyChip) stepsStickyChip.classList.add('all-steps-completed');

        window.addEventListener('load', handleInitialHash);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(handleInitialHash);
        }
        return;
    }

    // ----------------------------------------------------
    // 6. Animasi Hero Intro (Transform & Opacity Saja)
    // ----------------------------------------------------
    const introTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    introTl.fromTo('.hero-circle-amber',
        { scale: 0.35, opacity: 0 },
        { scale: 1, opacity: 0.85, duration: 0.8 }
    );
    introTl.fromTo('.hero-circle-gray',
        { scale: 0.35, opacity: 0 },
        { scale: 1, opacity: 0.18, duration: 0.8 },
        '-=0.65'
    );
    introTl.fromTo('.landing-pill-navbar',
        { y: -24, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.55 },
        '-=0.55'
    );
    introTl.fromTo('.hero-word',
        { y: '110%', opacity: 0 },
        {
            y: '0%',
            opacity: 1,
            duration: 0.6,
            stagger: 0.08,
            onComplete: () => {
                document.querySelector('.hero-amber-underline')?.classList.add('drawn');
            }
        },
        '-=0.35'
    );
    introTl.fromTo('.hero-subheadline, .hero-search-pill, .hero-chips-row',
        { y: 14, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.4, stagger: 0.06 },
        0.55
    );
    introTl.fromTo('.hero-book-item',
        { scale: 0.9, opacity: 0, y: 18 },
        { scale: 1, opacity: 1, y: 0, duration: 0.5, stagger: 0.07, clearProps: 'transform' },
        0.35
    );

    // Drift hanya untuk lingkaran latar dekoratif; buku hero tetap diam stabil agar mudah diklik
    if (isPointerFine) {
        gsap.to('.hero-circle-amber', { y: 18, duration: 5.5, repeat: -1, yoyo: true, ease: 'sine.inOut' });
        gsap.to('.hero-circle-gray', { y: -14, duration: 4.8, repeat: -1, yoyo: true, ease: 'sine.inOut' });
    }

    // ----------------------------------------------------
    // 7. Reveal saat Scroll, Counter Statistik, & Grid Buku
    // ----------------------------------------------------
    if (typeof ScrollTrigger !== 'undefined') {
        document.querySelectorAll('[data-reveal]').forEach(el => {
            const children = el.querySelectorAll('[data-reveal-child]');
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.92) {
                revealNow(el);
                children.forEach(revealNow);
                return;
            }
            if (children.length > 0) {
                revealNow(el);
                gsap.fromTo(children,
                    { y: 24, opacity: 0 },
                    {
                        y: 0, opacity: 1, duration: 0.6, stagger: 0.08, ease: 'power3.out',
                        scrollTrigger: { trigger: el, start: 'top 88%', once: true }
                    }
                );
            } else {
                gsap.fromTo(el,
                    { y: 24, opacity: 0 },
                    {
                        y: 0, opacity: 1, duration: 0.6, ease: 'power3.out',
                        scrollTrigger: { trigger: el, start: 'top 88%', once: true }
                    }
                );
            }
        });

        const statsSection = document.getElementById('statsSection');
        if (statsSection) {
            const countElements = statsSection.querySelectorAll('.stats-number[data-target]');
            ScrollTrigger.create({
                trigger: statsSection,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    countElements.forEach(counter => {
                        const targetVal = parseInt(counter.getAttribute('data-target'), 10) || 0;
                        const obj = { val: 0 };
                        gsap.to(obj, {
                            val: targetVal,
                            duration: 1.4,
                            ease: 'power2.out',
                            onUpdate: () => {
                                counter.textContent = Math.floor(obj.val).toLocaleString('id-ID');
                            }
                        });
                    });
                }
            });
        }

        const booksGrid = document.querySelector('.books-grid');
        if (booksGrid) {
            const cards = booksGrid.querySelectorAll('.landing-book-card');
            if (cards.length > 0) {
                const gridRect = booksGrid.getBoundingClientRect();
                if (gridRect.top < window.innerHeight * 0.92) {
                    cards.forEach(revealNow);
                } else {
                    gsap.fromTo(cards,
                        { y: 24, opacity: 0 },
                        {
                            y: 0, opacity: 1, duration: 0.6, stagger: 0.08, ease: 'power3.out',
                            scrollTrigger: { trigger: booksGrid, start: 'top 88%', once: true }
                        }
                    );
                }
            }
        }

        // ----------------------------------------------------
        // 8. Garis Waktu Empat Langkah (Linear terhadap Gulir)
        // ----------------------------------------------------
        if (stepsSection && timelineTrackLine && timelineFillLine && timelineFinishNode) {
            let isCompleted = false;
            let particlesSpawned = false;

            const triggerConfettiParticles = () => {
                if (particlesSpawned || !timelineParticlesContainer) return;
                particlesSpawned = true;
                const colors = ['#D88A22', '#E2D7C8', '#FAF6EE', '#1F1F1D'];
                for (let i = 0; i < 12; i++) {
                    const p = document.createElement('div');
                    p.className = 'timeline-particle';
                    p.setAttribute('aria-hidden', 'true');
                    if (i % 2 === 0) {
                        const size = 6 + (i % 3) * 2;
                        p.style.width = size + 'px';
                        p.style.height = size + 'px';
                        p.style.borderRadius = '50%';
                    } else {
                        p.style.width = '4px';
                        p.style.height = (10 + (i % 3) * 3) + 'px';
                        p.style.borderRadius = '2px';
                    }
                    p.style.backgroundColor = colors[i % colors.length];
                    timelineParticlesContainer.appendChild(p);

                    const targetX = (Math.random() - 0.5) * 160;
                    const peakY = -(45 + Math.random() * 65);
                    const fallY = 30 + Math.random() * 60;
                    const rot = (Math.random() - 0.5) * 540;

                    gsap.timeline({ onComplete: () => p.remove() })
                        .to(p, { x: targetX, y: peakY, rotation: rot * 0.5, duration: 0.45, ease: 'power2.out' })
                        .to(p, { y: fallY, rotation: rot, opacity: 0, duration: 0.75, ease: 'power2.in' });
                }
            };

            const playCompletionSequence = (instant = false) => {
                if (isCompleted) return;
                isCompleted = true;

                if (instant) {
                    if (timelineFinishNode) timelineFinishNode.classList.add('active-finish');
                    if (finishCheckIcon) gsap.set(finishCheckIcon, { opacity: 1, scale: 1 });
                    gsap.set('.node-check-badge', { opacity: 1, scale: 1 });
                    if (stepsStickyChip) {
                        stepsStickyChip.classList.add('all-steps-completed');
                        if (stepsStickyText) stepsStickyText.textContent = 'Semua langkah selesai';
                        if (stepsStickyIcon) stepsStickyIcon.className = 'bi bi-check-circle-fill me-1';
                    }
                    if (timelineClosingCard) {
                        timelineClosingCard.classList.add('active-closing');
                        gsap.set(timelineClosingCard, { opacity: 1, y: 0, scale: 1 });
                        gsap.set(['.closing-title', '.closing-subtitle', '.closing-action-btns'], { opacity: 1, y: 0 });
                        gsap.set('.closing-deco-circle', { scale: 1 });
                    }
                    return;
                }

                if (timelineFinishNode) {
                    timelineFinishNode.classList.add('active-finish');
                    gsap.fromTo(timelineFinishNode, { scale: 1 }, { scale: 1.25, duration: 0.2, yoyo: true, repeat: 1, ease: 'back.out(2)' });
                }
                if (finishCheckIcon) {
                    gsap.to(finishCheckIcon, { opacity: 1, scale: 1, duration: 0.2, ease: 'back.out(2)' });
                }
                const ring1 = document.querySelector('.finish-pulse-ring.ring-1');
                const ring2 = document.querySelector('.finish-pulse-ring.ring-2');
                if (ring1) gsap.fromTo(ring1, { scale: 1, opacity: 0.75 }, { scale: 2.4, opacity: 0, duration: 0.65, ease: 'power2.out' });
                if (ring2) gsap.fromTo(ring2, { scale: 1, opacity: 0.75 }, { scale: 2.4, opacity: 0, duration: 0.65, ease: 'power2.out', delay: 0.25 });

                gsap.to('.node-check-badge', { opacity: 1, scale: 1, duration: 0.25, stagger: 0.08, ease: 'back.out(2)' });

                if (stepsStickyChip) {
                    stepsStickyChip.classList.add('all-steps-completed');
                    if (stepsStickyText) stepsStickyText.textContent = 'Semua langkah selesai';
                    if (stepsStickyIcon) stepsStickyIcon.className = 'bi bi-check-circle-fill me-1';
                    gsap.killTweensOf(stepsStickyChip);
                    gsap.set(stepsStickyChip, { opacity: 1 });
                    gsap.to(stepsStickyChip, { opacity: 0, duration: 0.5, delay: 2.5 });
                }

                if (timelineClosingCard) {
                    timelineClosingCard.classList.add('active-closing');
                    gsap.to(timelineClosingCard, { opacity: 1, y: 0, scale: 1, duration: 0.4, ease: 'power2.out' });
                    gsap.fromTo(['.closing-title', '.closing-subtitle', '.closing-action-btns'], { opacity: 0.65, y: 10 }, { opacity: 1, y: 0, duration: 0.3, stagger: 0.08, ease: 'power2.out' });
                    gsap.to('.closing-deco-circle', { scale: 1, duration: 0.5, ease: 'back.out(1.5)' });
                    const sweep = document.querySelector('.btn-light-sweep');
                    if (sweep) gsap.fromTo(sweep, { x: '-100%' }, { x: '350%', duration: 0.75, ease: 'power1.inOut', delay: 0.2 });
                }

                triggerConfettiParticles();
            };

            const reverseCompletionSequence = () => {
                if (!isCompleted) return;
                isCompleted = false;

                if (timelineFinishNode) {
                    timelineFinishNode.classList.remove('active-finish');
                    gsap.set(timelineFinishNode, { scale: 0.65 });
                }
                if (finishCheckIcon) gsap.to(finishCheckIcon, { opacity: 0, scale: 0, duration: 0.15 });
                gsap.to('.node-check-badge', { opacity: 0, scale: 0, duration: 0.15, stagger: 0.04 });

                if (stepsStickyChip) {
                    gsap.killTweensOf(stepsStickyChip);
                    gsap.set(stepsStickyChip, { opacity: 1 });
                    stepsStickyChip.classList.remove('all-steps-completed');
                    if (stepsStickyText) stepsStickyText.textContent = 'Langkah 4 dari 4';
                    if (stepsStickyIcon) stepsStickyIcon.className = 'bi bi-clock-history text-amber me-1';
                }

                if (timelineClosingCard) {
                    timelineClosingCard.classList.remove('active-closing');
                    gsap.to(timelineClosingCard, { opacity: 0.55, y: 24, scale: 0.97, duration: 0.3, ease: 'power2.inOut' });
                    gsap.to('.closing-deco-circle', { scale: 0.6, duration: 0.3 });
                }
            };

            const updateTimeline = (progress) => {
                const p = Math.max(0, Math.min(1, progress));
                gsap.set(timelineFillLine, { scaleY: p });

                if (timelineTipDot) {
                    const trackHeight = timelineTrackLine.offsetHeight;
                    const dotY = p * trackHeight;
                    gsap.set(timelineTipDot, { y: dotY, opacity: p > 0.02 && p < 0.98 ? 1 : 0 });
                }

                let currentStepNum = 1;
                timelineItems.forEach((item, index) => {
                    const threshold = stepThresholds[index] ?? (index * 0.25);
                    if (p >= threshold) {
                        if (!item.classList.contains('active-step')) {
                            item.classList.add('active-step');
                        }
                        currentStepNum = index + 1;
                    } else {
                        item.classList.remove('active-step');
                    }
                });

                if (!isCompleted && stepsStickyText) {
                    stepsStickyText.textContent = `Langkah ${Math.min(currentStepNum, 4)} dari 4`;
                }

                if (p > 0.98) {
                    playCompletionSequence(false);
                } else if (p < 0.90) {
                    reverseCompletionSequence();
                }
            };

            const st = ScrollTrigger.create({
                trigger: timelineTrackLine,
                start: 'top 65%',
                endTrigger: timelineFinishNode,
                end: 'center 70%',
                scrub: true,
                invalidateOnRefresh: true,
                onRefresh: adjustTrackLineHeight,
                onUpdate: (self) => updateTimeline(self.progress)
            });

            updateTimeline(st.progress || 0);
            if ((st.progress || 0) > 0.98) {
                playCompletionSequence(true);
            }
        }

        // 9. Footer Giant Watermark
        const giantWatermark = document.getElementById('giantWatermark');
        const landingFooter = document.getElementById('landingFooter');
        if (giantWatermark && landingFooter) {
            gsap.fromTo(giantWatermark,
                { y: '35%' },
                {
                    y: '0%', ease: 'none',
                    scrollTrigger: { trigger: landingFooter, start: 'top bottom', end: 'bottom bottom', scrub: 1 }
                }
            );
        }

        // Sinkronisasi ScrollTrigger setelah halaman & font selesai dimuat
        const onLayoutStable = () => {
            adjustTrackLineHeight();
            ScrollTrigger.refresh();
            handleInitialHash();
        };

        window.addEventListener('load', onLayoutStable);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                adjustTrackLineHeight();
                ScrollTrigger.refresh();
            });
        }

        setTimeout(() => {
            adjustTrackLineHeight();
            ScrollTrigger.refresh();
            document.querySelectorAll('[data-reveal], [data-reveal-child], .landing-book-card').forEach(el => {
                const r = el.getBoundingClientRect();
                if (r.top < window.innerHeight * 0.95) {
                    revealNow(el);
                }
            });
        }, 500);
    }

    if (isPointerFine) {
        document.querySelectorAll('[data-magnetic], .magnetic-btn').forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.28;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.28;
                gsap.to(btn, { x: dx, y: dy, duration: 0.3, ease: 'power2.out' });
            });
            btn.addEventListener('mouseleave', () => {
                gsap.to(btn, { x: 0, y: 0, duration: 0.4, ease: 'power2.out' });
            });
        });
    }
});
