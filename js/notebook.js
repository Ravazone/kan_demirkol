document.addEventListener('DOMContentLoaded', function () {
    if (typeof St === 'undefined' || !St.PageFlip) {
        return;
    }

    var root = document.querySelector('[data-notebook]');
    var bookHost = document.querySelector('[data-book-host]');
    var prevBtn = document.querySelector('[data-book-prev]');
    var nextBtn = document.querySelector('[data-book-next]');
    var counter = document.querySelector('[data-book-counter]');

    if (!root || !bookHost) {
        return;
    }

    var templates = Array.from(bookHost.querySelectorAll('.book-page')).map(function (page) {
        return page.outerHTML;
    });

    if (templates.length === 0) {
        return;
    }

    var pageFlip = null;
    var resizeTimer = null;
    var currentPage = 0;

    function getBookConfig() {
        var vw = window.innerWidth;

        if (vw <= 768) {
            var mobileWidth = Math.min(vw * 0.88, 390);
            return {
                mode: 'mobile',
                width: Math.round(mobileWidth),
                height: Math.round(mobileWidth * 1.38),
                usePortrait: true
            };
        }

        if (vw <= 1024) {
            var tabletTotal = vw * 0.86;
            var tabletPage = tabletTotal / 2;
            return {
                mode: 'tablet',
                width: Math.round(tabletPage),
                height: Math.round(tabletPage * 1.38),
                usePortrait: false
            };
        }

        var desktopTotal = Math.min(vw * 0.72, 1100);
        var desktopPage = desktopTotal / 2;
        return {
            mode: 'desktop',
            width: Math.round(desktopPage),
            height: Math.round(desktopPage * 1.38),
            usePortrait: false
        };
    }

    function ensureHost() {
        if (bookHost && bookHost.isConnected) {
            return bookHost;
        }

        bookHost = document.createElement('div');
        bookHost.className = 'book-host';
        bookHost.setAttribute('data-book-host', '');

        var stage = root.querySelector('.book-stage');
        if (stage) {
            stage.insertBefore(bookHost, nextBtn || null);
        }

        return bookHost;
    }

    function buildPages() {
        ensureHost();
        bookHost.innerHTML = templates.join('');
        return Array.from(bookHost.querySelectorAll('.book-page'));
    }

    function applyMode(config) {
        root.classList.toggle('is-mobile', config.mode === 'mobile');
        root.classList.toggle('is-tablet', config.mode === 'tablet');
        root.classList.toggle('is-desktop', config.mode === 'desktop');
        root.style.setProperty('--book-page-width', config.width + 'px');
        root.style.setProperty('--book-page-height', config.height + 'px');
        root.style.setProperty('--book-spread-width', (config.usePortrait ? config.width : config.width * 2) + 'px');
    }

    function updateUi(index) {
        var total = pageFlip ? pageFlip.getPageCount() : templates.length;

        if (counter) {
            counter.textContent = (index + 1) + ' / ' + total;
        }

        if (prevBtn) {
            prevBtn.disabled = index <= 0;
        }

        if (nextBtn) {
            nextBtn.disabled = index >= total - 1 || total <= 1;
        }
    }

    function destroyBook() {
        if (!pageFlip) {
            return;
        }

        currentPage = pageFlip.getCurrentPageIndex();
        pageFlip.destroy();
        pageFlip = null;
    }

    function initBook() {
        var config = getBookConfig();
        var targetPage = currentPage;

        destroyBook();
        applyMode(config);

        var pages = buildPages();

        pageFlip = new St.PageFlip(bookHost, {
            width: config.width,
            height: config.height,
            size: 'fixed',
            minWidth: config.width,
            maxWidth: config.width,
            minHeight: config.height,
            maxHeight: config.height,
            usePortrait: config.usePortrait,
            showCover: false,
            drawShadow: true,
            maxShadowOpacity: 0.35,
            flippingTime: 900,
            autoSize: false,
            mobileScrollSupport: false,
            swipeDistance: config.usePortrait ? 24 : 30,
            clickEventForward: true,
            useMouseEvents: true,
            showPageCorners: true,
            disableFlipByClick: false,
            startZIndex: 20
        });

        pageFlip.loadFromHTML(pages);

        pageFlip.on('init', function () {
            currentPage = Math.min(targetPage, pageFlip.getPageCount() - 1);
            if (currentPage > 0) {
                pageFlip.turnToPage(currentPage);
            }
            updateUi(currentPage);
        });

        pageFlip.on('flip', function (event) {
            currentPage = event.data;
            updateUi(currentPage);
        });

        pageFlip.on('changeState', function () {
            updateUi(pageFlip.getCurrentPageIndex());
        });

        updateUi(Math.min(targetPage, pages.length - 1));
    }

    function scheduleResize() {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(initBook, 300);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (pageFlip) {
                pageFlip.flipPrev('bottom');
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (pageFlip) {
                pageFlip.flipNext('bottom');
            }
        });
    }

    templates.forEach(function (html) {
        var temp = document.createElement('div');
        temp.innerHTML = html;
        temp.querySelectorAll('img').forEach(function (img) {
            if (img.src) {
                var preload = new Image();
                preload.src = img.src;
            }
        });
    });

    window.addEventListener('resize', scheduleResize);
    window.addEventListener('orientationchange', scheduleResize);

    initBook();
});
