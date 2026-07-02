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

    document.querySelectorAll('[data-share-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-share-copy') || window.location.href;

            function markCopied() {
                btn.classList.add('is-copied');
                var original = btn.textContent;
                btn.textContent = 'Kopyalandı';

                window.setTimeout(function () {
                    btn.classList.remove('is-copied');
                    btn.textContent = original;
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
});
