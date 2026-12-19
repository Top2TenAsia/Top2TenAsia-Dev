(function () {
  var STORAGE_KEY = 't2t_saved_watchlist_v1';

  function loadList() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function saveList(list) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
    } catch (e) {}
  }

  function isSaved(url) {
    return loadList().some(function (item) { return item.url === url; });
  }

  function toggleItem(item) {
    var list = loadList();
    var exists = list.some(function (x) { return x.url === item.url; });
    if (exists) {
      list = list.filter(function (x) { return x.url !== item.url; });
    } else {
      list.unshift({
        title: item.title || document.title,
        url: item.url,
        category: item.category || 'K-Drama',
        savedAt: new Date().toISOString().slice(0, 10)
      });
      if (list.length > 50) list = list.slice(0, 50);
    }
    saveList(list);
    return !exists;
  }

  function updateButtons() {
    var btns = document.querySelectorAll('[data-watchlist-btn]');
    Array.prototype.forEach.call(btns, function (btn) {
      var url = btn.getAttribute('data-watchlist-url') || window.location.pathname;
      var saved = isSaved(url);
      btn.classList.toggle('is-saved', saved);
      btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
      var label = btn.querySelector('.watchlist-btn-label');
      if (label) {
        if (btn.hasAttribute('data-compact-label')) {
          label.textContent = saved ? 'Saved' : 'Save';
        } else {
          label.textContent = saved ? 'Saved to Watchlist' : 'Save to Watchlist';
        }
      }
    });
  }

  function renderWatchlistPage() {
    var container = document.getElementById('t2t-watchlist-items');
    if (!container) return;
    var list = loadList();
    if (!list.length) {
      container.innerHTML = '<p>You haven&rsquo;t saved any K-drama guides or lists yet. Click <strong>Save to Watchlist</strong> on any article or list to bookmark it here for your next visit.</p>';
      return;
    }
    var html = '<div class="watchlist-saved-grid">';
    list.forEach(function (item) {
      html += '<article class="watchlist-saved-card">' +
        '<span class="read-next-cat">' + escapeHtml(item.category) + '</span>' +
        '<h3><a href="' + escapeHtml(item.url) + '">' + escapeHtml(item.title) + '</a></h3>' +
        '<div class="watchlist-card-actions">' +
        '<span class="read-next-date">Saved ' + escapeHtml(item.savedAt || '') + '</span>' +
        '<button type="button" class="button small watchlist-remove-btn" data-remove-url="' + escapeHtml(item.url) + '">Remove</button>' +
        '</div></article>';
    });
    html += '</div>';
    container.innerHTML = html;

    Array.prototype.forEach.call(container.querySelectorAll('[data-remove-url]'), function (btn) {
      btn.addEventListener('click', function () {
        var u = this.getAttribute('data-remove-url');
        saveList(loadList().filter(function (x) { return x.url !== u; }));
        renderWatchlistPage();
      });
    });
  }

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    Array.prototype.forEach.call(document.querySelectorAll('[data-watchlist-btn]'), function (btn) {
      btn.addEventListener('click', function () {
        toggleItem({
          title: btn.getAttribute('data-watchlist-title') || document.title,
          url: btn.getAttribute('data-watchlist-url') || window.location.pathname,
          category: btn.getAttribute('data-watchlist-cat') || 'K-Drama'
        });
        updateButtons();
      });
    });
    updateButtons();
    renderWatchlistPage();
  });
})();
