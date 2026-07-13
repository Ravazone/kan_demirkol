document.addEventListener('DOMContentLoaded', function () {
    var lightbox = document.querySelector('[data-media-lightbox]');
    var content = document.querySelector('[data-lightbox-content]');
    var thumbsWrap = document.querySelector('[data-lightbox-thumbs]');
    var prevBtn = document.querySelector('[data-lightbox-prev]');
    var nextBtn = document.querySelector('[data-lightbox-next]');

    if (!lightbox || !content) {
        return;
    }

    var triggers = Array.from(document.querySelectorAll('.media-lightbox-trigger'));
    var closeButtons = Array.from(lightbox.querySelectorAll('[data-lightbox-close]'));
    var items = [];
    var currentIndex = 0;
    var lastFocus = null;

    function getVideoThumb(embedUrl) {
        var match = String(embedUrl || '').match(/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/);

        if (match) {
            return 'https://img.youtube.com/vi/' + match[1] + '/hqdefault.jpg';
        }

        return '';
    }

    function buildItems() {
        items = triggers.map(function (trigger) {
            var type = trigger.getAttribute('data-lightbox-type') || 'image';
            var src = trigger.getAttribute('data-lightbox-src') || '';
            var thumb = trigger.getAttribute('data-lightbox-thumb') || '';
            var img = trigger.querySelector('img');

            if (!thumb && img) {
                thumb = img.getAttribute('src') || src;
            }

            if (!thumb && type === 'video') {
                thumb = getVideoThumb(src);
            }

            return {
                type: type,
                src: src,
                thumb: thumb,
                label: trigger.getAttribute('aria-label') || ''
            };
        }).filter(function (item) {
            return item.src !== '';
        });
    }

    function renderSlide(index) {
        var item = items[index];

        content.innerHTML = '';

        if (!item) {
            return;
        }

        if (item.type === 'video') {
            var videoWrap = document.createElement('div');
            videoWrap.className = 'media-lightbox-video';

            var iframe = document.createElement('iframe');
            iframe.src = item.src;
            iframe.title = item.label || 'Video';
            iframe.setAttribute('allowfullscreen', '');
            iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');

            videoWrap.appendChild(iframe);
            content.appendChild(videoWrap);
            return;
        }

        var img = document.createElement('img');
        img.src = item.src;
        img.alt = item.label || '';
        content.appendChild(img);
    }

    function renderThumbs() {
        if (!thumbsWrap) {
            return;
        }

        thumbsWrap.innerHTML = '';

        if (items.length <= 1) {
            thumbsWrap.hidden = true;
            lightbox.classList.remove('has-thumbs');
            return;
        }

        lightbox.classList.add('has-thumbs');
        thumbsWrap.hidden = false;

        items.forEach(function (item, index) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'media-lightbox-thumb' + (item.type === 'video' ? ' media-lightbox-thumb--video' : '');
            button.setAttribute('aria-label', item.label || ('Görsel ' + (index + 1)));
            button.setAttribute('data-lightbox-thumb-index', String(index));

            if (index === currentIndex) {
                button.classList.add('is-active');
            }

            if (item.thumb) {
                var thumbImg = document.createElement('img');
                thumbImg.src = item.thumb;
                thumbImg.alt = '';
                button.appendChild(thumbImg);
            } else if (item.type === 'video') {
                var videoLabel = document.createElement('span');
                videoLabel.className = 'media-lightbox-thumb-video-label';
                videoLabel.textContent = 'Video';
                button.appendChild(videoLabel);
            }

            button.addEventListener('click', function () {
                goTo(index);
            });

            thumbsWrap.appendChild(button);
        });
    }

    function updateNav() {
        var hasMultiple = items.length > 1;

        if (prevBtn) {
            prevBtn.hidden = !hasMultiple || currentIndex <= 0;
        }

        if (nextBtn) {
            nextBtn.hidden = !hasMultiple || currentIndex >= items.length - 1;
        }

        if (thumbsWrap) {
            Array.from(thumbsWrap.querySelectorAll('.media-lightbox-thumb')).forEach(function (button, index) {
                button.classList.toggle('is-active', index === currentIndex);
            });
        }
    }

    function goTo(index) {
        if (index < 0 || index >= items.length) {
            return;
        }

        currentIndex = index;
        renderSlide(currentIndex);
        updateNav();
    }

    function openLightbox(trigger) {
        buildItems();

        var triggerSrc = trigger.getAttribute('data-lightbox-src') || '';
        var triggerType = trigger.getAttribute('data-lightbox-type') || 'image';
        currentIndex = items.findIndex(function (item) {
            return item.src === triggerSrc && item.type === triggerType;
        });

        if (currentIndex < 0) {
            currentIndex = 0;
        }

        lastFocus = document.activeElement;
        renderSlide(currentIndex);
        renderThumbs();
        updateNav();

        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        var closeBtn = lightbox.querySelector('.media-lightbox-close');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function closeLightbox() {
        lightbox.hidden = true;
        lightbox.setAttribute('aria-hidden', 'true');
        lightbox.classList.remove('has-thumbs');
        content.innerHTML = '';

        if (thumbsWrap) {
            thumbsWrap.innerHTML = '';
            thumbsWrap.hidden = true;
        }

        document.body.style.overflow = '';

        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    }

    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            openLightbox(trigger);
        });
    });

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeLightbox);
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            goTo(currentIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            goTo(currentIndex + 1);
        });
    }

    document.addEventListener('keydown', function (event) {
        if (lightbox.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            closeLightbox();
            return;
        }

        if (event.key === 'ArrowLeft') {
            goTo(currentIndex - 1);
            return;
        }

        if (event.key === 'ArrowRight') {
            goTo(currentIndex + 1);
        }
    });
});
