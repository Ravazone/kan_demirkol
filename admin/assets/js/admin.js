document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initDropzones();
    initRepeaters();
    initTabs();
    initAdminForms();
    initPostsPage();
    initWorksPage();
    initNotebookPage();
    initRecommendationsPage();
    initEventsPage();
    initSliderPage();
});

function initSidebar() {
    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.querySelector('.admin-sidebar');

    if (!toggle || !sidebar) {
        return;
    }

    toggle.addEventListener('click', function () {
        sidebar.classList.toggle('is-open');
    });
}

function showToast(message, isError) {
    var toast = document.getElementById('adminToast');

    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.toggle('is-error', !!isError);
    toast.classList.add('is-visible');

    window.clearTimeout(showToast._timer);
    showToast._timer = window.setTimeout(function () {
        toast.classList.remove('is-visible');
    }, 3200);
}

function isItemActive(item) {
    return !item || item.active !== false;
}

function listItemClass(item) {
    return 'posts-list-item' + (isItemActive(item) ? '' : ' posts-list-item--inactive');
}

function activeSwitchHtml(prefix, index, item) {
    var active = isItemActive(item);

    return '<label class="admin-switch" title="' + (active ? 'Aktif — sitede görünür' : 'Pasif — sitede gizli') + '">' +
        '<input type="checkbox" class="admin-switch-input" data-' + prefix + '-toggle="' + index + '"' + (active ? ' checked' : '') + ' aria-label="Aktif pasif">' +
        '<span class="admin-switch-track" aria-hidden="true"></span>' +
        '</label>';
}

function setupActiveToggle(listEl, prefix, getItems, saveFn, rerender) {
    listEl.addEventListener('change', function (e) {
        var toggle = e.target.closest('[data-' + prefix + '-toggle]');

        if (!toggle) {
            return;
        }

        var items = getItems();
        var index = parseInt(toggle.getAttribute('data-' + prefix + '-toggle'), 10);

        if (!items[index]) {
            return;
        }

        var wasActive = isItemActive(items[index]);
        var nowActive = toggle.checked;

        items[index].active = nowActive;
        toggle.disabled = true;

        saveFn(items)
            .then(function () {
                rerender();
                showToast(nowActive ? 'Yayına alındı.' : 'Pasifleştirildi.');
            })
            .catch(function (err) {
                items[index].active = wasActive;
                rerender();
                showToast(err.message, true);
            });
    });
}

function initDropzones(root) {
    var scope = root || document;

    scope.querySelectorAll('[data-dropzone]').forEach(function (zone) {
        if (zone.dataset.dropzoneBound === '1') {
            return;
        }

        zone.dataset.dropzoneBound = '1';
        var input = zone.querySelector('input[type="hidden"]');
        var fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
        fileInput.hidden = true;
        zone.appendChild(fileInput);

        function setPreview(url) {
            var inner = zone.querySelector('.dropzone-inner');
            var placeholder = zone.querySelector('.dropzone-placeholder');
            var img = zone.querySelector('.dropzone-preview');

            if (!img) {
                img = document.createElement('img');
                img.className = 'dropzone-preview';
                img.alt = '';
                inner.insertBefore(img, inner.firstChild);
            }

            img.src = url;
            if (placeholder) {
                placeholder.classList.add('is-hidden');
            }
        }

        function upload(file) {
            var formData = new FormData();
            formData.append('file', file);
            formData.append('csrf', window.ADMIN.csrf);

            var folder = zone.getAttribute('data-upload-folder') || zone.dataset.uploadFolder || '';
            if (folder) {
                formData.append('folder', folder);
            }

            zone.classList.add('is-uploading');

            fetch(window.ADMIN.uploadUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data.ok) {
                        throw new Error(data.error || 'Yükleme başarısız.');
                    }

                    input.value = data.path;
                    setPreview(data.url);
                    showToast('Görsel yüklendi.');
                })
                .catch(function (err) {
                    showToast(err.message, true);
                })
                .finally(function () {
                    zone.classList.remove('is-uploading');
                });
        }

        zone.addEventListener('click', function () {
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files[0]) {
                upload(fileInput.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                zone.classList.remove('is-dragover');
            });
        });

        zone.addEventListener('drop', function (e) {
            var file = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files[0] : null;
            if (file) {
                upload(file);
            }
        });
    });
}

function initRepeaters() {
    document.querySelectorAll('[data-add-item]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.querySelector(btn.getAttribute('data-add-item'));
            var template = document.querySelector(btn.getAttribute('data-template'));

            if (!target || !template) {
                return;
            }

            var index = target.querySelectorAll('[data-repeater-item]').length;
            var html = template.innerHTML.replace(/__INDEX__/g, String(index));
            var wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            target.appendChild(wrap.firstElementChild);
            initDropzones();
            renumberRepeater(target);
        });
    });

    document.addEventListener('click', function (e) {
        var removeBtn = e.target.closest('[data-remove-item]');

        if (!removeBtn) {
            return;
        }

        var item = removeBtn.closest('[data-repeater-item]');
        var list = item && item.parentElement;

        if (item && list) {
            item.remove();
            renumberRepeater(list);
        }
    });
}

function renumberRepeater(list) {
    list.querySelectorAll('[data-repeater-item]').forEach(function (item, index) {
        var title = item.querySelector('[data-item-title]');
        if (title) {
            title.textContent = title.getAttribute('data-item-prefix') + ' ' + (index + 1);
        }
    });
}

function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach(function (group) {
        var tabs = group.querySelectorAll('[data-tab]');
        var panels = group.querySelectorAll('[data-tab-panel]');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var id = tab.getAttribute('data-tab');
                tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
                panels.forEach(function (p) {
                    p.classList.toggle('is-active', p.getAttribute('data-tab-panel') === id);
                });
            });
        });
    });
}

function initAdminForms() {
    document.querySelectorAll('[data-admin-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var section = form.getAttribute('data-section');
            var builder = form.getAttribute('data-builder');

            if (!section || !builder || typeof window[builder] !== 'function') {
                showToast('Form yapılandırması eksik.', true);
                return;
            }

            var payload = window[builder](form);
            var body = new FormData();
            body.append('section', section);
            body.append('payload', JSON.stringify(payload));
            body.append('csrf', window.ADMIN.csrf);

            var submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }

            fetch(window.ADMIN.saveUrl, {
                method: 'POST',
                body: body,
                credentials: 'same-origin'
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data.ok) {
                        throw new Error(data.error || 'Kayıt başarısız.');
                    }
                    showToast(data.message || 'Kaydedildi.');
                })
                .catch(function (err) {
                    showToast(err.message, true);
                })
                .finally(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                });
        });
    });
}

function val(form, name) {
    var el = form.querySelector('[name="' + name + '"]');
    return el ? el.value.trim() : '';
}

function lines(text) {
    return text.split(/\r?\n/).map(function (l) { return l.trim(); }).filter(Boolean);
}

function slugify(text) {
    var slug = String(text || '');
    slug = slug.replace(/İ/g, 'I').replace(/ı/g, 'i');
    slug = slug.toLowerCase();

    var map = {
        'ç': 'c', 'ğ': 'g', 'ö': 'o', 'ş': 's', 'ü': 'u'
    };

    Object.keys(map).forEach(function (key) {
        slug = slug.split(key).join(map[key]);
    });

    slug = slug.replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');

    return slug || 'icerik';
}

function resolveSlug(item, title, usedSlugs) {
    var existingSlug = String(item.slug || '').trim();

    if (existingSlug) {
        return uniqueSlug(existingSlug, usedSlugs);
    }

    return uniqueSlug(slugify(title), usedSlugs);
}

function uniqueSlug(base, usedSlugs) {
    var slug = base;
    var counter = 2;

    while (usedSlugs[slug]) {
        slug = base + '-' + counter;
        counter += 1;
    }

    usedSlugs[slug] = true;

    return slug;
}

window.buildAboutPayload = function (form) {
    return {
        image: val(form, 'image'),
        image_alt: val(form, 'image_alt'),
        paragraphs: lines(val(form, 'paragraphs')),
        quote: val(form, 'quote'),
        quote_sig: val(form, 'quote_sig')
    };
};

window.buildContactPayload = function (form) {
    return {
        email: val(form, 'email'),
        instagram: val(form, 'instagram'),
        facebook: val(form, 'facebook'),
        youtube: val(form, 'youtube'),
        twitter: val(form, 'twitter'),
        intro: val(form, 'intro'),
        footer_quote: val(form, 'footer_quote'),
        footer_quote_sig: val(form, 'footer_quote_sig'),
        newsletter_title: val(form, 'newsletter_title')
    };
};

window.buildPostsPayload = function (form) {
    var posts = [];
    var usedSlugs = {};

    form.querySelectorAll('[data-repeater-item]').forEach(function (item) {
        var title = item.querySelector('[name="title[]"]').value.trim();

        posts.push({
            slug: uniqueSlug(slugify(title), usedSlugs),
            date: item.querySelector('[name="date[]"]').value.trim(),
            title: title,
            excerpt: item.querySelector('[name="excerpt[]"]').value.trim(),
            image: item.querySelector('[name="image[]"]').value.trim(),
            content: lines(item.querySelector('[name="content[]"]').value)
        });
    });
    return posts;
};

function todayDateTr() {
    var now = new Date();
    var day = String(now.getDate()).padStart(2, '0');
    var month = String(now.getMonth() + 1).padStart(2, '0');
    var year = now.getFullYear();

    return day + '.' + month + '.' + year;
}

function escapeHtml(text) {
    return String(text || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function formFieldValue(form, name) {
    if (!form || !form.elements) {
        return '';
    }

    var field = form.elements.namedItem(name);

    if (!field) {
        return '';
    }

    return String(field.value || '').trim();
}

function normalizePosts(posts) {
    var usedSlugs = {};

    return posts.map(function (post) {
        var title = String(post.title || '').trim();

        return {
            slug: resolveSlug(post, title, usedSlugs),
            date: String(post.date || '').trim(),
            title: title,
            excerpt: String(post.excerpt || '').trim(),
            image: String(post.image || '').trim(),
            content: Array.isArray(post.content) ? post.content : lines(String(post.content || '')),
            active: post.active !== false
        };
    });
}

function normalizeWorks(works) {
    var usedSlugs = {};

    return works.map(function (work) {
        var title = String(work.title || '').trim();
        var isbn = String(work.isbn || '').trim();

        return {
            slug: resolveSlug(work, title, usedSlugs),
            title: title,
            genre: String(work.genre || '').trim(),
            year: String(work.year || '').trim(),
            cover: String(work.cover || '').trim(),
            desc: String(work.desc || '').trim(),
            publisher: String(work.publisher || '').trim(),
            pages: parseInt(work.pages, 10) || 0,
            isbn: isbn,
            quote: String(work.quote || '').trim(),
            content: Array.isArray(work.content) ? work.content : lines(String(work.content || '')),
            active: work.active !== false
        };
    });
}

function savePostsToServer(posts) {
    var body = new FormData();
    body.append('section', 'posts');
    body.append('payload', JSON.stringify(normalizePosts(posts)));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function normalizeHero(slides) {
    return slides.map(function (slide) {
        return {
            title: String(slide.title || '').trim(),
            subtitle: String(slide.subtitle || '').trim(),
            image: String(slide.image || '').trim(),
            post_slug: String(slide.post_slug || '').trim(),
            active: slide.active !== false
        };
    });
}

function saveHeroToServer(slides) {
    var body = new FormData();
    body.append('section', 'hero');
    body.append('payload', JSON.stringify(normalizeHero(slides)));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function heroLegacyCopy() {
    return window.ADMIN_HERO_LEGACY || {};
}

function heroSlideTitle(slide, index) {
    var legacy = heroLegacyCopy();
    var title = String(slide.title || '').trim();

    if (!title && index === 0 && Array.isArray(legacy.hero_title) && legacy.hero_title.length) {
        title = legacy.hero_title.join(' ');
    }

    if (!title) {
        title = String(slide.alt || '').trim();
    }

    if (!title) {
        title = 'Slide ' + (index + 1);
    }

    return title;
}

function heroSlideSubtitle(slide, index) {
    var legacy = heroLegacyCopy();
    var subtitle = String(slide.subtitle || '').trim();

    if (!subtitle && index === 0) {
        subtitle = String(legacy.hero_subtitle || '').trim();
    }

    return subtitle;
}

function saveWorksToServer(works) {
    var body = new FormData();
    body.append('section', 'works');
    body.append('payload', JSON.stringify(normalizeWorks(works)));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function normalizeNotebook(entries) {
    return entries.map(function (entry) {
        return {
            date: String(entry.date || '').trim(),
            image: String(entry.image || '').trim(),
            active: entry.active !== false
        };
    });
}

function saveNotebookToServer(entries) {
    var body = new FormData();
    body.append('section', 'notebook');
    body.append('payload', JSON.stringify(normalizeNotebook(entries)));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function normalizeFilms(films) {
    var usedSlugs = {};

    return films.map(function (film) {
        var title = String(film.title || '').trim();

        return {
            slug: resolveSlug(film, title, usedSlugs),
            title: title,
            director: String(film.director || '').trim(),
            year: String(film.year || '').trim(),
            country: String(film.country || '').trim(),
            duration: String(film.duration || '').trim(),
            image: String(film.image || '').trim(),
            note: String(film.note || '').trim(),
            quote: String(film.quote || '').trim(),
            content: Array.isArray(film.content) ? film.content : lines(String(film.content || '')),
            active: film.active !== false
        };
    });
}

function normalizeBooks(books) {
    var usedSlugs = {};

    return books.map(function (book) {
        var title = String(book.title || '').trim();

        return {
            slug: resolveSlug(book, title, usedSlugs),
            title: title,
            author: String(book.author || '').trim(),
            year: String(book.year || '').trim(),
            publisher: String(book.publisher || '').trim(),
            pages: parseInt(book.pages, 10) || 0,
            image: String(book.image || '').trim(),
            note: String(book.note || '').trim(),
            quote: String(book.quote || '').trim(),
            content: Array.isArray(book.content) ? book.content : lines(String(book.content || '')),
            active: book.active !== false
        };
    });
}

function saveRecommendationsToServer(films, books) {
    var body = new FormData();
    body.append('section', 'recommendations');
    body.append('payload', JSON.stringify({
        films: normalizeFilms(films),
        books: normalizeBooks(books)
    }));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function currentYear() {
    return String(new Date().getFullYear());
}

function setDropzoneImage(zone, path) {
    var input = zone.querySelector('input[type="hidden"]');
    var inner = zone.querySelector('.dropzone-inner');
    var placeholder = zone.querySelector('.dropzone-placeholder');
    var img = zone.querySelector('.dropzone-preview');

    input.value = path || '';

    if (!path) {
        if (img) {
            img.remove();
        }

        if (placeholder) {
            placeholder.classList.remove('is-hidden');
        }

        return;
    }

    if (!img) {
        img = document.createElement('img');
        img.className = 'dropzone-preview';
        img.alt = '';
        inner.insertBefore(img, inner.firstChild);
    }

    img.src = (window.ADMIN_PUBLIC_BASE || '') + '/' + path.replace(/^\//, '');

    if (placeholder) {
        placeholder.classList.add('is-hidden');
    }
}

function initPostsPage() {
    var page = document.querySelector('[data-posts-page]');

    if (!page) {
        return;
    }

    var posts = Array.isArray(window.ADMIN_POSTS) ? window.ADMIN_POSTS.slice() : [];
    var listEl = page.querySelector('[data-posts-list]');
    var modal = document.querySelector('[data-posts-modal]');
    var form = document.querySelector('[data-posts-form]');
    var modalTitle = document.querySelector('[data-posts-modal-title]');
    var saveBtn = document.querySelector('[data-posts-save]');
    var editingIndex = null;

    if (!listEl || !modal || !form) {
        return;
    }

    initDropzones(modal);

    function renderPostsList() {
        listEl.innerHTML = '';

        if (!posts.length) {
            listEl.innerHTML = '<p class="posts-list-empty" data-posts-empty>Henüz yazı eklenmemiş.</p>';
            return;
        }

        posts.forEach(function (post, index) {
            var item = document.createElement('article');
            item.className = listItemClass(post);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    '<span class="posts-list-date">' + escapeHtml(post.date || '') + '</span>' +
                    '<strong class="posts-list-title">' + escapeHtml(post.title || 'Başlıksız yazı') + '</strong>' +
                    (post.excerpt ? '<p class="posts-list-excerpt">' + escapeHtml(post.excerpt) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('posts', index, post) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-posts-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-posts-delete="' + index + '">Sil</button>' +
                '</div>';
            listEl.appendChild(item);
        });
    }

    function openModal(mode, index) {
        editingIndex = typeof index === 'number' ? index : null;
        form.reset();

        var dropzone = modal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && editingIndex !== null && posts[editingIndex]) {
            var post = posts[editingIndex];
            modalTitle.textContent = 'Yazı Düzenle';
            form.title.value = post.title || '';
            form.date.value = post.date || '';
            form.excerpt.value = post.excerpt || '';
            form.content.value = Array.isArray(post.content) ? post.content.join('\n') : (post.content || '');
            setDropzoneImage(dropzone, post.image || '');
        } else {
            modalTitle.textContent = 'Yazı Ekle';
            form.date.value = todayDateTr();
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        form.title.focus();
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('admin-modal-open');
        editingIndex = null;
    }

    page.querySelector('[data-posts-add]').addEventListener('click', function () {
        openModal('add');
    });

    modal.querySelectorAll('[data-posts-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    listEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-posts-edit]');
        var deleteBtn = e.target.closest('[data-posts-delete]');

        if (editBtn) {
            openModal('edit', parseInt(editBtn.getAttribute('data-posts-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-posts-delete'), 10);
            var post = posts[index];

            if (!post) {
                return;
            }

            if (!window.confirm('“' + (post.title || 'Bu yazı') + '” silinsin mi?')) {
                return;
            }

            posts.splice(index, 1);
            saveBtn.disabled = true;

            savePostsToServer(posts)
                .then(function (data) {
                    window.ADMIN_POSTS = posts.slice();
                    renderPostsList();
                    showToast(data.message || 'Yazı silindi.');
                })
                .catch(function (err) {
                    posts.splice(index, 0, post);
                    showToast(err.message, true);
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var title = form.title.value.trim();

        if (!title) {
            showToast('Başlık zorunludur.', true);
            return;
        }

        var postData = {
            title: title,
            date: form.date.value.trim() || todayDateTr(),
            excerpt: form.excerpt.value.trim(),
            image: formFieldValue(form, 'image'),
            content: lines(form.content.value)
        };

        var nextPosts = posts.slice();

        if (editingIndex !== null && nextPosts[editingIndex]) {
            postData.slug = nextPosts[editingIndex].slug || slugify(title);
            nextPosts[editingIndex] = Object.assign({}, nextPosts[editingIndex], postData);
        } else {
            postData.slug = slugify(title);
            postData.active = true;
            nextPosts.push(postData);
        }

        saveBtn.disabled = true;

        savePostsToServer(nextPosts)
            .then(function (data) {
                posts = normalizePosts(nextPosts);
                window.ADMIN_POSTS = posts.slice();
                renderPostsList();
                closeModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                saveBtn.disabled = false;
            });
    });

    renderPostsList();
    setupActiveToggle(listEl, 'posts', function () { return posts; }, savePostsToServer, function () {
        posts = normalizePosts(posts);
        window.ADMIN_POSTS = posts.slice();
        renderPostsList();
    });
}

function initWorksPage() {
    var page = document.querySelector('[data-works-page]');

    if (!page) {
        return;
    }

    var works = Array.isArray(window.ADMIN_WORKS) ? window.ADMIN_WORKS.slice() : [];
    var listEl = page.querySelector('[data-works-list]');
    var modal = document.querySelector('[data-works-modal]');
    var form = document.querySelector('[data-works-form]');
    var modalTitle = document.querySelector('[data-works-modal-title]');
    var saveBtn = document.querySelector('[data-works-save]');
    var editingIndex = null;

    if (!listEl || !modal || !form) {
        return;
    }

    initDropzones(modal);

    function renderWorksList() {
        listEl.innerHTML = '';

        if (!works.length) {
            listEl.innerHTML = '<p class="posts-list-empty" data-works-empty>Henüz eser eklenmemiş.</p>';
            return;
        }

        works.forEach(function (work, index) {
            var meta = [work.genre, work.year].filter(Boolean).join(' · ');
            var item = document.createElement('article');
            item.className = listItemClass(work);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    (meta ? '<span class="posts-list-date">' + escapeHtml(meta) + '</span>' : '') +
                    '<strong class="posts-list-title">' + escapeHtml(work.title || 'Başlıksız eser') + '</strong>' +
                    (work.desc ? '<p class="posts-list-excerpt">' + escapeHtml(work.desc) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('works', index, work) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-works-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-works-delete="' + index + '">Sil</button>' +
                '</div>';
            listEl.appendChild(item);
        });
    }

    function openModal(mode, index) {
        editingIndex = typeof index === 'number' ? index : null;
        form.reset();

        var dropzone = modal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && editingIndex !== null && works[editingIndex]) {
            var work = works[editingIndex];
            modalTitle.textContent = 'Eser Düzenle';
            form.title.value = work.title || '';
            form.genre.value = work.genre || '';
            form.year.value = work.year || '';
            form.desc.value = work.desc || '';
            form.publisher.value = work.publisher || '';
            form.pages.value = work.pages ? String(work.pages) : '';
            form.isbn.value = work.isbn || '';
            form.quote.value = work.quote || '';
            form.content.value = Array.isArray(work.content) ? work.content.join('\n') : (work.content || '');
            setDropzoneImage(dropzone, work.cover || '');
        } else {
            modalTitle.textContent = 'Eser Ekle';
            form.year.value = currentYear();
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        form.title.focus();
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('admin-modal-open');
        editingIndex = null;
    }

    page.querySelector('[data-works-add]').addEventListener('click', function () {
        openModal('add');
    });

    modal.querySelectorAll('[data-works-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    listEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-works-edit]');
        var deleteBtn = e.target.closest('[data-works-delete]');

        if (editBtn) {
            openModal('edit', parseInt(editBtn.getAttribute('data-works-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-works-delete'), 10);
            var work = works[index];

            if (!work) {
                return;
            }

            if (!window.confirm('“' + (work.title || 'Bu eser') + '” silinsin mi?')) {
                return;
            }

            works.splice(index, 1);
            saveBtn.disabled = true;

            saveWorksToServer(works)
                .then(function (data) {
                    window.ADMIN_WORKS = works.slice();
                    renderWorksList();
                    showToast(data.message || 'Eser silindi.');
                })
                .catch(function (err) {
                    works.splice(index, 0, work);
                    showToast(err.message, true);
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var title = form.title.value.trim();

        if (!title) {
            showToast('Başlık zorunludur.', true);
            return;
        }

        var workData = {
            title: title,
            genre: form.genre.value.trim(),
            year: form.year.value.trim() || currentYear(),
            cover: form.cover.value.trim(),
            desc: form.desc.value.trim(),
            publisher: form.publisher.value.trim(),
            pages: parseInt(form.pages.value, 10) || 0,
            isbn: form.isbn.value.trim(),
            quote: form.quote.value.trim(),
            content: lines(form.content.value)
        };

        var nextWorks = works.slice();

        if (editingIndex !== null && nextWorks[editingIndex]) {
            workData.slug = nextWorks[editingIndex].slug || slugify(title);
            nextWorks[editingIndex] = Object.assign({}, nextWorks[editingIndex], workData);
        } else {
            workData.slug = slugify(title);
            workData.active = true;
            nextWorks.push(workData);
        }

        saveBtn.disabled = true;

        saveWorksToServer(nextWorks)
            .then(function (data) {
                works = normalizeWorks(nextWorks);
                window.ADMIN_WORKS = works.slice();
                renderWorksList();
                closeModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                saveBtn.disabled = false;
            });
    });

    renderWorksList();
    setupActiveToggle(listEl, 'works', function () { return works; }, saveWorksToServer, function () {
        works = normalizeWorks(works);
        window.ADMIN_WORKS = works.slice();
        renderWorksList();
    });
}

function initNotebookPage() {
    var page = document.querySelector('[data-notebook-page]');

    if (!page) {
        return;
    }

    var entries = Array.isArray(window.ADMIN_NOTEBOOK) ? window.ADMIN_NOTEBOOK.slice() : [];
    var listEl = page.querySelector('[data-notebook-list]');
    var modal = document.querySelector('[data-notebook-modal]');
    var form = document.querySelector('[data-notebook-form]');
    var modalTitle = document.querySelector('[data-notebook-modal-title]');
    var saveBtn = document.querySelector('[data-notebook-save]');
    var editingIndex = null;

    if (!listEl || !modal || !form) {
        return;
    }

    initDropzones(modal);

    function renderNotebookList() {
        listEl.innerHTML = '';

        if (!entries.length) {
            listEl.innerHTML = '<p class="posts-list-empty" data-notebook-empty>Henüz not eklenmemiş.</p>';
            return;
        }

        entries.forEach(function (entry, index) {
            var item = document.createElement('article');
            item.className = listItemClass(entry);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    '<span class="posts-list-date">' + escapeHtml(entry.date || '') + '</span>' +
                    '<strong class="posts-list-title">' + escapeHtml(entry.image ? 'Görsel not' : 'Görsel yok') + '</strong>' +
                    (entry.image ? '<p class="posts-list-excerpt">' + escapeHtml(entry.image) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('notebook', index, entry) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-notebook-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-notebook-delete="' + index + '">Sil</button>' +
                '</div>';
            listEl.appendChild(item);
        });
    }

    function openModal(mode, index) {
        editingIndex = typeof index === 'number' ? index : null;
        form.reset();

        var dropzone = modal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && editingIndex !== null && entries[editingIndex]) {
            var entry = entries[editingIndex];
            modalTitle.textContent = 'Not Düzenle';
            form.date.value = entry.date || '';
            setDropzoneImage(dropzone, entry.image || '');
        } else {
            modalTitle.textContent = 'Not Ekle';
            form.date.value = todayDateTr();
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        form.date.focus();
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('admin-modal-open');
        editingIndex = null;
    }

    page.querySelector('[data-notebook-add]').addEventListener('click', function () {
        openModal('add');
    });

    modal.querySelectorAll('[data-notebook-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    listEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-notebook-edit]');
        var deleteBtn = e.target.closest('[data-notebook-delete]');

        if (editBtn) {
            openModal('edit', parseInt(editBtn.getAttribute('data-notebook-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-notebook-delete'), 10);
            var entry = entries[index];

            if (!entry) {
                return;
            }

            var label = entry.date || entry.image || 'Bu not';

            if (!window.confirm('“' + label + '” silinsin mi?')) {
                return;
            }

            entries.splice(index, 1);
            saveBtn.disabled = true;

            saveNotebookToServer(entries)
                .then(function (data) {
                    window.ADMIN_NOTEBOOK = entries.slice();
                    renderNotebookList();
                    showToast(data.message || 'Not silindi.');
                })
                .catch(function (err) {
                    entries.splice(index, 0, entry);
                    showToast(err.message, true);
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var image = formFieldValue(form, 'image');

        if (!image) {
            showToast('Görsel zorunludur.', true);
            return;
        }

        var entryData = {
            date: form.date.value.trim() || todayDateTr(),
            image: image
        };

        var nextEntries = entries.slice();

        if (editingIndex !== null && nextEntries[editingIndex]) {
            nextEntries[editingIndex] = Object.assign({}, nextEntries[editingIndex], entryData);
        } else {
            entryData.active = true;
            nextEntries.push(entryData);
        }

        saveBtn.disabled = true;

        saveNotebookToServer(nextEntries)
            .then(function (data) {
                entries = normalizeNotebook(nextEntries);
                window.ADMIN_NOTEBOOK = entries.slice();
                renderNotebookList();
                closeModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                saveBtn.disabled = false;
            });
    });

    renderNotebookList();
    setupActiveToggle(listEl, 'notebook', function () { return entries; }, saveNotebookToServer, function () {
        entries = normalizeNotebook(entries);
        window.ADMIN_NOTEBOOK = entries.slice();
        renderNotebookList();
    });
}

function initRecommendationsPage() {
    var page = document.querySelector('[data-recommendations-page]');

    if (!page) {
        return;
    }

    var films = Array.isArray(window.ADMIN_FILMS) ? window.ADMIN_FILMS.slice() : [];
    var books = Array.isArray(window.ADMIN_BOOKS) ? window.ADMIN_BOOKS.slice() : [];

    var filmsListEl = page.querySelector('[data-films-list]');
    var booksListEl = page.querySelector('[data-books-list]');
    var filmsModal = document.querySelector('[data-films-modal]');
    var booksModal = document.querySelector('[data-books-modal]');
    var filmsForm = document.querySelector('[data-films-form]');
    var booksForm = document.querySelector('[data-books-form]');
    var filmsModalTitle = document.querySelector('[data-films-modal-title]');
    var booksModalTitle = document.querySelector('[data-books-modal-title]');
    var filmsSaveBtn = document.querySelector('[data-films-save]');
    var booksSaveBtn = document.querySelector('[data-books-save]');
    var filmsEditingIndex = null;
    var booksEditingIndex = null;

    if (!filmsListEl || !booksListEl || !filmsModal || !booksModal || !filmsForm || !booksForm) {
        return;
    }

    initDropzones(filmsModal);
    initDropzones(booksModal);

    function renderFilmsList() {
        filmsListEl.innerHTML = '';

        if (!films.length) {
            filmsListEl.innerHTML = '<p class="posts-list-empty">Henüz film eklenmemiş.</p>';
            return;
        }

        films.forEach(function (film, index) {
            var meta = [film.director, film.year].filter(Boolean).join(' · ');
            var item = document.createElement('article');
            item.className = listItemClass(film);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    (meta ? '<span class="posts-list-date">' + escapeHtml(meta) + '</span>' : '') +
                    '<strong class="posts-list-title">' + escapeHtml(film.title || 'Başlıksız film') + '</strong>' +
                    (film.note ? '<p class="posts-list-excerpt">' + escapeHtml(film.note) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('films', index, film) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-films-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-films-delete="' + index + '">Sil</button>' +
                '</div>';
            filmsListEl.appendChild(item);
        });
    }

    function renderBooksList() {
        booksListEl.innerHTML = '';

        if (!books.length) {
            booksListEl.innerHTML = '<p class="posts-list-empty">Henüz kitap eklenmemiş.</p>';
            return;
        }

        books.forEach(function (book, index) {
            var meta = [book.author, book.year].filter(Boolean).join(' · ');
            var item = document.createElement('article');
            item.className = listItemClass(book);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    (meta ? '<span class="posts-list-date">' + escapeHtml(meta) + '</span>' : '') +
                    '<strong class="posts-list-title">' + escapeHtml(book.title || 'Başlıksız kitap') + '</strong>' +
                    (book.note ? '<p class="posts-list-excerpt">' + escapeHtml(book.note) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('books', index, book) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-books-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-books-delete="' + index + '">Sil</button>' +
                '</div>';
            booksListEl.appendChild(item);
        });
    }

    function openFilmsModal(mode, index) {
        filmsEditingIndex = typeof index === 'number' ? index : null;
        filmsForm.reset();

        var dropzone = filmsModal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && filmsEditingIndex !== null && films[filmsEditingIndex]) {
            var film = films[filmsEditingIndex];
            filmsModalTitle.textContent = 'Film Düzenle';
            filmsForm.title.value = film.title || '';
            filmsForm.director.value = film.director || '';
            filmsForm.year.value = film.year || '';
            filmsForm.country.value = film.country || '';
            filmsForm.duration.value = film.duration || '';
            filmsForm.note.value = film.note || '';
            filmsForm.quote.value = film.quote || '';
            filmsForm.content.value = Array.isArray(film.content) ? film.content.join('\n') : (film.content || '');
            setDropzoneImage(dropzone, film.image || '');
        } else {
            filmsModalTitle.textContent = 'Film Ekle';
            filmsForm.year.value = currentYear();
        }

        filmsModal.hidden = false;
        filmsModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        filmsForm.title.focus();
    }

    function openBooksModal(mode, index) {
        booksEditingIndex = typeof index === 'number' ? index : null;
        booksForm.reset();

        var dropzone = booksModal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && booksEditingIndex !== null && books[booksEditingIndex]) {
            var book = books[booksEditingIndex];
            booksModalTitle.textContent = 'Kitap Düzenle';
            booksForm.title.value = book.title || '';
            booksForm.author.value = book.author || '';
            booksForm.year.value = book.year || '';
            booksForm.publisher.value = book.publisher || '';
            booksForm.pages.value = book.pages ? String(book.pages) : '';
            booksForm.note.value = book.note || '';
            booksForm.quote.value = book.quote || '';
            booksForm.content.value = Array.isArray(book.content) ? book.content.join('\n') : (book.content || '');
            setDropzoneImage(dropzone, book.image || '');
        } else {
            booksModalTitle.textContent = 'Kitap Ekle';
            booksForm.year.value = currentYear();
        }

        booksModal.hidden = false;
        booksModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        booksForm.title.focus();
    }

    function closeFilmsModal() {
        filmsModal.hidden = true;
        filmsModal.setAttribute('aria-hidden', 'true');
        if (booksModal.hidden) {
            document.body.classList.remove('admin-modal-open');
        }
        filmsEditingIndex = null;
    }

    function closeBooksModal() {
        booksModal.hidden = true;
        booksModal.setAttribute('aria-hidden', 'true');
        if (filmsModal.hidden) {
            document.body.classList.remove('admin-modal-open');
        }
        booksEditingIndex = null;
    }

    page.querySelector('[data-films-add]').addEventListener('click', function () {
        openFilmsModal('add');
    });

    page.querySelector('[data-books-add]').addEventListener('click', function () {
        openBooksModal('add');
    });

    filmsModal.querySelectorAll('[data-films-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeFilmsModal);
    });

    booksModal.querySelectorAll('[data-books-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeBooksModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') {
            return;
        }

        if (!filmsModal.hidden) {
            closeFilmsModal();
        }

        if (!booksModal.hidden) {
            closeBooksModal();
        }
    });

    filmsListEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-films-edit]');
        var deleteBtn = e.target.closest('[data-films-delete]');

        if (editBtn) {
            openFilmsModal('edit', parseInt(editBtn.getAttribute('data-films-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-films-delete'), 10);
            var film = films[index];

            if (!film) {
                return;
            }

            if (!window.confirm('“' + (film.title || 'Bu film') + '” silinsin mi?')) {
                return;
            }

            films.splice(index, 1);
            filmsSaveBtn.disabled = true;

            saveRecommendationsToServer(films, books)
                .then(function (data) {
                    films = normalizeFilms(films);
                    window.ADMIN_FILMS = films.slice();
                    renderFilmsList();
                    showToast(data.message || 'Film silindi.');
                })
                .catch(function (err) {
                    films.splice(index, 0, film);
                    showToast(err.message, true);
                })
                .finally(function () {
                    filmsSaveBtn.disabled = false;
                });
        }
    });

    booksListEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-books-edit]');
        var deleteBtn = e.target.closest('[data-books-delete]');

        if (editBtn) {
            openBooksModal('edit', parseInt(editBtn.getAttribute('data-books-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-books-delete'), 10);
            var book = books[index];

            if (!book) {
                return;
            }

            if (!window.confirm('“' + (book.title || 'Bu kitap') + '” silinsin mi?')) {
                return;
            }

            books.splice(index, 1);
            booksSaveBtn.disabled = true;

            saveRecommendationsToServer(films, books)
                .then(function (data) {
                    books = normalizeBooks(books);
                    window.ADMIN_BOOKS = books.slice();
                    renderBooksList();
                    showToast(data.message || 'Kitap silindi.');
                })
                .catch(function (err) {
                    books.splice(index, 0, book);
                    showToast(err.message, true);
                })
                .finally(function () {
                    booksSaveBtn.disabled = false;
                });
        }
    });

    filmsForm.addEventListener('submit', function (e) {
        e.preventDefault();

        var title = filmsForm.title.value.trim();

        if (!title) {
            showToast('Başlık zorunludur.', true);
            return;
        }

        var filmData = {
            title: title,
            director: filmsForm.director.value.trim(),
            year: filmsForm.year.value.trim() || currentYear(),
            country: filmsForm.country.value.trim(),
            duration: filmsForm.duration.value.trim(),
            image: filmsForm.image.value.trim(),
            note: filmsForm.note.value.trim(),
            quote: filmsForm.quote.value.trim(),
            content: lines(filmsForm.content.value)
        };

        var nextFilms = films.slice();

        if (filmsEditingIndex !== null && nextFilms[filmsEditingIndex]) {
            filmData.slug = nextFilms[filmsEditingIndex].slug || slugify(title);
            nextFilms[filmsEditingIndex] = Object.assign({}, nextFilms[filmsEditingIndex], filmData);
        } else {
            filmData.slug = slugify(title);
            filmData.active = true;
            nextFilms.push(filmData);
        }

        filmsSaveBtn.disabled = true;

        saveRecommendationsToServer(nextFilms, books)
            .then(function (data) {
                films = normalizeFilms(nextFilms);
                window.ADMIN_FILMS = films.slice();
                renderFilmsList();
                closeFilmsModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                filmsSaveBtn.disabled = false;
            });
    });

    booksForm.addEventListener('submit', function (e) {
        e.preventDefault();

        var title = booksForm.title.value.trim();

        if (!title) {
            showToast('Başlık zorunludur.', true);
            return;
        }

        var bookData = {
            title: title,
            author: booksForm.author.value.trim(),
            year: booksForm.year.value.trim() || currentYear(),
            publisher: booksForm.publisher.value.trim(),
            pages: parseInt(booksForm.pages.value, 10) || 0,
            image: booksForm.image.value.trim(),
            note: booksForm.note.value.trim(),
            quote: booksForm.quote.value.trim(),
            content: lines(booksForm.content.value)
        };

        var nextBooks = books.slice();

        if (booksEditingIndex !== null && nextBooks[booksEditingIndex]) {
            bookData.slug = nextBooks[booksEditingIndex].slug || slugify(title);
            nextBooks[booksEditingIndex] = Object.assign({}, nextBooks[booksEditingIndex], bookData);
        } else {
            bookData.slug = slugify(title);
            bookData.active = true;
            nextBooks.push(bookData);
        }

        booksSaveBtn.disabled = true;

        saveRecommendationsToServer(films, nextBooks)
            .then(function (data) {
                books = normalizeBooks(nextBooks);
                window.ADMIN_BOOKS = books.slice();
                renderBooksList();
                closeBooksModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                booksSaveBtn.disabled = false;
            });
    });

    renderFilmsList();
    renderBooksList();
    setupActiveToggle(filmsListEl, 'films', function () { return films; }, function () {
        return saveRecommendationsToServer(films, books);
    }, function () {
        films = normalizeFilms(films);
        window.ADMIN_FILMS = films.slice();
        renderFilmsList();
    });
    setupActiveToggle(booksListEl, 'books', function () { return books; }, function () {
        return saveRecommendationsToServer(films, books);
    }, function () {
        books = normalizeBooks(books);
        window.ADMIN_BOOKS = books.slice();
        renderBooksList();
    });
}

function initSliderPage() {
    var page = document.querySelector('[data-slider-page]');

    if (!page) {
        return;
    }

    var slides = Array.isArray(window.ADMIN_HERO) ? window.ADMIN_HERO.slice() : [];
    var listEl = page.querySelector('[data-slider-list]');
    var modal = document.querySelector('[data-slider-modal]');
    var form = document.querySelector('[data-slider-form]');
    var modalTitle = document.querySelector('[data-slider-modal-title]');
    var saveBtn = document.querySelector('[data-slider-save]');
    var editingIndex = null;

    if (!listEl || !modal || !form) {
        return;
    }

    initDropzones(modal);

    function renderSliderList() {
        listEl.innerHTML = '';

        if (!slides.length) {
            listEl.innerHTML = '<p class="posts-list-empty">Henüz slide eklenmemiş.</p>';
            return;
        }

        slides.forEach(function (slide, index) {
            var title = heroSlideTitle(slide, index);
            var subtitle = heroSlideSubtitle(slide, index);
            var item = document.createElement('article');
            item.className = listItemClass(slide);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    '<strong class="posts-list-title">' + escapeHtml(title) + '</strong>' +
                    (subtitle ? '<p class="posts-list-excerpt">' + escapeHtml(subtitle) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('slider', index, slide) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-slider-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-slider-delete="' + index + '">Sil</button>' +
                '</div>';
            listEl.appendChild(item);
        });
    }

    function openModal(mode, index) {
        editingIndex = typeof index === 'number' ? index : null;
        form.reset();

        var dropzone = modal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && editingIndex !== null && slides[editingIndex]) {
            var slide = slides[editingIndex];
            modalTitle.textContent = 'Slide Düzenle';
            form.title.value = heroSlideTitle(slide, editingIndex);
            form.subtitle.value = heroSlideSubtitle(slide, editingIndex);
            form.post_slug.value = String(slide.post_slug || '');
            setDropzoneImage(dropzone, slide.image || '');
        } else {
            modalTitle.textContent = 'Slide Ekle';
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        form.title.focus();
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('admin-modal-open');
        editingIndex = null;
    }

    page.querySelector('[data-slider-add]').addEventListener('click', function () {
        openModal('add');
    });

    modal.querySelectorAll('[data-slider-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    listEl.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-slider-edit]');
        var deleteBtn = e.target.closest('[data-slider-delete]');

        if (editBtn) {
            openModal('edit', parseInt(editBtn.getAttribute('data-slider-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var index = parseInt(deleteBtn.getAttribute('data-slider-delete'), 10);
            var slide = slides[index];

            if (!slide) {
                return;
            }

            var label = heroSlideTitle(slide, index);

            if (!window.confirm('“' + label + '” silinsin mi?')) {
                return;
            }

            slides.splice(index, 1);
            saveBtn.disabled = true;

            saveHeroToServer(slides)
                .then(function (data) {
                    slides = normalizeHero(slides);
                    window.ADMIN_HERO = slides.slice();
                    renderSliderList();
                    showToast(data.message || 'Slide silindi.');
                })
                .catch(function (err) {
                    slides.splice(index, 0, slide);
                    showToast(err.message, true);
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var title = form.title.value.trim();

        if (!title) {
            showToast('Başlık zorunludur.', true);
            return;
        }

        var slideData = {
            title: title,
            subtitle: form.subtitle.value.trim(),
            image: formFieldValue(form, 'image'),
            post_slug: form.post_slug.value.trim()
        };

        var nextSlides = slides.slice();

        if (editingIndex !== null && nextSlides[editingIndex]) {
            nextSlides[editingIndex] = Object.assign({}, nextSlides[editingIndex], slideData);
        } else {
            slideData.active = true;
            nextSlides.push(slideData);
        }

        saveBtn.disabled = true;

        saveHeroToServer(nextSlides)
            .then(function (data) {
                slides = normalizeHero(nextSlides);
                window.ADMIN_HERO = slides.slice();
                renderSliderList();
                closeModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                saveBtn.disabled = false;
            });
    });

    renderSliderList();
    setupActiveToggle(listEl, 'slider', function () { return slides; }, saveHeroToServer, function () {
        slides = normalizeHero(slides);
        window.ADMIN_HERO = slides.slice();
        renderSliderList();
    });
}

function normalizeEvents(events) {
    var usedSlugs = {};

    return events.map(function (event) {
        var title = String(event.title || '').trim();
        var media = Array.isArray(event.media) ? event.media : [];
        var entryType = String(event.entry_type || '').trim();

        return {
            slug: resolveSlug(event, title, usedSlugs),
            title: title,
            date: String(event.date || '').trim(),
            location: String(event.location || '').trim(),
            image: String(event.image || '').trim(),
            note: String(event.note || '').trim(),
            entry_type: entryType === 'announcement' ? 'announcement' : 'event',
            media: media.map(function (item) {
                return {
                    type: String(item.type || 'image').trim() === 'video' ? 'video' : 'image',
                    url: String(item.url || '').trim()
                };
            }).filter(function (item) {
                return item.url !== '';
            }),
            content: Array.isArray(event.content) ? event.content : lines(String(event.content || '')),
            active: event.active !== false
        };
    });
}

function parseAdminEventDate(dateStr) {
    var match = String(dateStr || '').trim().match(/^(\d{1,2})[.\/](\d{1,2})[.\/](\d{4})$/);

    if (!match) {
        return null;
    }

    return new Date(parseInt(match[3], 10), parseInt(match[2], 10) - 1, parseInt(match[1], 10));
}

function adminEventDayOffset(dateStr) {
    var parsed = parseAdminEventDate(dateStr);

    if (!parsed) {
        return null;
    }

    var today = new Date();
    today.setHours(0, 0, 0, 0);
    parsed.setHours(0, 0, 0, 0);

    return Math.round((parsed.getTime() - today.getTime()) / 86400000);
}

function adminEventTimingLabel(dateStr) {
    var offset = adminEventDayOffset(dateStr);

    if (offset === null) {
        return 'Tarihsiz';
    }

    if (offset < 0) {
        return 'Geçmiş';
    }

    if (offset === 0) {
        return 'Bugün';
    }

    return 'Yaklaşan';
}

function adminEventIsPast(dateStr) {
    var offset = adminEventDayOffset(dateStr);
    return offset !== null && offset < 0;
}

function adminEventTypeLabel(entryType) {
    return entryType === 'announcement' ? 'Duyuru' : 'Etkinlik';
}

function mergeAdminEvents(past, upcoming) {
    var events = [];

    past.forEach(function (event) {
        events.push(Object.assign({}, event, {
            entry_type: event.entry_type === 'announcement' ? 'announcement' : 'event'
        }));
    });

    upcoming.forEach(function (event) {
        events.push(Object.assign({}, event, {
            entry_type: event.entry_type === 'event' ? 'event' : 'announcement'
        }));
    });

    return sortAdminEvents(events);
}

function sortAdminEvents(events) {
    return events.slice().sort(function (a, b) {
        function group(event) {
            var offset = adminEventDayOffset(event.date);

            if (offset === null) {
                return 2;
            }

            if (offset < 0) {
                return 3;
            }

            if (offset === 0) {
                return 0;
            }

            return 1;
        }

        var groupDiff = group(a) - group(b);

        if (groupDiff !== 0) {
            return groupDiff;
        }

        var offsetA = adminEventDayOffset(a.date);
        var offsetB = adminEventDayOffset(b.date);

        if (offsetA !== null && offsetB !== null && offsetA !== offsetB) {
            if (group(a) === 3) {
                return offsetB - offsetA;
            }

            return offsetA - offsetB;
        }

        return String(a.title || '').localeCompare(String(b.title || ''), 'tr');
    });
}

function splitAdminEventsByDate(events) {
    var past = [];
    var upcoming = [];

    events.forEach(function (event) {
        if (adminEventIsPast(event.date)) {
            past.push(event);
        } else {
            upcoming.push(event);
        }
    });

    return {
        past: past,
        upcoming: upcoming
    };
}

function saveEventsToServer(past, upcoming) {
    var body = new FormData();
    body.append('section', 'events');
    body.append('payload', JSON.stringify({
        past: normalizeEvents(past),
        upcoming: normalizeEvents(upcoming)
    }));
    body.append('csrf', window.ADMIN.csrf);

    return fetch(window.ADMIN.saveUrl, {
        method: 'POST',
        body: body,
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json();
    }).then(function (data) {
        if (!data.ok) {
            throw new Error(data.error || 'Kayıt başarısız.');
        }

        return data;
    });
}

function initEventsPage() {
    var page = document.querySelector('[data-events-page]');

    if (!page) {
        return;
    }

    var events = mergeAdminEvents(
        Array.isArray(window.ADMIN_EVENTS_PAST) ? window.ADMIN_EVENTS_PAST.slice() : [],
        Array.isArray(window.ADMIN_EVENTS_UPCOMING) ? window.ADMIN_EVENTS_UPCOMING.slice() : []
    );
    var listEl = page.querySelector('[data-events-list]');
    var modal = document.querySelector('[data-events-modal]');
    var form = document.querySelector('[data-events-form]');
    var modalTitle = document.querySelector('[data-events-modal-title]');
    var saveBtn = document.querySelector('[data-events-save]');
    var mediaListEl = form.querySelector('[data-events-media-list]');
    var editingIndex = null;

    if (!listEl || !modal || !form || !mediaListEl) {
        return;
    }

    initDropzones(modal);

    function publicBase() {
        return String(window.ADMIN_PUBLIC_BASE || '').replace(/\/$/, '');
    }

    function syncWindowEvents() {
        var split = splitAdminEventsByDate(events);
        window.ADMIN_EVENTS_PAST = normalizeEvents(split.past).slice();
        window.ADMIN_EVENTS_UPCOMING = normalizeEvents(split.upcoming).slice();
    }

    function persistEvents() {
        var split = splitAdminEventsByDate(events);
        return saveEventsToServer(split.past, split.upcoming).then(function (data) {
            events = sortAdminEvents(normalizeEvents(events));
            syncWindowEvents();
            renderEventsList();
            return data;
        });
    }

    function renderEventsList() {
        listEl.innerHTML = '';

        if (!events.length) {
            listEl.innerHTML = '<p class="posts-list-empty">Henüz kayıt eklenmemiş.</p>';
            return;
        }

        events.forEach(function (event, index) {
            var meta = [event.date, event.location].filter(Boolean).join(' · ');
            var isPast = adminEventIsPast(event.date);
            var timingLabel = adminEventTimingLabel(event.date);
            var typeLabel = adminEventTypeLabel(event.entry_type);
            var item = document.createElement('article');
            item.className = listItemClass(event);
            item.innerHTML =
                '<div class="posts-list-main">' +
                    '<div class="posts-list-tags">' +
                        '<span class="admin-tag admin-tag--type">' + escapeHtml(typeLabel) + '</span>' +
                        '<span class="admin-tag admin-tag--timing' + (isPast ? ' admin-tag--past' : '') + '">' + escapeHtml(timingLabel) + '</span>' +
                    '</div>' +
                    (meta ? '<span class="posts-list-date">' + escapeHtml(meta) + '</span>' : '') +
                    '<strong class="posts-list-title">' + escapeHtml(event.title || 'Başlıksız kayıt') + '</strong>' +
                    (event.note ? '<p class="posts-list-excerpt">' + escapeHtml(event.note) + '</p>' : '') +
                '</div>' +
                '<div class="posts-list-actions">' +
                    activeSwitchHtml('events', index, event) +
                    '<button type="button" class="btn btn-secondary btn-sm" data-events-edit="' + index + '">Düzenle</button>' +
                    '<button type="button" class="btn btn-danger btn-sm" data-events-delete="' + index + '">Sil</button>' +
                '</div>';
            listEl.appendChild(item);
        });
    }

    function renderMediaList(media) {
        mediaListEl.innerHTML = '';

        (media || []).forEach(function (item) {
            if (item.type === 'video') {
                addVideoRow(item.url || '');
            } else {
                addPhotoRow(item.url || '');
            }
        });
    }

    function addPhotoRow(path) {
        var row = document.createElement('div');
        row.className = 'media-gallery-item';
        row.innerHTML =
            '<div class="dropzone dropzone--compact" data-dropzone data-target="media-image" data-upload-folder="etkinlikler">' +
                '<input type="hidden" name="media-image" value="' + escapeHtml(path || '') + '">' +
                '<div class="dropzone-inner">' +
                    (path ? '<img src="' + escapeHtml(publicBase() + '/' + path.replace(/^\//, '')) + '" alt="" class="dropzone-preview">' : '') +
                    '<div class="dropzone-placeholder' + (path ? ' is-hidden' : '') + '">' +
                        '<span class="dropzone-icon">⬆</span>' +
                        '<p>Fotoğraf yükle</p>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn btn-ghost btn-sm" data-media-remove>Kaldır</button>';
        mediaListEl.appendChild(row);
        initDropzones(row);
    }

    function addVideoRow(url) {
        var row = document.createElement('div');
        row.className = 'media-gallery-item media-gallery-item--video';
        row.innerHTML =
            '<label class="admin-field" style="flex:1;margin:0;">' +
                '<span class="admin-label">Video URL (YouTube / Vimeo)</span>' +
                '<input class="admin-input" type="url" name="media-video" value="' + escapeHtml(url || '') + '" placeholder="https://www.youtube.com/watch?v=...">' +
            '</label>' +
            '<button type="button" class="btn btn-ghost btn-sm" data-media-remove>Kaldır</button>';
        mediaListEl.appendChild(row);
    }

    function collectMedia() {
        var media = [];

        mediaListEl.querySelectorAll('.media-gallery-item').forEach(function (row) {
            var videoInput = row.querySelector('input[name="media-video"]');

            if (videoInput) {
                var videoUrl = String(videoInput.value || '').trim();

                if (videoUrl !== '') {
                    media.push({ type: 'video', url: videoUrl });
                }

                return;
            }

            var imageInput = row.querySelector('input[name="media-image"]');
            var imageUrl = imageInput ? String(imageInput.value || '').trim() : '';

            if (imageUrl !== '') {
                media.push({ type: 'image', url: imageUrl });
            }
        });

        return media;
    }

    function openModal(mode, index) {
        editingIndex = typeof index === 'number' ? index : null;
        form.reset();
        renderMediaList([]);

        var dropzone = modal.querySelector('[data-dropzone]');
        setDropzoneImage(dropzone, '');

        if (mode === 'edit' && editingIndex !== null && events[editingIndex]) {
            var event = events[editingIndex];

            modalTitle.textContent = 'Kayıt Düzenle';
            form.entry_type.value = event.entry_type === 'announcement' ? 'announcement' : 'event';
            form.title.value = event.title || '';
            form.date.value = event.date || '';
            form.location.value = event.location || '';
            form.note.value = event.note || '';
            form.content.value = Array.isArray(event.content) ? event.content.join('\n') : (event.content || '');
            setDropzoneImage(dropzone, event.image || '');
            renderMediaList(event.media || []);
        } else {
            modalTitle.textContent = 'Kayıt Ekle';
            form.entry_type.value = 'event';
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-open');
        form.title.focus();
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('admin-modal-open');
        editingIndex = null;
    }

    function handleListClick(e) {
        var editBtn = e.target.closest('[data-events-edit]');
        var deleteBtn = e.target.closest('[data-events-delete]');

        if (editBtn) {
            openModal('edit', parseInt(editBtn.getAttribute('data-events-edit'), 10));
            return;
        }

        if (deleteBtn) {
            var deleteIndex = parseInt(deleteBtn.getAttribute('data-events-delete'), 10);
            var event = events[deleteIndex];

            if (!event) {
                return;
            }

            if (!window.confirm('“' + (event.title || 'Bu kayıt') + '” silinsin mi?')) {
                return;
            }

            events.splice(deleteIndex, 1);
            saveBtn.disabled = true;

            persistEvents()
                .then(function (data) {
                    showToast(data.message || 'Silindi.');
                })
                .catch(function (err) {
                    events.splice(deleteIndex, 0, event);
                    renderEventsList();
                    showToast(err.message, true);
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        }
    }

    page.querySelector('[data-events-add]').addEventListener('click', function () {
        openModal('add');
    });

    modal.querySelectorAll('[data-events-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    form.querySelector('[data-events-add-photo]').addEventListener('click', function () {
        addPhotoRow('');
    });

    form.querySelector('[data-events-add-video]').addEventListener('click', function () {
        addVideoRow('');
    });

    mediaListEl.addEventListener('click', function (e) {
        var removeBtn = e.target.closest('[data-media-remove]');

        if (removeBtn) {
            var row = removeBtn.closest('.media-gallery-item');

            if (row) {
                row.remove();
            }
        }
    });

    listEl.addEventListener('click', handleListClick);

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var eventData = {
            slug: editingIndex !== null && events[editingIndex] ? events[editingIndex].slug : '',
            title: String(form.title.value || '').trim(),
            date: String(form.date.value || '').trim(),
            location: String(form.location.value || '').trim(),
            image: formFieldValue(form, 'image'),
            note: String(form.note.value || '').trim(),
            entry_type: String(form.entry_type.value || 'event').trim() === 'announcement' ? 'announcement' : 'event',
            media: collectMedia(),
            content: lines(String(form.content.value || '')),
            active: editingIndex !== null && events[editingIndex] ? events[editingIndex].active !== false : true
        };

        if (!eventData.title) {
            showToast('Başlık gerekli.', true);
            return;
        }

        if (editingIndex !== null) {
            events[editingIndex] = eventData;
        } else {
            events.push(eventData);
        }

        events = sortAdminEvents(events);
        saveBtn.disabled = true;

        persistEvents()
            .then(function (data) {
                closeModal();
                showToast(data.message || 'Kaydedildi.');
            })
            .catch(function (err) {
                showToast(err.message, true);
            })
            .finally(function () {
                saveBtn.disabled = false;
            });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    renderEventsList();

    setupActiveToggle(listEl, 'events', function () { return events; }, persistEvents, function () {
        events = sortAdminEvents(normalizeEvents(events));
        syncWindowEvents();
        renderEventsList();
    });
}

