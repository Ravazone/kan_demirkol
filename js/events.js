document.addEventListener('DOMContentLoaded', function () {
    var toolbar = document.querySelector('[data-events-toolbar]');
    var list = document.querySelector('[data-events-list]');

    if (!toolbar || !list) {
        return;
    }

    var filterButtons = Array.from(toolbar.querySelectorAll('[data-events-filter]'));
    var emptyMessage = document.querySelector('[data-events-filter-empty]');
    var items = Array.from(list.querySelectorAll('[data-event-item]'));

    if (items.length === 0) {
        return;
    }

    function parseNumber(value) {
        if (value === '' || value === null || typeof value === 'undefined') {
            return null;
        }

        var number = Number(value);
        return Number.isFinite(number) ? number : null;
    }

    function statusGroup(status) {
        if (status === 'today') {
            return 0;
        }

        if (status === 'future') {
            return 1;
        }

        if (status === 'unknown') {
            return 2;
        }

        if (status === 'past') {
            return 3;
        }

        return 4;
    }

    function compareRecommended(a, b) {
        var groupDiff = statusGroup(a.dataset.status) - statusGroup(b.dataset.status);

        if (groupDiff !== 0) {
            return groupDiff;
        }

        var daysA = parseNumber(a.dataset.days);
        var daysB = parseNumber(b.dataset.days);

        if (daysA !== null && daysB !== null && daysA !== daysB) {
            if (a.dataset.status === 'past') {
                return daysB - daysA;
            }

            return daysA - daysB;
        }

        return parseNumber(a.dataset.sortOrder) - parseNumber(b.dataset.sortOrder);
    }

    function compareNearest(a, b) {
        var daysA = parseNumber(a.dataset.days);
        var daysB = parseNumber(b.dataset.days);

        if (daysA !== null && daysB !== null && daysA !== daysB) {
            return daysA - daysB;
        }

        if (daysA === null && daysB !== null) {
            return 1;
        }

        if (daysA !== null && daysB === null) {
            return -1;
        }

        return parseNumber(a.dataset.sortOrder) - parseNumber(b.dataset.sortOrder);
    }

    function comparePast(a, b) {
        var daysA = parseNumber(a.dataset.days);
        var daysB = parseNumber(b.dataset.days);

        if (daysA !== null && daysB !== null && daysA !== daysB) {
            return daysB - daysA;
        }

        return parseNumber(a.dataset.sortOrder) - parseNumber(b.dataset.sortOrder);
    }

    function applyFilter(filter) {
        var visibleItems = items.slice();

        if (filter === 'past') {
            visibleItems = visibleItems.filter(function (item) {
                return item.dataset.status === 'past';
            });
            visibleItems.sort(comparePast);
        } else if (filter === 'nearest') {
            visibleItems = visibleItems.filter(function (item) {
                return item.dataset.status !== 'past';
            });
            visibleItems.sort(compareNearest);
        } else {
            visibleItems.sort(compareRecommended);
        }

        items.forEach(function (item) {
            item.hidden = true;
        });

        visibleItems.forEach(function (item) {
            item.hidden = false;
            list.appendChild(item);
        });

        if (emptyMessage) {
            emptyMessage.hidden = visibleItems.length !== 0;
        }
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var filter = button.getAttribute('data-events-filter');

            filterButtons.forEach(function (btn) {
                var isActive = btn === button;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            applyFilter(filter);
        });
    });

    applyFilter('recommended');
});
