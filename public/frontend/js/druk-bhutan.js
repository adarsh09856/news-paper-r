/* ==========================================================================
   Druk Gi Khabar — Bilingual Newsroom & Interactive Controller (Vanilla ES)
   ========================================================================== */
(function () {
  'use strict';

  var cfg = window.DRUK_CONFIG || {};
  var csrfToken = function () {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  };

  /* 1. Complete Full-Page Language Switcher (Dzongkha Default + Dzongkha -> English Translator) */
  var trackedNodes = [];
  var nodeOriginalDz = new WeakMap();
  var trackedSet = new WeakSet();
  var trMemCache = Object.create(null);
  var activeLang = 'dz';
  var langGen = 0;
  var trAbort = null;
  var trStatusEl = document.getElementById('druk-translate-status');

  try {
    var cachedRaw = localStorage.getItem('druk_tr_cache_v2');
    if (cachedRaw) {
      var parsed = JSON.parse(cachedRaw);
      if (parsed && typeof parsed === 'object') trMemCache = parsed;
    }
  } catch (_) {}

  function persistTrCache() {
    try {
      var keys = Object.keys(trMemCache);
      if (keys.length > 260) {
        keys.slice(0, keys.length - 260).forEach(function (k) { delete trMemCache[k]; });
      }
      localStorage.setItem('druk_tr_cache_v2', JSON.stringify(trMemCache));
    } catch (_) {}
  }

  function setTranslateStatus(msg) {
    if (!trStatusEl) return;
    if (!msg) {
      trStatusEl.textContent = '';
      trStatusEl.setAttribute('hidden', '');
    } else {
      trStatusEl.textContent = msg;
      trStatusEl.removeAttribute('hidden');
    }
  }

  function shouldSkipTranslateElement(el) {
    if (!el || el.nodeType !== 1) return true;
    var tag = el.tagName;
    if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'SVG' || tag === 'TEXTAREA' || tag === 'INPUT' || tag === 'OPTION' || tag === 'CODE' || tag === 'PRE') {
      return true;
    }
    if (el.closest('[data-article-lang][hidden], [data-no-translate], [translate="no"], [aria-hidden="true"], .druk-lang-btn, #druk-translate-status, .druk-masthead-dz, .druk-rate-row strong, .druk-avatar-monogram, .druk-cal-tile, .druk-masthead-en, .druk-masthead-est')) {
      return true;
    }
    var bilingualHost = el.closest('[data-en][data-dz]');
    if (bilingualHost) {
      if (activeLang !== 'en') return true;
      var attrEn = bilingualHost.getAttribute('data-en') || '';
      if (!/[\u0F00-\u0FFF]/.test(attrEn)) {
        return true;
      }
    }
    return false;
  }

  // Collect authentic Dzongkha/Tibetan script nodes across header, nav, ticker, main, footer & dialogs to translate Dzongkha -> English
  function collectAutoTranslatableDzNodes() {
    var roots = document.querySelectorAll('header.druk-masthead, nav.druk-nav, .druk-ticker-bar, nav.druk-breadcrumb, main.druk-container, footer.druk-footer, dialog.druk-dialog');
    var nodes = [];
    roots.forEach(function (root) {
      var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
        acceptNode: function (node) {
          var parent = node.parentElement;
          if (!parent || shouldSkipTranslateElement(parent)) return NodeFilter.FILTER_REJECT;
          var val = node.nodeValue || '';
          var core = val.trim();
          if (core.length < 2) return NodeFilter.FILTER_SKIP;
          if (!/[\u0F00-\u0FFF]/.test(core)) return NodeFilter.FILTER_SKIP;
          if (/^[\u0F20-\u0F29\d\s.,+\-:%•◆►▶‹›←→↑↓|()/°།༎]+$/u.test(core)) {
            return NodeFilter.FILTER_SKIP;
          }
          return NodeFilter.FILTER_ACCEPT;
        }
      });
      var cur;
      while ((cur = walker.nextNode())) {
        if (!trackedSet.has(cur)) {
          trackedSet.add(cur);
          nodeOriginalDz.set(cur, cur.nodeValue);
          trackedNodes.push(cur);
        }
        nodes.push(cur);
      }
    });
    return nodes;
  }

  function applyEnNodeValue(node, translatedCore) {
    var orig = nodeOriginalDz.get(node);
    if (typeof orig !== 'string' || !translatedCore) return;
    var match = orig.match(/^(\s*)(.*?)(\s*)$/);
    var lead = match ? match[1] : '';
    var trail = match ? match[3] : '';
    node.nodeValue = lead + translatedCore.trim() + trail;
    if (node.parentElement) node.parentElement.classList.remove('font-dz');
  }

  function restorePrimaryDzongkhaNodes() {
    trackedNodes.forEach(function (node) {
      if (!node || !node.parentElement || !node.isConnected) return;
      if (node.parentElement.closest('[data-en][data-dz]')) return;
      var orig = nodeOriginalDz.get(node);
      if (typeof orig === 'string') {
        node.nodeValue = orig;
      }
      if (node.parentElement) node.parentElement.classList.add('font-dz');
    });
  }

  function syncDualArticleBlocks(safeLang) {
    var dzBlock = document.querySelector('#druk-article-body [data-article-lang="dz"]');
    var enBlock = document.querySelector('#druk-article-body [data-article-lang="en"]');
    if (dzBlock && enBlock) {
      if (safeLang === 'en') {
        dzBlock.setAttribute('hidden', '');
        enBlock.removeAttribute('hidden');
      } else {
        enBlock.setAttribute('hidden', '');
        dzBlock.removeAttribute('hidden');
      }
    }
  }

  var voiceOriginalEn = new WeakMap();

  function applyDzVoiceValue(el, translatedCore) {
    if (!el || !translatedCore) return;
    el.textContent = translatedCore.trim();
    el.classList.add('font-dz');
  }

  function runAutoTranslateEnToDz(myGen) {
    if (!cfg.autoTranslate || !cfg.translateUrl) return;
    var els = document.querySelectorAll('[data-voice-translate]');
    if (!els.length) return;

    var uncachedMap = Object.create(null);
    var uncachedList = [];

    els.forEach(function (el) {
      if (!voiceOriginalEn.has(el)) {
        voiceOriginalEn.set(el, el.getAttribute('data-en') || el.textContent || '');
      }
      var enSrc = (voiceOriginalEn.get(el) || '').trim();
      var attrDz = (el.getAttribute('data-dz') || '').trim();
      if (attrDz && /[\u0F00-\u0FFF]/.test(attrDz) && attrDz !== enSrc) {
        applyDzVoiceValue(el, attrDz);
        return;
      }
      if (!enSrc || !/[A-Za-z]{2,}/.test(enSrc)) return;
      if (/[\u0F00-\u0FFF]/.test(enSrc) && !attrDz) return;

      var cacheKey = 'dz:' + enSrc;
      if (typeof trMemCache[cacheKey] === 'string' && /[\u0F00-\u0FFF]/.test(trMemCache[cacheKey])) {
        el.setAttribute('data-dz', trMemCache[cacheKey]);
        applyDzVoiceValue(el, trMemCache[cacheKey]);
      } else {
        if (!uncachedMap[enSrc]) {
          uncachedMap[enSrc] = [];
          uncachedList.push(enSrc);
        }
        uncachedMap[enSrc].push(el);
      }
    });

    if (!uncachedList.length) return;

    var batches = [];
    for (var i = 0; i < uncachedList.length; i += 10) {
      batches.push(uncachedList.slice(i, i + 10));
    }

    batches.forEach(function (batch) {
      fetch(cfg.translateUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({ target: 'dz', texts: batch })
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (myGen !== langGen || activeLang !== 'dz') return;
          if (data && Array.isArray(data.translations)) {
            batch.forEach(function (srcText, idx) {
              var tr = data.translations[idx];
              if (typeof tr === 'string' && tr.trim() && /[\u0F00-\u0FFF]/.test(tr)) {
                trMemCache['dz:' + srcText] = tr.trim();
                (uncachedMap[srcText] || []).forEach(function (el) {
                  el.setAttribute('data-dz', tr.trim());
                  applyDzVoiceValue(el, tr.trim());
                });
              }
            });
            persistTrCache();
          }
        })
        .catch(function () {});
    });
  }

  function runAutoTranslateDzToEn(myGen) {
    if (!cfg.autoTranslate || !cfg.translateUrl) return;
    var nodes = collectAutoTranslatableDzNodes();
    if (!nodes.length) {
      setTranslateStatus('');
      return;
    }

    var uncachedMap = Object.create(null);
    var uncachedList = [];

    nodes.forEach(function (node) {
      var origCore = (nodeOriginalDz.get(node) || '').trim();
      var cacheKey = 'en:' + origCore;
      if (typeof trMemCache[cacheKey] === 'string' && trMemCache[cacheKey]) {
        applyEnNodeValue(node, trMemCache[cacheKey]);
      } else {
        if (!uncachedMap[origCore]) {
          uncachedMap[origCore] = [];
          uncachedList.push(origCore);
        }
        uncachedMap[origCore].push(node);
      }
    });

    if (!uncachedList.length) {
      setTranslateStatus('');
      return;
    }

    if (trAbort) { try { trAbort.abort(); } catch (_) {} }
    trAbort = typeof AbortController !== 'undefined' ? new AbortController() : null;
    setTranslateStatus('Translating Dzongkha → English…');

    var batches = [];
    for (var i = 0; i < uncachedList.length; i += 10) {
      batches.push(uncachedList.slice(i, i + 10));
    }

    var cursor = 0;
    var workers = Math.min(3, batches.length);

    function nextWorker() {
      if (myGen !== langGen || activeLang !== 'en' || cursor >= batches.length) {
        return Promise.resolve();
      }
      var batch = batches[cursor++];
      return fetch(cfg.translateUrl, {
        method: 'POST',
        signal: trAbort ? trAbort.signal : undefined,
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({ target: 'en', texts: batch })
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (myGen !== langGen || activeLang !== 'en') return;
          if (data && Array.isArray(data.translations)) {
            batch.forEach(function (srcText, idx) {
              var tr = data.translations[idx];
              if (typeof tr === 'string' && tr.trim() && tr.trim() !== srcText) {
                trMemCache['en:' + srcText] = tr.trim();
                (uncachedMap[srcText] || []).forEach(function (n) {
                  applyEnNodeValue(n, tr.trim());
                });
              }
            });
            persistTrCache();
          }
        })
        .catch(function () {})
        .then(nextWorker);
    }

    var chain = [];
    for (var w = 0; w < workers; w++) chain.push(nextWorker());
    Promise.all(chain).then(function () {
      if (myGen !== langGen || activeLang !== 'en') return;
      setTranslateStatus('✓ English Edition');
      setTimeout(function () {
        if (myGen === langGen) setTranslateStatus('');
      }, 2200);
    });
  }

  function applyLang(lang) {
    var safeLang = lang === 'en' ? 'en' : 'dz';
    activeLang = safeLang;
    langGen++;
    var myGen = langGen;
    if (trAbort) { try { trAbort.abort(); } catch (_) {} trAbort = null; }

    document.documentElement.setAttribute('data-druk-lang', safeLang);
    document.documentElement.setAttribute('lang', safeLang === 'dz' ? 'dz' : 'en');

    document.querySelectorAll('[data-lang-btn]').forEach(function (btn) {
      var active = btn.getAttribute('data-lang-btn') === safeLang;
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      btn.classList.toggle('is-active', active);
    });

    document.querySelectorAll('[data-en][data-dz]').forEach(function (el) {
      var target = safeLang === 'dz' ? el.getAttribute('data-dz') : el.getAttribute('data-en');
      if (target && target.trim() !== '') {
        el.textContent = target;
      }
      el.classList.toggle('font-dz', safeLang === 'dz');
    });

    document.querySelectorAll('[data-voice-translate]:not([data-en])').forEach(function (el) {
      if (!voiceOriginalEn.has(el)) {
        voiceOriginalEn.set(el, el.textContent || '');
      }
      if (safeLang === 'en') {
        el.textContent = voiceOriginalEn.get(el);
        el.classList.remove('font-dz');
      }
    });

    document.querySelectorAll('[data-en-placeholder][data-dz-placeholder]').forEach(function (el) {
      el.setAttribute(
        'placeholder',
        safeLang === 'dz' ? el.getAttribute('data-dz-placeholder') : el.getAttribute('data-en-placeholder')
      );
    });

    syncDualArticleBlocks(safeLang);

    if (safeLang === 'en') {
      runAutoTranslateDzToEn(myGen);
    } else {
      restorePrimaryDzongkhaNodes();
      runAutoTranslateEnToDz(myGen);
      setTranslateStatus('');
    }
  }

  // Hydrate active locale cleanly on load (Dzongkha primary edition by default)
  var initialLang = document.documentElement.getAttribute('data-druk-lang') || 'dz';
  try {
    var stored = localStorage.getItem('druk_lang_v2');
    if (stored === 'dz' || stored === 'en') {
      initialLang = stored;
    }
  } catch (_) {}
  applyLang(initialLang);

  document.addEventListener('click', function (e) {
    var langBtn = e.target.closest('[data-lang-btn]');
    if (langBtn) {
      var lang = langBtn.getAttribute('data-lang-btn');
      applyLang(lang);
      try { localStorage.setItem('druk_lang_v2', lang); } catch (_) {}
      if (cfg.localeUrl) {
        fetch(cfg.localeUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'Accept': 'application/json'
          },
          body: JSON.stringify({ lang: lang })
        }).catch(function () {});
      }
    }
  });

  /* 2. Top Expandable Search Bar */
  var searchToggle = document.getElementById('druk-search-toggle');
  var searchClose = document.getElementById('druk-search-close');
  var searchDrawer = document.getElementById('druk-search-drawer');
  var searchInput = document.getElementById('druk-top-search');
  var searchLive = document.getElementById('druk-search-live');

  function toggleSearch(open) {
    if (!searchDrawer) return;
    if (open) {
      searchDrawer.removeAttribute('hidden');
      if (searchInput) searchInput.focus();
    } else {
      searchDrawer.setAttribute('hidden', '');
    }
    if (searchToggle) searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  if (searchToggle) {
    searchToggle.addEventListener('click', function () {
      toggleSearch(searchDrawer && searchDrawer.hasAttribute('hidden'));
    });
  }
  if (searchClose) {
    searchClose.addEventListener('click', function () { toggleSearch(false); });
  }
  if (searchInput && searchLive) {
    searchInput.addEventListener('input', function () {
      var q = searchInput.value.trim().toLowerCase();
      if (!q) {
        searchLive.textContent = '';
        return;
      }
      var seen = {};
      var matches = [];
      document.querySelectorAll('[data-story-card]').forEach(function (card) {
        var title = card.getAttribute('data-story-title') || '';
        if (!seen[title] && (card.getAttribute('data-search-text') || '').toLowerCase().indexOf(q) !== -1) {
          seen[title] = true;
          matches.push(title);
        }
      });
      searchLive.textContent = matches.length
        ? matches.length + ' match' + (matches.length > 1 ? 'es' : '') + ': ' + matches.slice(0, 3).join(' • ') + ' (Press Enter to search full archive)'
        : 'Press Enter to search the complete Druk Gi Khabar archive.';
    });
  }

  /* 3. Mobile Popover Fallback */
  var navBtn = document.getElementById('druk-nav-toggle');
  var drawer = document.getElementById('druk-mobile-drawer');
  if (navBtn && drawer && typeof HTMLElement.prototype.showPopover !== 'function') {
    navBtn.addEventListener('click', function () {
      var open = drawer.classList.toggle('is-fallback-open');
      navBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* 4. Breaking News Ticker Controls */
  var tickerItems = Array.prototype.slice.call(document.querySelectorAll('[data-ticker-item]'));
  var tickerCounter = document.getElementById('druk-ticker-counter');
  var tickerIndex = 0;

  function renderTicker(idx) {
    if (!tickerItems.length) return;
    tickerIndex = (idx + tickerItems.length) % tickerItems.length;
    tickerItems.forEach(function (el, i) {
      el.hidden = i !== tickerIndex;
    });
    if (tickerCounter) {
      tickerCounter.textContent = (tickerIndex + 1) + ' / ' + tickerItems.length;
    }
  }

  var prevBtn = document.getElementById('druk-ticker-prev');
  var nextBtn = document.getElementById('druk-ticker-next');
  if (prevBtn) prevBtn.addEventListener('click', function () { renderTicker(tickerIndex - 1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { renderTicker(tickerIndex + 1); });
  if (tickerItems.length > 1) {
    setInterval(function () {
      if (!document.hidden) renderTicker(tickerIndex + 1);
    }, 7000);
  }

  /* 5. Tabs (Sidebar Updates & Broadsheet Sections) */
  document.addEventListener('click', function (e) {
    var tabBtn = e.target.closest('[data-tab-target]');
    if (!tabBtn) return;
    var target = tabBtn.getAttribute('data-tab-target');
    var container = tabBtn.closest('[data-tabs-root]') || document;
    container.querySelectorAll('[data-tab-target]').forEach(function (btn) {
      var on = btn === tabBtn;
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
      btn.classList.toggle('is-active', on);
    });
    container.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
      panel.hidden = panel.getAttribute('data-tab-panel') !== target;
    });
  });

  /* 6. Category Pills, Dzongkhag Filter Pills & Saved Reading List */
  function getSavedMap() {
    try { return JSON.parse(localStorage.getItem('druk_saved_map') || '{}'); } catch (_) { return {}; }
  }
  function saveMap(map) {
    try { localStorage.setItem('druk_saved_map', JSON.stringify(map)); } catch (_) {}
  }
  function syncBookmarkUI() {
    var map = getSavedMap();
    var count = Object.keys(map).length;
    var countBadge = document.getElementById('druk-saved-count');
    if (countBadge) countBadge.textContent = String(count);

    document.querySelectorAll('[data-bookmark-id]').forEach(function (btn) {
      var on = Boolean(map[btn.getAttribute('data-bookmark-id')]);
      btn.classList.toggle('is-saved', on);
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }
  syncBookmarkUI();

  function renderSavedModal() {
    var list = document.getElementById('druk-saved-list');
    if (!list) return;
    var map = getSavedMap();
    var keys = Object.keys(map);
    list.innerHTML = '';
    var useDz = activeLang === 'dz';
    if (!keys.length) {
      var emptyP = document.createElement('p');
      emptyP.style.cssText = 'color:var(--muted);margin:0;';
      emptyP.textContent = useDz ? 'ད་ལྟོ་གནས་ཚུལ་གང་ཡང་ཉར་ཚགས་འབད་མེད། གནས་ཚུལ་གྱི་དཔར་མཚོན་ལུ་ཨེབས་ཏེ་ཉར་ཚགས་འབད།' : 'No stories saved yet. Tap the bookmark icon on any story card to save it here.';
      list.appendChild(emptyP);
      return;
    }
    var wrap = document.createElement('div');
    wrap.style.cssText = 'display:grid;gap:0.65rem;';
    keys.forEach(function (id) {
      var item = map[id] || {};
      var row = document.createElement('div');
      row.style.cssText = 'display:flex;justify-content:space-between;align-items:center;gap:0.75rem;border:1px solid var(--line);border-radius:0.4rem;padding:0.7rem 0.9rem;background:var(--paper);';
      var link = document.createElement('a');
      link.setAttribute('href', item.url || '#');
      link.style.cssText = 'font-weight:700;color:var(--maroon);font-size:0.9rem;';
      link.textContent = item.title || 'Saved Story';
      var rm = document.createElement('button');
      rm.type = 'button';
      rm.setAttribute('data-remove-saved', id);
      rm.className = 'druk-pill';
      rm.style.cssText = 'padding:0.25rem 0.65rem;font-size:0.74rem;';
      rm.textContent = useDz ? 'བཏོན་བཏང་།' : 'Remove';
      row.appendChild(link);
      row.appendChild(rm);
      wrap.appendChild(row);
    });
    list.appendChild(wrap);
  }

  var activeTodayCat = 'All';
  var activeTodayDate = 'All';
  var todayExpandedAll = false;

  function applyTodayFilters() {
    var grid = document.getElementById('druk-today-grid');
    var cards = document.querySelectorAll('[data-story-card]');
    if (!cards.length) return;
    var limit = parseInt((grid && grid.getAttribute('data-today-limit')) || '15', 10);
    var useLimit = (activeTodayCat === 'All' && activeTodayDate === 'All' && !todayExpandedAll);
    var totalMatched = 0;
    var shown = 0;
    cards.forEach(function (card) {
      var cCat = card.getAttribute('data-story-cat') || '';
      var cDate = card.getAttribute('data-story-date') || '';
      var match = (activeTodayCat === 'All' || cCat === activeTodayCat)
        && (activeTodayDate === 'All' || cDate === activeTodayDate);
      if (match) {
        totalMatched++;
        if (!useLimit || shown < limit) {
          card.style.display = '';
          shown++;
        } else {
          card.style.display = 'none';
        }
      } else {
        card.style.display = 'none';
      }
    });
    var emptyMsg = document.getElementById('druk-today-empty');
    if (emptyMsg) emptyMsg.hidden = totalMatched > 0;
    var moreBtn = document.getElementById('druk-today-show-all');
    if (moreBtn) {
      moreBtn.hidden = !(useLimit && totalMatched > shown);
    }
    if (typeof scanAdaptiveFrames === 'function') scanAdaptiveFrames();
  }

  document.addEventListener('DOMContentLoaded', applyTodayFilters);

  document.addEventListener('click', function (e) {
    var pill = e.target.closest('[data-filter-cat]');
    if (pill) {
      activeTodayCat = pill.getAttribute('data-filter-cat') || 'All';
      document.querySelectorAll('[data-filter-cat]').forEach(function (p) {
        var on = p === pill;
        p.classList.toggle('is-active', on);
        p.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      applyTodayFilters();
    }

    var datePill = e.target.closest('[data-filter-date]');
    if (datePill) {
      activeTodayDate = datePill.getAttribute('data-filter-date') || 'All';
      document.querySelectorAll('[data-filter-date]').forEach(function (p) {
        var on = p === datePill;
        p.classList.toggle('is-active', on);
        p.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      applyTodayFilters();
    }

    var moreTrigger = e.target.closest('#druk-today-show-all');
    if (moreTrigger) {
      todayExpandedAll = true;
      applyTodayFilters();
    }

    var dzPill = e.target.closest('[data-filter-dzongkhag]');
    if (dzPill) {
      var dz = dzPill.getAttribute('data-filter-dzongkhag');
      document.querySelectorAll('[data-filter-dzongkhag]').forEach(function (p) {
        var on = p === dzPill;
        p.classList.toggle('is-active', on);
        p.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      document.querySelectorAll('[data-dzongkhag-row]').forEach(function (row) {
        var loc = (row.getAttribute('data-dzongkhag-row') || '').toLowerCase();
        row.style.display = (dz === 'All' || loc.indexOf(dz.toLowerCase()) !== -1) ? '' : 'none';
      });
    }

    var bmBtn = e.target.closest('[data-bookmark-id]');
    if (bmBtn) {
      var id = bmBtn.getAttribute('data-bookmark-id');
      var map = getSavedMap();
      if (map[id]) {
        delete map[id];
      } else {
        map[id] = {
          title: bmBtn.getAttribute('data-bookmark-title') || 'Saved Story',
          url: bmBtn.getAttribute('data-bookmark-url') || '#'
        };
      }
      saveMap(map);
      syncBookmarkUI();
    }

    var rmBtn = e.target.closest('[data-remove-saved]');
    if (rmBtn) {
      var rMap = getSavedMap();
      delete rMap[rmBtn.getAttribute('data-remove-saved')];
      saveMap(rMap);
      syncBookmarkUI();
      renderSavedModal();
    }
  });

  /* 7. AJAX News Tip Submission */
  var tipForm = document.getElementById('druk-tip-form');
  if (tipForm) {
    tipForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var statusEl = document.getElementById('druk-tip-status');
      var btn = tipForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;

      fetch(tipForm.getAttribute('action'), {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: new FormData(tipForm)
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          if (statusEl) {
            statusEl.hidden = false;
            statusEl.className = 'druk-status-msg' + (res.ok ? '' : ' is-error');
            statusEl.textContent = (res.d && res.d.message) || (res.ok ? 'Tip sent to the Thimphu editorial desk.' : 'Please enter at least 8 characters describing your tip.');
          }
          if (res.ok) tipForm.reset();
        })
        .catch(function () {
          if (statusEl) {
            statusEl.hidden = false;
            statusEl.className = 'druk-status-msg is-error';
            statusEl.textContent = 'Could not reach the newsroom right now. Please try again.';
          }
        })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  }

  /* 8. AJAX Reader Poll Voting */
  document.addEventListener('click', function (e) {
    var optBtn = e.target.closest('[data-poll-option]');
    if (!optBtn || !cfg.pollVoteUrl) return;
    var pollId = optBtn.getAttribute('data-poll-id');
    var optionId = optBtn.getAttribute('data-poll-option');
    var statusEl = document.getElementById('druk-poll-status');

    fetch(cfg.pollVoteUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify({ poll_id: pollId, option_id: optionId })
    })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (res) {
        if (!res.ok || !res.d || !res.d.options) return;
        res.d.options.forEach(function (opt) {
          var row = document.querySelector('[data-poll-option="' + opt.id + '"]');
          if (!row) return;
          row.classList.toggle('is-selected', Number(opt.id) === Number(res.d.selected_option_id));
          var countEl = row.querySelector('[data-poll-pct]');
          if (countEl) countEl.textContent = opt.percentage + '% (' + opt.votes_count + ')';
          var barEl = document.querySelector('[data-poll-bar="' + opt.id + '"]');
          if (barEl) barEl.style.width = opt.percentage + '%';
        });
        if (statusEl) {
          var enMsg = 'Thank you for voting! Total reader votes: ' + res.d.total_votes;
          var dzMsg = 'ཚོགས་རྒྱན་བཙུགས་གནང་བར་བཀའ་དྲིན་ཆེ། ཀློག་མིའི་ཚོགས་རྒྱན་བསྡོམས། ' + res.d.total_votes;
          statusEl.setAttribute('data-en', enMsg);
          statusEl.setAttribute('data-dz', dzMsg);
          statusEl.textContent = activeLang === 'dz' ? dzMsg : enMsg;
        }
      })
      .catch(function () {});
  });

  /* 9. AJAX Archive Search & Quick Date Chips */
  var archiveForm = document.getElementById('druk-archive-form');
  var archiveResults = document.getElementById('druk-archive-results');

  function runArchiveLookup() {
    if (!archiveForm || !cfg.archiveUrl) return;
    var day = document.getElementById('archive-day').value;
    var month = document.getElementById('archive-month').value;
    var year = document.getElementById('archive-year').value;
    var url = cfg.archiveUrl + '?day=' + encodeURIComponent(day) + '&month=' + encodeURIComponent(month) + '&year=' + encodeURIComponent(year);

    fetch(url, { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!archiveResults) return;
        archiveResults.hidden = false;
        archiveResults.innerHTML = '';
        if (!data.items || !data.items.length) {
          var noRes = document.createElement('div');
          noRes.className = 'druk-status-msg';
          noRes.textContent = activeLang === 'dz' ? 'ཚེས་གྲངས་འདི་ནང་གསར་འགྱུར་མིན་འདུག།' : 'No archived stories matched ' + (data.label || 'that date') + '.';
          archiveResults.appendChild(noRes);
          return;
        }
        var banner = document.createElement('div');
        banner.className = 'druk-status-msg';
        banner.style.marginBottom = '0.85rem';
        banner.setAttribute('data-en', 'Showing ' + data.items.length + ' edition stories for ' + data.label);
        banner.setAttribute('data-dz', 'ཚེས་ ' + data.label + ' གི་གསར་འགྱུར་ ' + data.items.length + ' སྟོན་དོ།');
        banner.textContent = activeLang === 'dz' ? ('ཚེས་ ' + data.label + ' གི་གསར་འགྱུར་ ' + data.items.length + ' སྟོན་དོ།') : ('Showing ' + data.items.length + ' edition stories for ' + data.label);
        archiveResults.appendChild(banner);

        var grid = document.createElement('div');
        grid.className = 'druk-grid-3';
        data.items.forEach(function (item) {
          var card = document.createElement('a');
          card.setAttribute('href', item.url || '#');
          card.style.cssText = 'border:1px solid var(--line);border-radius:0.35rem;padding:0.85rem;background:var(--surface);display:flex;flex-direction:column;gap:0.25rem;';
          var meta = document.createElement('span');
          meta.style.cssText = 'font-size:0.7rem;font-weight:800;color:var(--maroon);';
          var catEn = item.date + ' • ' + (item.category || '');
          var catDz = item.date + ' • ' + (item.category_dz || item.category || '');
          meta.setAttribute('data-en', catEn);
          meta.setAttribute('data-dz', catDz);
          meta.textContent = activeLang === 'dz' ? catDz : catEn;
          var titleEl = document.createElement('strong');
          titleEl.style.fontSize = '0.9rem';
          titleEl.setAttribute('data-en', item.title || '');
          titleEl.setAttribute('data-dz', item.dzongkha_title || item.title || '');
          titleEl.textContent = (activeLang === 'dz' && item.dzongkha_title) ? item.dzongkha_title : (item.title || '');
          var loc = document.createElement('span');
          loc.style.cssText = 'font-size:0.76rem;color:var(--muted);';
          loc.textContent = item.location || 'Bhutan';
          card.appendChild(meta);
          card.appendChild(titleEl);
          card.appendChild(loc);
          grid.appendChild(card);
        });
        archiveResults.appendChild(grid);
        if (activeLang === 'en') {
          runAutoTranslateDzToEn(langGen);
        } else {
          runAutoTranslateEnToDz(langGen);
        }
      })
      .catch(function () {});
  }

  if (archiveForm) {
    archiveForm.addEventListener('submit', function (e) {
      e.preventDefault();
      runArchiveLookup();
    });
  }

  document.addEventListener('click', function (e) {
    var chip = e.target.closest('[data-archive-day]');
    if (!chip) return;
    document.querySelectorAll('[data-archive-day]').forEach(function (c) { c.classList.remove('is-active'); });
    chip.classList.add('is-active');
    var daySel = document.getElementById('archive-day');
    var monthSel = document.getElementById('archive-month');
    var yearSel = document.getElementById('archive-year');
    if (daySel) daySel.value = chip.getAttribute('data-archive-day');
    if (monthSel && chip.getAttribute('data-archive-month')) monthSel.value = chip.getAttribute('data-archive-month');
    if (yearSel && chip.getAttribute('data-archive-year')) yearSel.value = chip.getAttribute('data-archive-year');
    runArchiveLookup();
  });

  /* 10. AJAX Morning Newsletter Form */
  var nlForm = document.getElementById('druk-newsletter-form');
  if (nlForm) {
    nlForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var statusEl = document.getElementById('druk-newsletter-status');
      fetch(nlForm.getAttribute('action'), {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: new FormData(nlForm)
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          if (statusEl) {
            statusEl.hidden = false;
            statusEl.style.color = res.ok ? '#F2D98B' : '#FCA5A5';
            statusEl.textContent = (res.d && res.d.message) || (res.ok ? 'Subscribed to Morning Briefing!' : 'Please enter a valid email.');
          }
          if (res.ok) nlForm.reset();
        })
        .catch(function () {});
    });
  }

  /* 11. Native <dialog> Modals (Editor, e-Paper, Video, Saved List) */
  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-open-dialog]');
    if (openBtn) {
      var dlgId = openBtn.getAttribute('data-open-dialog');
      var dlg = document.getElementById(dlgId);
      if (dlg) {
        if (dlgId === 'druk-saved-dialog') {
          renderSavedModal();
        }
        if (openBtn.hasAttribute('data-gate-title')) {
          var gt = dlg.querySelector('[data-gate-title]');
          if (gt) gt.textContent = openBtn.getAttribute('data-gate-title') || 'e-Paper Paid Subscription Required';
        }
        if (openBtn.hasAttribute('data-epaper-title')) {
          var t = dlg.querySelector('[data-modal-title]');
          var d = dlg.querySelector('[data-modal-date]');
          var s = dlg.querySelector('[data-modal-summary]');
          var dl = dlg.querySelector('[data-modal-download]');
          var dz = dlg.querySelector('[data-modal-dz]');
          if (t) t.textContent = openBtn.getAttribute('data-epaper-title');
          if (d) d.textContent = openBtn.getAttribute('data-epaper-meta') || '';
          if (s) s.textContent = openBtn.getAttribute('data-epaper-summary') || '';
          if (dz) dz.textContent = openBtn.getAttribute('data-epaper-dz') || 'འབྲུག་གི་གནས་ཚུལ།';
          if (dl && openBtn.getAttribute('data-epaper-url')) {
            dl.setAttribute('href', openBtn.getAttribute('data-epaper-url'));
          }
        }
        if (openBtn.hasAttribute('data-video-src')) {
          var vt = dlg.querySelector('[data-video-modal-title]');
          var vd = dlg.querySelector('[data-video-modal-desc]');
          var vs = dlg.querySelector('[data-video-modal-stage]');
          var src = openBtn.getAttribute('data-video-src') || '';
          var opt = openBtn.getAttribute('data-video-option') || '';
          if (vt) vt.textContent = openBtn.getAttribute('data-video-title') || 'Druk Broadcast';
          if (vd) vd.textContent = openBtn.getAttribute('data-video-desc') || '';
          if (vs) {
            vs.innerHTML = '';
            if (opt === 'Upload Video' && src) {
              vs.innerHTML = '<video controls autoplay style="width:100%;height:100%;"><source src="' + src + '"></video>';
            } else {
              var ytMatch = src.match(/(?:v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
              if (ytMatch) {
                vs.innerHTML = '<iframe src="https://www.youtube.com/embed/' + ytMatch[1] + '" allow="autoplay; encrypted-media" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>';
              } else {
                vs.innerHTML = '<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#F2D98B;padding:1rem;text-align:center;"><p style="margin-bottom:0.75rem;">External video broadcast</p><a href="' + src + '" target="_blank" rel="noopener noreferrer" class="druk-btn-gold">Open Video Stream</a></div>';
              }
            }
          }
        }
        if (typeof dlg.showModal === 'function') dlg.showModal();
      }
    }

    var closeBtn = e.target.closest('[data-close-dialog]');
    if (closeBtn) {
      var parentDlg = closeBtn.closest('dialog');
      if (parentDlg) {
        var stage = parentDlg.querySelector('[data-video-modal-stage]');
        if (stage) stage.innerHTML = '';
        if (typeof parentDlg.close === 'function') parentDlg.close();
      }
    }
  });

  if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
    var outside = function (e, dialog) {
      var r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach(function (dialog) {
      var pressedOutside = false;
      dialog.addEventListener('pointerdown', function (e) { pressedOutside = outside(e, dialog); });
      dialog.addEventListener('pointerup', function (e) { if (pressedOutside && outside(e, dialog)) dialog.close(); });
    });
  }

  /* 12. Live Video Toggle Preview */
  var livePlayBtn = document.getElementById('druk-live-play-btn');
  var liveTitle = document.getElementById('druk-live-title');
  var liveSub = document.getElementById('druk-live-sub');
  if (livePlayBtn) {
    livePlayBtn.addEventListener('click', function () {
      var playing = livePlayBtn.getAttribute('data-playing') === '1';
      var next = !playing;
      livePlayBtn.setAttribute('data-playing', next ? '1' : '0');
      livePlayBtn.innerHTML = next ? '<span style="font-weight:900;font-size:0.75rem;">LIVE</span>' : '▶';
      if (liveTitle) liveTitle.textContent = next ? 'Live broadcast stream active — Thimphu Bureau' : (liveTitle.getAttribute('data-default-title') || 'Thimphu at Dusk • Live Video Feed');
      if (liveSub) liveSub.textContent = next ? 'Connected to Druk Gi Khabar live studio channel.' : 'Tap play to preview the live newsroom feed.';
    });
  }

  /* 13. Accessible Scroll-Snap Horizontal Carousels & News Desk Utilities */
  document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
    var track = carousel.querySelector('[data-carousel-track]');
    var prev = carousel.querySelector('[data-carousel-dir="prev"]');
    var next = carousel.querySelector('[data-carousel-dir="next"]');
    var status = carousel.querySelector('[data-carousel-status]');
    if (!track) return;

    var slides = Array.prototype.slice.call(track.children);
    var lastSettledIdx = -1;
    var scrollTimer = null;

    function stepDistance() {
      var firstSlide = slides[0];
      return firstSlide ? firstSlide.getBoundingClientRect().width + 14 : track.clientWidth * 0.8;
    }

    function nearestSlideIndex() {
      var trackLeft = track.scrollLeft;
      var bestIdx = 0;
      var bestDist = Infinity;
      slides.forEach(function (slide, idx) {
        var dist = Math.abs(slide.offsetLeft - track.offsetLeft - trackLeft);
        if (dist < bestDist) {
          bestDist = dist;
          bestIdx = idx;
        }
      });
      return bestIdx;
    }

    function onScrollSettled(announce) {
      if (!slides.length) return;
      var idx = nearestSlideIndex();
      if (announce && status && idx !== lastSettledIdx) {
        status.textContent = 'Visual story ' + (idx + 1) + ' of ' + slides.length;
      }
      lastSettledIdx = idx;
    }

    if (prev) {
      prev.addEventListener('click', function () {
        if (track.scrollLeft <= 8 && slides.length > 2) {
          track.scrollTo({ left: track.scrollWidth });
        } else {
          track.scrollBy({ left: -stepDistance() });
        }
      });
    }

    if (next) {
      next.addEventListener('click', function () {
        if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 8 && slides.length > 2) {
          track.scrollTo({ left: 0 });
        } else {
          track.scrollBy({ left: stepDistance() });
        }
      });
    }

    if ('onscrollend' in window) {
      track.addEventListener('scrollend', function () { onScrollSettled(true); });
    } else {
      track.addEventListener('scroll', function () {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(function () { onScrollSettled(true); }, 140);
      }, { passive: true });
    }

    onScrollSettled(false);
  });

  /* 14. Scroll Progress Fallback & Accessible Reading Toolbar (Roving Tabindex, Font Scale, Print, Copy) */
  var progressBar = document.getElementById('druk-read-progress');
  if (progressBar && !CSS.supports('animation-timeline', 'scroll()')) {
    var updateProgress = function () {
      var scrollable = document.documentElement.scrollHeight - window.innerHeight;
      var pct = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 0;
      progressBar.style.transform = 'scaleX(' + pct + ')';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  }

  /* Article Reading Font Scale */
  var articleBody = document.getElementById('druk-article-body');
  function applyReadingScale(scale) {
    var val = (scale === 'sm' || scale === 'lg') ? scale : 'md';
    if (articleBody) articleBody.setAttribute('data-reading-scale', val);
    document.querySelectorAll('[data-font-scale]').forEach(function (btn) {
      btn.setAttribute('aria-pressed', btn.getAttribute('data-font-scale') === val ? 'true' : 'false');
    });
  }
  try {
    var savedScale = localStorage.getItem('druk_font_scale');
    if (savedScale) applyReadingScale(savedScale);
  } catch (_) {}

  document.addEventListener('click', function (e) {
    var scaleBtn = e.target.closest('[data-font-scale]');
    if (scaleBtn) {
      var nextScale = scaleBtn.getAttribute('data-font-scale');
      applyReadingScale(nextScale);
      try { localStorage.setItem('druk_font_scale', nextScale); } catch (_) {}
    }

    var printBtn = e.target.closest('[data-print-article]');
    if (printBtn) {
      window.print();
    }
  });

  /* Toolbar focusgroup roving-tabindex fallback when native focusgroup unsupported */
  if (!('focusGroup' in HTMLElement.prototype)) {
    document.querySelectorAll('[role="toolbar"][focusgroup]').forEach(function (bar) {
      var items = Array.prototype.slice.call(bar.querySelectorAll('button:not([hidden])'));
      if (!items.length) return;
      items.forEach(function (b, i) { b.tabIndex = i === 0 ? 0 : -1; });
      bar.addEventListener('focusin', function (ev) {
        if (items.indexOf(ev.target) !== -1) {
          items.forEach(function (b) { b.tabIndex = b === ev.target ? 0 : -1; });
        }
      });
      bar.addEventListener('keydown', function (ev) {
        var cur = items.indexOf(ev.target);
        if (cur === -1) return;
        var rtl = getComputedStyle(bar).direction === 'rtl';
        var vertical = bar.getAttribute('aria-orientation') === 'vertical';
        var delta = 0;
        if (!vertical && ev.key === 'ArrowRight') delta = rtl ? -1 : 1;
        else if (!vertical && ev.key === 'ArrowLeft') delta = rtl ? 1 : -1;
        else if (vertical && ev.key === 'ArrowDown') delta = 1;
        else if (vertical && ev.key === 'ArrowUp') delta = -1;
        else if (ev.key === 'Home') delta = -cur;
        else if (ev.key === 'End') delta = items.length - 1 - cur;
        else return;

        ev.preventDefault();
        var nextIdx = (cur + delta + items.length) % items.length;
        if (ev.key === 'Home') nextIdx = 0;
        if (ev.key === 'End') nextIdx = items.length - 1;
        items[nextIdx].focus();
      });
    });
  }

  /* Copy button (Invoker Command --copy + progressive fallback, status outside button, VoiceOver dedup) */
  var copyTimers = new WeakMap();
  var lastCopyMessage = '';

  function reportCopyStatus(button, ok, customMsg) {
    var tip = button.nextElementSibling;
    clearTimeout(copyTimers.get(button));
    button.removeAttribute('data-copied');
    button.removeAttribute('data-failed');
    var msg = customMsg || (ok ? 'Copied' : 'Copy failed');
    if (msg === lastCopyMessage) msg += '\u00A0';
    lastCopyMessage = msg;
    if (tip) tip.textContent = '';
    void button.offsetWidth;
    button.setAttribute(ok ? 'data-copied' : 'data-failed', '');
    if (tip) {
      requestAnimationFrame(function () { tip.textContent = msg; });
    }
    copyTimers.set(button, setTimeout(function () {
      button.removeAttribute('data-copied');
      button.removeAttribute('data-failed');
      if (tip) tip.textContent = '';
    }, 2400));
  }

  function legacyCopyText(text) {
    var prevFocus = document.activeElement;
    var field = document.createElement('textarea');
    field.value = text;
    field.setAttribute('readonly', '');
    field.style.cssText = 'position:fixed;inset-block-start:0;opacity:0;';
    document.body.appendChild(field);
    field.select();
    try {
      return document.execCommand('copy');
    } finally {
      field.remove();
      if (prevFocus && typeof prevFocus.focus === 'function') {
        prevFocus.focus({ preventScroll: true });
      }
    }
  }

  function handleCopyCommand(button, target) {
    if (!button || !target) return;
    var text = target.matches('input, textarea') ? target.value : (target.textContent || '').trim();
    if (!text) return;
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      navigator.clipboard.writeText(text).then(function () {
        reportCopyStatus(button, true);
      }).catch(function () {
        reportCopyStatus(button, legacyCopyText(text));
      });
    } else {
      reportCopyStatus(button, legacyCopyText(text));
    }
  }

  if ('CommandEvent' in window) {
    document.addEventListener('command', function (ev) {
      if (ev.command && ev.command.indexOf('--copy') === 0) {
        handleCopyCommand(ev.source, ev.target);
      }
    }, true);
  } else {
    document.addEventListener('click', function (ev) {
      if (ev.defaultPrevented) return;
      var btn = ev.target.closest('button[command^="--copy"]');
      if (!btn) return;
      var target = document.getElementById(btn.getAttribute('commandfor'));
      if (target) handleCopyCommand(btn, target);
    });
  }

  /* TikTok Share Action (Copies link cleanly + launches native share sheet or TikTok) */
  document.addEventListener('click', function (e) {
    var ttBtn = e.target.closest('[data-tiktok-share]');
    if (!ttBtn) return;
    var url = ttBtn.getAttribute('data-share-url') || window.location.href;
    var title = ttBtn.getAttribute('data-share-title') || document.title;
    var ttMsg = activeLang === 'dz' ? 'འབྲེལ་ཐག་འདྲ་བཤུས་ཟིན — ཊིག་ཊོག་ནང་སྤེལ།' : 'Link copied for TikTok!';

    var finishCopy = function (ok) {
      reportCopyStatus(ttBtn, ok, ttMsg);
    };

    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      navigator.clipboard.writeText(url).then(function () { finishCopy(true); }).catch(function () { finishCopy(legacyCopyText(url)); });
    } else {
      finishCopy(legacyCopyText(url));
    }

    if (navigator.share && /Mobi|Android|iPhone|iPad/i.test(navigator.userAgent)) {
      navigator.share({ title: title, text: title, url: url }).catch(function () {});
    } else {
      window.open('https://www.tiktok.com/upload', '_blank', 'noopener,noreferrer');
    }
  });

  /* 16. Smart Adaptive Aspect Framing Across Card, Lead, Video, Ad & e-Paper Media */
  var frameSelector = '.druk-card-media, .druk-desk-lead-img, .druk-video-mini-thumb, .druk-gallery-fig, .druk-epaper-cover, .druk-ad-slide-media, .druk-subtile-img, .druk-wire-thumb, .druk-bullet-thumb';
  function fitFrameImage(img) {
    if (!img || !img.complete || !img.naturalWidth || !img.naturalHeight) return;
    var frame = img.closest(frameSelector);
    if (!frame) return;
    var src = img.currentSrc || img.src || '';
    if (src) {
      frame.style.setProperty('--frame-bg', 'url("' + src.replace(/"/g, '\\"') + '")');
    }
    var natRatio = img.naturalWidth / img.naturalHeight;
    var fallbackRatio = frame.matches('.druk-epaper-cover, .druk-subtile-img, .druk-wire-thumb, .druk-bullet-thumb')
      ? (4 / 3)
      : (frame.matches('.druk-video-mini-thumb') ? (16 / 9) : 1.6);
    var boxRatio = (frame.clientWidth && frame.clientHeight)
      ? (frame.clientWidth / frame.clientHeight)
      : fallbackRatio;
    var isPortraitOrUltraWide = natRatio < (boxRatio * 0.78) || natRatio > (boxRatio * 1.9);
    frame.classList.toggle('is-adaptive-contain', isPortraitOrUltraWide);
  }

  function scanAdaptiveFrames() {
    document.querySelectorAll(frameSelector).forEach(function (frame) {
      var img = frame.querySelector('img');
      if (!img) return;
      if (img.complete) fitFrameImage(img);
      if (!img.dataset.drukFrameBound) {
        img.dataset.drukFrameBound = '1';
        img.addEventListener('load', function () { fitFrameImage(img); });
      }
    });
  }

  scanAdaptiveFrames();
  var frameResizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(frameResizeTimer);
    frameResizeTimer = setTimeout(scanAdaptiveFrames, 140);
  }, { passive: true });

  /* 17. Live Notification Feed & Subscriber Status Bell */
  var notifBadge = document.getElementById('druk-notif-count');
  var notifListEl = document.getElementById('druk-notif-list');
  var notifBtn = document.getElementById('druk-notif-btn');
  var notifItems = [];

  function escapeNotifHtml(s) {
    return String(s || '').replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }

  function renderNotifList() {
    if (!notifListEl) return;
    var useDz = document.documentElement.getAttribute('data-druk-lang') === 'dz';
    if (!notifItems.length) {
      notifListEl.innerHTML = '<p style="margin:0;color:var(--muted);text-align:center;padding:1.25rem;" data-en="No new notifications right now." data-dz="ད་ལྟོ་བརྡ་འཕྲིན་གསརཔ་མིན་འདུག">' +
        (useDz ? 'ད་ལྟོ་བརྡ་འཕྲིན་གསརཔ་མིན་འདུག' : 'No new notifications right now.') + '</p>';
      return;
    }
    notifListEl.innerHTML = notifItems.map(function (item) {
      var ttl = (useDz && item.dzongkha_title) ? item.dzongkha_title : item.title;
      return '<a href="' + escapeNotifHtml(item.action_url) + '" class="druk-notif-item ' + (item.is_personal ? 'is-personal' : '') + '">' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">' +
        '<strong style="font-size:0.88rem;color:var(--maroon);">' + escapeNotifHtml(ttl) + '</strong>' +
        '<span style="font-size:0.7rem;color:var(--muted);white-space:nowrap;">' + escapeNotifHtml(item.time) + '</span>' +
        '</div>' +
        (item.message ? '<p style="margin:0.3rem 0 0;font-size:0.82rem;color:var(--ink);">' + escapeNotifHtml(item.message) + '</p>' : '') +
        '</a>';
    }).join('');
  }

  function refreshNotifFeed() {
    if (!cfg.notificationsUrl || !notifBadge) return;
    fetch(cfg.notificationsUrl, { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!data || !data.ok || !Array.isArray(data.items)) return;
        notifItems = data.items;
        var seenTs = 0;
        try { seenTs = parseInt(localStorage.getItem('druk_notif_seen_ts') || '0', 10) || 0; } catch (_) {}
        var unseenCount = notifItems.filter(function (i) { return (i.ts || 0) > seenTs; }).length;
        notifBadge.textContent = String(unseenCount);
        renderNotifList();
      })
      .catch(function () {});
  }

  if (notifBtn) {
    notifBtn.addEventListener('click', function () {
      var latestTs = notifItems.reduce(function (m, i) { return Math.max(m, i.ts || 0); }, Math.floor(Date.now() / 1000));
      try { localStorage.setItem('druk_notif_seen_ts', String(latestTs)); } catch (_) {}
      if (notifBadge) notifBadge.textContent = '0';
      if (cfg.notificationsReadUrl) {
        fetch(cfg.notificationsReadUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
          body: JSON.stringify({})
        }).catch(function () {});
      }
      renderNotifList();
    });
  }

  refreshNotifFeed();

  /* 18. Real-Time Footer Visitor Counter Heartbeat */
  var visitorNodes = {
    online: document.querySelectorAll('[data-visitor-stat="online"]'),
    today: document.querySelectorAll('[data-visitor-stat="today"]'),
    weekly: document.querySelectorAll('[data-visitor-stat="weekly"]'),
    monthly: document.querySelectorAll('[data-visitor-stat="monthly"]')
  };
  function updateVisitorNodes(stats) {
    if (!stats) return;
    Object.keys(visitorNodes).forEach(function (k) {
      if (stats[k] === undefined || stats[k] === null) return;
      var formatted = Number(stats[k]).toLocaleString('en-US');
      visitorNodes[k].forEach(function (el) { el.textContent = formatted; });
    });
  }
  function pingRealtimeVisitors() {
    if (document.hidden || !cfg.visitorPingUrl || !visitorNodes.today.length) return;
    fetch(cfg.visitorPingUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
      body: JSON.stringify({})
    })
      .then(function (r) { return r.json(); })
      .then(function (data) { if (data && data.ok && data.stats) updateVisitorNodes(data.stats); })
      .catch(function () {});
  }
  if (visitorNodes.today.length && cfg.visitorPingUrl) {
    setInterval(pingRealtimeVisitors, 25000);
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) pingRealtimeVisitors();
    });
  }

  /* 19. Deferred IntersectionObserver Loader for Optional Facebook Page Plugin */
  var fbLazySlots = document.querySelectorAll('[data-fb-lazy-iframe]');
  if (fbLazySlots.length) {
    var mountFbSlot = function (slot) {
      if (slot.getAttribute('data-fb-mounted') === '1') return;
      slot.setAttribute('data-fb-mounted', '1');
      var src = slot.getAttribute('data-fb-lazy-iframe');
      if (!src) return;
      var ifr = document.createElement('iframe');
      ifr.src = src;
      ifr.title = 'Gyalchi Sarshog Facebook Feed';
      ifr.loading = 'lazy';
      ifr.width = '320';
      ifr.height = '210';
      ifr.style.cssText = 'border:none;overflow:hidden;width:100%;height:210px;border-radius:0.3rem;background:#FFFFFF;';
      ifr.setAttribute('allowfullscreen', 'true');
      ifr.setAttribute('allow', 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share');
      slot.innerHTML = '';
      slot.appendChild(ifr);
    };
    if ('IntersectionObserver' in window) {
      var fbObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            mountFbSlot(entry.target);
            fbObs.unobserve(entry.target);
          }
        });
      }, { rootMargin: '250px' });
      fbLazySlots.forEach(function (el) { fbObs.observe(el); });
    } else {
      fbLazySlots.forEach(mountFbSlot);
    }
  }
})();
