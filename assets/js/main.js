(function () {
    var toTop = document.querySelector('.to-top');
    if (toTop) {
        window.addEventListener('scroll', function () {
            toTop.classList.toggle('is-visible', window.scrollY > 350);
        });
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    var favoriteKey = 'eksitonFavorites';

    function getFavorites() {
        try {
            var parsed = JSON.parse(localStorage.getItem(favoriteKey) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function setFavorites(items) {
        localStorage.setItem(favoriteKey, JSON.stringify(items));
        updateFavoriteCounters();
        updateFavoriteButtons();
        renderFavoritesPage();
    }

    function updateFavoriteCounters() {
        var count = getFavorites().length;
        document.querySelectorAll('.js-favorites-count').forEach(function (counter) {
            counter.textContent = String(count);
        });
    }

    function getButtonData(button) {
        return {
            id: String(button.getAttribute('data-id') || ''),
            name: button.getAttribute('data-name') || 'Товар',
            sku: button.getAttribute('data-sku') || 'Без артикула',
            category: button.getAttribute('data-category') || 'Категория не указана',
            price: button.getAttribute('data-price') || 'по запросу',
            url: button.getAttribute('data-url') || '#'
        };
    }

    function updateFavoriteButtons() {
        var favorites = getFavorites();
        var ids = favorites.map(function (item) { return String(item.id); });

        document.querySelectorAll('.js-favorite').forEach(function (button) {
            var isAdded = ids.indexOf(String(button.getAttribute('data-id') || '')) !== -1;
            button.classList.toggle('is-added', isAdded);
            button.setAttribute('aria-pressed', isAdded ? 'true' : 'false');
            button.setAttribute('title', isAdded ? 'Убрать из избранного' : 'Добавить в избранное');

            if (button.classList.contains('favorite-heart')) {
                button.innerHTML = isAdded ? '♥' : '♡';
                button.setAttribute('aria-label', isAdded ? 'Убрать из избранного' : 'Добавить в избранное');
            } else {
                button.textContent = isAdded ? '♥ В избранном' : '♡ В избранное';
            }
        });
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.js-favorite');
        if (!button) return;

        var item = getButtonData(button);
        if (!item.id) return;

        var favorites = getFavorites();
        var exists = favorites.some(function (favorite) {
            return String(favorite.id) === item.id;
        });

        if (exists) {
            setFavorites(favorites.filter(function (favorite) {
                return String(favorite.id) !== item.id;
            }));
        } else {
            favorites.unshift(item);
            setFavorites(favorites);
        }
    });

    function renderFavoritesPage() {
        var list = document.querySelector('.js-favorite-list');
        var empty = document.querySelector('.js-favorite-empty');
        if (!list || !empty) return;

        var favorites = getFavorites();
        list.innerHTML = '';
        empty.style.display = favorites.length ? 'none' : 'block';

        favorites.forEach(function (item) {
            var card = document.createElement('article');
            card.className = 'favorite-card';
            card.innerHTML = '' +
                '<div class="favorite-card-icon">♡</div>' +
                '<div>' +
                    '<small>' + escapeHtml(item.sku) + ' · ' + escapeHtml(item.category) + '</small>' +
                    '<h2>' + escapeHtml(item.name) + '</h2>' +
                    '<p>' + escapeHtml(item.price) + '</p>' +
                '</div>' +
                '<div class="favorite-card-actions">' +
                    '<a href="' + escapeAttribute(item.url) + '">Открыть карточку</a>' +
                    '<button type="button" data-remove-id="' + escapeAttribute(item.id) + '">Удалить</button>' +
                '</div>';
            list.appendChild(card);
        });
    }

    document.addEventListener('click', function (event) {
        var removeButton = event.target.closest('[data-remove-id]');
        if (!removeButton) return;

        var id = String(removeButton.getAttribute('data-remove-id') || '');
        setFavorites(getFavorites().filter(function (item) {
            return String(item.id) !== id;
        }));
    });

    var clearButton = document.querySelector('.js-clear-favorites');
    if (clearButton) {
        clearButton.addEventListener('click', function () {
            setFavorites([]);
        });
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeAttribute(value) {
        return escapeHtml(value).replace(/`/g, '&#096;');
    }

    document.querySelectorAll('.thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.thumb').forEach(function (item) {
                item.classList.remove('active');
            });
            thumb.classList.add('active');
        });
    });

    updateFavoriteCounters();
    updateFavoriteButtons();
    renderFavoritesPage();
})();
