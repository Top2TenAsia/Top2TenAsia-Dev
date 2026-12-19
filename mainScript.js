var IndexPageNo = 1;
var jsonData;
var BASE_PATH = (typeof window.BASE_PATH !== 'undefined' && window.BASE_PATH) ? window.BASE_PATH : '';

function applyBasePath(url) {
  if (!url) return BASE_PATH || '/';
  if (url.indexOf('https://www.top2tenasia.xyz') === 0) return BASE_PATH + url.replace('https://www.top2tenasia.xyz', '');
  if (url.indexOf('http://www.top2tenasia.xyz') === 0) return BASE_PATH + url.replace('http://www.top2tenasia.xyz', '');
  if (url.indexOf('http') === 0) return url;
  if (!BASE_PATH) return url.indexOf('/') === 0 ? url : '/' + url.replace(/^\.\//, '');
  return BASE_PATH + (url.indexOf('/') === 0 ? url : '/' + url.replace(/^\.\//, ''));
}

function normalizePathKey(path) {
  if (!path) return '/';
  var p = path;
  if (BASE_PATH && p.indexOf(BASE_PATH) === 0) {
    p = p.substring(BASE_PATH.length) || '/';
  }
  p = p.replace(/\/$/, '').replace(/\.php$/i, '').toLowerCase();
  if (p === '') p = '/';
  return p;
}

function isSamePageAsCurrent(articleLink) {
  var cur = normalizePathKey(window.location.pathname);
  var raw = articleLink || '';
  if (raw.indexOf('http') === 0) {
    try { raw = new URL(raw).pathname; } catch (e) { return false; }
  }
  return cur === normalizePathKey(raw);
}

function toIsoDate(raw) {
  if (!raw) return '';
  var s = String(raw).trim();
  if (/^\d{4}$/.test(s)) return s + '-12-31';
  var d = new Date(s);
  if (isNaN(d.getTime())) return '';
  return d.toISOString().slice(0, 10);
}

function escapeHtml(str) {
  return String(str || '').replace(/[&<>"']/g, function (c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}

fetch_trending_articles();
fetch_topten_articles();
if (document.getElementById('main') && document.getElementById('main').children.length === 0) {
  fetch_articles();
}

function fetch_articles() {
  var page = IndexPageNo;
  var element = document.getElementById("main");
  if (!element) return;

  fetch(applyBasePath("/article/JSON/Article.json"))
    .then(function (response) { return response.json(); })
    .then(function (json) {
      if (!jsonData) jsonData = json;
      if (json[page] && json[page].articles && json[page].articles.length > 0) {
        var html = "";
        var avatarImg = applyBasePath("/article/images/avatar.jpg");
        for (var i = 0; i < json[page].articles.length; i++) {
          var item = json[page].articles[i];
          if (isSamePageAsCurrent(item.link)) continue;
          var link = applyBasePath(item.link);
          var postImg = applyBasePath(item.postImage);
          var iso = toIsoDate(item.date);
          html +=
            '<article class="post">' +
            '<header><div class="title">' +
            '<h2><a href="' + escapeHtml(link) + '">' + escapeHtml(item.title) + '</a></h2>' +
            '</div><div class="meta">' +
            '<time class="published"' + (iso ? ' datetime="' + iso + '"' : '') + '>' + escapeHtml(item.date) + '</time>' +
            '<a href="' + escapeHtml(applyBasePath('/about-us')) + '" class="author"><span class="name">' + escapeHtml(item.author) + '</span><img src="' + escapeHtml(avatarImg) + '" alt="" /></a>' +
            '</div></header>' +
            '<a href="' + escapeHtml(link) + '" class="image featured"><img src="' + escapeHtml(postImg) + '" alt="' + escapeHtml(item.title) + '" loading="lazy" /></a>' +
            '<footer><ul class="actions"><li><a href="' + escapeHtml(link) + '" class="button large">Continue Reading</a></li></ul>' +
            '<ul class="stats"><li><a href="' + escapeHtml(applyBasePath('/top-10-lists')) + '">' + escapeHtml(item.category) + '</a></li></ul></footer>' +
            '</article>';
        }
        var totalPages = Object.keys(jsonData).length;
        html += '<ul class="actions pagination">' +
          '<li><button type="button" onclick="prev_articles(),topFunction()" class="' + (IndexPageNo <= 1 ? 'disabled ' : '') + 'button large previous"' + (IndexPageNo <= 1 ? ' disabled' : '') + '>Previous Page</button></li>' +
          '<li><button type="button" onclick="next_articles(),topFunction()" class="' + (IndexPageNo >= totalPages ? 'disabled ' : '') + 'button large next"' + (IndexPageNo >= totalPages ? ' disabled' : '') + '>Next Page</button></li>' +
          '</ul>';
        element.innerHTML = html;
      }
    })
    .catch(function () {});
}

function prev_articles() {
  if (IndexPageNo > 1) { IndexPageNo--; fetch_articles(); }
}
function next_articles() {
  IndexPageNo++; fetch_articles();
}
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}

function fetch_trending_articles() {
  var trendingElement = document.querySelector("#sidebar .mini-posts");
  if (!trendingElement || trendingElement.children.length > 0) return;

  fetch(applyBasePath("/article/JSON/Trending.json"))
    .then(function (response) { return response.json(); })
    .then(function (json) {
      if (json[1] && json[1].articles && json[1].articles.length > 0) {
        var html = "";
        var avatarImg = applyBasePath("/article/images/avatar.jpg");
        for (var i = 0; i < json[1].articles.length; i++) {
          var item = json[1].articles[i];
          if (isSamePageAsCurrent(item.link)) continue;
          var tLink = applyBasePath(item.link);
          var tImg = applyBasePath(item.postImage);
          var iso = toIsoDate(item.date);
          html +=
            '<article class="mini-post"><header>' +
            '<h3><a href="' + escapeHtml(tLink) + '">' + escapeHtml(item.title) + '</a></h3>' +
            '<time class="published"' + (iso ? ' datetime="' + iso + '"' : '') + '>' + escapeHtml(item.date) + '</time>' +
            '<a href="' + escapeHtml(applyBasePath('/about-us')) + '" class="author"><img src="' + escapeHtml(avatarImg) + '" alt="" /></a>' +
            '</header><a href="' + escapeHtml(tLink) + '" class="image"><img src="' + escapeHtml(tImg) + '" alt="' + escapeHtml(item.title) + '" loading="lazy" /></a></article>';
        }
        trendingElement.innerHTML = html;
      }
    })
    .catch(function () {});
}

function fetch_topten_articles() {
  var topElement = document.querySelector("#sidebar .posts");
  if (!topElement || topElement.children.length > 0) return;

  fetch(applyBasePath("/article/JSON/Top10List.json"))
    .then(function (response) { return response.json(); })
    .then(function (json) {
      if (json[1] && json[1].articles && json[1].articles.length > 0) {
        var html = "";
        for (var i = 0; i < json[1].articles.length; i++) {
          var item = json[1].articles[i];
          if (isSamePageAsCurrent(item.link)) continue;
          var pLink = applyBasePath(item.link);
          var pImg = applyBasePath(item.postImage);
          var iso = toIsoDate(item.date);
          html +=
            '<li><article><header>' +
            '<h3><a href="' + escapeHtml(pLink) + '">' + escapeHtml(item.title) + '</a></h3>' +
            '<time class="published"' + (iso ? ' datetime="' + iso + '"' : '') + '>' + escapeHtml(item.date) + '</time>' +
            '</header><a href="' + escapeHtml(pLink) + '" class="image"><img src="' + escapeHtml(pImg) + '" alt="' + escapeHtml(item.title) + '" loading="lazy" /></a></article></li>';
        }
        topElement.innerHTML = html;
      }
    })
    .catch(function () {});
}
