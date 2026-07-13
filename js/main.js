document.addEventListener('DOMContentLoaded', function () {
    document.body.style.overflow = '';

    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            const isOpen = mainNav.classList.toggle('open');
            navToggle.classList.toggle('active');
            navToggle.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('open');
                navToggle.classList.remove('active');
                navToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });
    }

    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const input = newsletterForm.querySelector('input[type="email"]');
            if (input && input.value.trim()) {
                alert('Teşekkürler! Abonelik talebiniz alındı.');
                input.value = '';
            }
        });
    }

    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider) {
        const slides = heroSlider.querySelectorAll('.hero-slide');
        const dots = heroSlider.querySelectorAll('.hero-dot');
        let current = 0;
        let timer = null;
        const intervalMs = 6000;
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const titleEl = heroSlider.querySelector('[data-hero-title]');
        const subtitleEl = heroSlider.querySelector('[data-hero-subtitle]');
        const ctaEl = heroSlider.querySelector('[data-hero-cta]');

        function updateHeroCopy(index) {
            const slide = slides[index];

            if (!slide) {
                return;
            }

            if (titleEl) {
                titleEl.textContent = slide.dataset.title || '';
            }

            if (subtitleEl) {
                subtitleEl.textContent = slide.dataset.subtitle || '';
            }

            if (ctaEl) {
                const postUrl = slide.dataset.postUrl || '';

                if (postUrl) {
                    ctaEl.href = postUrl;
                    ctaEl.hidden = false;
                } else {
                    ctaEl.hidden = true;
                }
            }
        }

        function goTo(index) {
            if (!slides.length) {
                return;
            }

            slides[current].classList.remove('is-active');
            if (dots[current]) {
                dots[current].classList.remove('is-active');
                dots[current].setAttribute('aria-selected', 'false');
            }

            current = (index + slides.length) % slides.length;

            slides[current].classList.add('is-active');
            if (dots[current]) {
                dots[current].classList.add('is-active');
                dots[current].setAttribute('aria-selected', 'true');
            }

            updateHeroCopy(current);
        }

        function nextSlide() {
            goTo(current + 1);
        }

        function startSlider() {
            if (prefersReducedMotion || slides.length < 2) {
                return;
            }

            stopSlider();
            timer = window.setInterval(nextSlide, intervalMs);
        }

        function stopSlider() {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        dots.forEach(function (dot, index) {
            dot.addEventListener('click', function () {
                goTo(index);
                startSlider();
            });
        });

        heroSlider.addEventListener('mouseenter', stopSlider);
        heroSlider.addEventListener('mouseleave', startSlider);
        heroSlider.addEventListener('focusin', stopSlider);
        heroSlider.addEventListener('focusout', startSlider);

        startSlider();
    }

    document.querySelectorAll('[data-share-copy]:not([data-share-instagram])').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-share-copy') || window.location.href;

            function markCopied() {
                btn.classList.add('is-copied');
                var label = btn.querySelector('span');
                var original = label ? label.textContent : btn.textContent;

                if (label) {
                    label.textContent = 'Kopyalandı';
                } else {
                    btn.textContent = 'Kopyalandı';
                }

                window.setTimeout(function () {
                    btn.classList.remove('is-copied');

                    if (label) {
                        label.textContent = original;
                    } else {
                        btn.textContent = original;
                    }
                }, 1800);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(markCopied).catch(function () {
                    window.prompt('Bağlantıyı kopyalayın:', url);
                });
            } else {
                window.prompt('Bağlantıyı kopyalayın:', url);
            }
        });
    });

    function markShareButtonCopied(btn, message) {
        btn.classList.add('is-copied');
        var label = btn.querySelector('span');
        var original = label ? label.textContent : btn.textContent;
        var nextLabel = message || 'Kopyalandı';

        if (label) {
            label.textContent = nextLabel;
        } else {
            btn.textContent = nextLabel;
        }

        window.setTimeout(function () {
            btn.classList.remove('is-copied');

            if (label) {
                label.textContent = original;
            } else {
                btn.textContent = original;
            }
        }, 2200);
    }

    function showShareToast(message) {
        var existing = document.querySelector('.share-toast');
        if (existing) {
            existing.remove();
        }

        var toast = document.createElement('div');
        toast.className = 'share-toast';
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        document.body.appendChild(toast);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                toast.remove();
            }, 300);
        }, 3200);
    }

    function openInstagramShare() {
        var webUrl = 'https://www.instagram.com/';
        var ua = (navigator.userAgent || '').toLowerCase();
        var isAndroid = ua.indexOf('android') !== -1;
        var isIOS = /iphone|ipad|ipod/.test(ua);
        var isMobile = isAndroid || isIOS;

        function openWeb() {
            window.open(webUrl, '_blank', 'noopener,noreferrer');
        }

        function tryDeepLink(appUrl) {
            if (!isMobile) {
                openWeb();
                return;
            }

            var opened = false;
            var timer = null;

            function markOpened() {
                opened = true;
                cleanup();
            }

            function onVisibility() {
                if (document.hidden) {
                    markOpened();
                }
            }

            function cleanup() {
                document.removeEventListener('visibilitychange', onVisibility);
                window.removeEventListener('pagehide', markOpened);
                window.removeEventListener('blur', markOpened);

                if (timer) {
                    window.clearTimeout(timer);
                    timer = null;
                }
            }

            document.addEventListener('visibilitychange', onVisibility);
            window.addEventListener('pagehide', markOpened);
            window.addEventListener('blur', markOpened);

            window.location.href = appUrl;

            timer = window.setTimeout(function () {
                cleanup();

                if (!opened) {
                    openWeb();
                }
            }, 2200);
        }

        if (isAndroid) {
            var fallback = encodeURIComponent(webUrl);
            tryDeepLink(
                'intent://library#Intent;package=com.instagram.android;scheme=instagram;S.browser_fallback_url=' + fallback + ';end'
            );
            return;
        }

        if (isIOS) {
            tryDeepLink('instagram://library');
            return;
        }

        openWeb();
    }

    document.querySelectorAll('[data-share-instagram]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-share-copy') || window.location.href;

            function afterCopy() {
                markShareButtonCopied(btn, 'Kopyalandı');
                showShareToast('Bağlantı kopyalandı. Instagram\'da gönderi oluştururken yapıştırın.');
                openInstagramShare();
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(afterCopy).catch(function () {
                    window.prompt('Bağlantıyı kopyalayın:', url);
                    afterCopy();
                });
            } else {
                window.prompt('Bağlantıyı kopyalayın:', url);
                afterCopy();
            }
        });
    });
});
