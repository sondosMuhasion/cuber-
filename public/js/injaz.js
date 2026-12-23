/* ============================================================
   إنجاز — سكربت الواجهة الموحد (بدون مكتبات خارجية)
   ------------------------------------------------------------
   الأقسام:
   1) الوضع الداكن/الفاتح      2) القائمة المنسدلة للحساب
   3) الإشعارات المنبثقة (Toast) 4) تأكيد الحذف
   5) معاينة اسم الملف المختار   6) سلايدر صور الخريجين
   7) صفحة تسجيل الدخول          8) قروب الفريق (المحادثة)
   ============================================================ */
(function () {
  'use strict';

  /* ============ 1) الوضع الداكن / الفاتح ============ */
  var THEME_KEY = 'injaz-theme';

  function currentTheme() {
    return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function updateThemeUi() {
    var isDark = currentTheme() === 'dark';
    document.querySelectorAll('[data-theme-label]').forEach(function (el) {
      el.textContent = isDark ? 'داكن' : 'فاتح';
    });
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      btn.textContent = isDark ? 'التبديل إلى الوضع الفاتح' : 'التبديل إلى الوضع الداكن';
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    });
  }

  function applyTheme(theme, animate) {
    if (animate) {
      document.documentElement.classList.add('theme-fade');
      window.setTimeout(function () {
        document.documentElement.classList.remove('theme-fade');
      }, 350);
    }
    document.documentElement.setAttribute('data-theme', theme);
    try { localStorage.setItem(THEME_KEY, theme); } catch (e) {}
    updateThemeUi();
  }

  function toggleTheme() {
    applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
  }

  window.toggleTheme = toggleTheme;

  /* ============ 3) الإشعارات المنبثقة (Toast) ============ */
  var toastTimer = null;

  function showToast(message, type) {
    var toast = document.getElementById('toast');
    if (!toast || !message) { return; }
    toast.textContent = message;
    toast.classList.toggle('error', type === 'error');
    toast.classList.add('show');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toast.classList.remove('show');
    }, 4500);
  }

  window.showToast = showToast;

  /* ============ 5) حجم الملف بصيغة مقروءة ============ */
  function humanSize(bytes) {
    if (bytes >= 1024 * 1024) { return (bytes / (1024 * 1024)).toFixed(1) + ' ميجابايت'; }
    if (bytes >= 1024) { return Math.round(bytes / 1024) + ' كيلوبايت'; }
    return bytes + ' بايت';
  }

  /* ============ 8) قروب الفريق (المحادثة) ============ */
  function initChat(root) {
    var messagesUrl = root.getAttribute('data-messages-url');
    var storeUrl = root.getAttribute('data-store-url');
    var messageUrlTemplate = root.getAttribute('data-message-url-template') || '';
    var canPost = root.getAttribute('data-can-post') === '1';
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

    var listEl = root.querySelector('[data-chat-messages]');
    var form = root.querySelector('[data-chat-form]');
    var input = root.querySelector('[data-chat-input]');
    var editingBar = root.querySelector('[data-chat-editing]');
    var editingText = root.querySelector('[data-chat-editing-text]');
    var cancelEditBtn = root.querySelector('[data-chat-cancel-edit]');
    var emojiToggle = root.querySelector('[data-emoji-toggle]');
    var emojiPicker = root.querySelector('[data-emoji-picker]');
    var statusEl = root.querySelector('[data-chat-status]');

    if (!listEl || !messagesUrl) { return; }

    var cache = [];
    var lastSignature = '';
    var editingId = null;
    var busy = false;
    var firstLoad = true;

    function headers(extra) {
      var h = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
      if (csrf) { h['X-CSRF-TOKEN'] = csrf; }
      if (extra) { Object.keys(extra).forEach(function (k) { h[k] = extra[k]; }); }
      return h;
    }

    function messageUrl(id) {
      return messageUrlTemplate.replace('__ID__', String(id));
    }

    function nearBottom() {
      return listEl.scrollHeight - listEl.scrollTop - listEl.clientHeight < 90;
    }

    function scrollToBottom() {
      listEl.scrollTop = listEl.scrollHeight;
    }

    function updateStatus(text) {
      if (statusEl) { statusEl.textContent = text; }
    }

    function renderEmpty() {
      listEl.innerHTML = '';
      var box = document.createElement('div');
      box.className = 'chat-empty';
      var icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      icon.setAttribute('class', 'ic');
      var use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
      use.setAttribute('href', '#i-message');
      icon.appendChild(use);
      var b = document.createElement('b');
      b.textContent = 'لا توجد رسائل بعد';
      var p = document.createElement('p');
      p.textContent = 'ابدأ المحادثة مع فريقك بإرسال أول رسالة.';
      box.appendChild(icon);
      box.appendChild(b);
      box.appendChild(p);
      listEl.appendChild(box);
    }

    function buildMessage(m) {
      var wrap = document.createElement('div');
      wrap.className = 'bubble msg' + (m.mine ? ' mine' : '');
      wrap.setAttribute('data-id', String(m.id));

      var head = document.createElement('div');
      head.className = 'msg-head';
      var b = document.createElement('b');
      b.textContent = m.author.name;
      head.appendChild(b);

      if (m.author.is_supervisor) {
        var sup = document.createElement('span');
        sup.className = 'msg-role';
        sup.textContent = 'المشرف';
        head.appendChild(sup);
      } else if (m.author.role_label && m.author.role_label !== 'طالب') {
        var role = document.createElement('span');
        role.className = 'msg-role';
        role.textContent = m.author.role_label;
        head.appendChild(role);
      }

      var time = document.createElement('time');
      time.textContent = m.time;
      head.appendChild(time);
      wrap.appendChild(head);

      var body = document.createElement('div');
      body.className = 'msg-body';
      body.textContent = m.body;
      wrap.appendChild(body);

      if (m.edited || m.can_edit || m.can_delete) {
        var foot = document.createElement('div');
        foot.className = 'msg-foot';

        if (m.edited) {
          var edited = document.createElement('span');
          edited.className = 'msg-edited';
          edited.textContent = 'معدّلة';
          foot.appendChild(edited);
        }

        if (m.can_edit) {
          var editBtn = document.createElement('button');
          editBtn.type = 'button';
          editBtn.className = 'msg-act';
          editBtn.setAttribute('data-action', 'edit');
          editBtn.textContent = 'تعديل';
          foot.appendChild(editBtn);
        }

        if (m.can_delete) {
          var delBtn = document.createElement('button');
          delBtn.type = 'button';
          delBtn.className = 'msg-act danger';
          delBtn.setAttribute('data-action', 'delete');
          delBtn.textContent = 'حذف';
          foot.appendChild(delBtn);
        }

        wrap.appendChild(foot);
      }

      return wrap;
    }

    function render(messages) {
      var wasNearBottom = nearBottom() || firstLoad;
      listEl.innerHTML = '';

      if (!messages.length) {
        renderEmpty();
      } else {
        var frag = document.createDocumentFragment();
        messages.forEach(function (m) { frag.appendChild(buildMessage(m)); });
        listEl.appendChild(frag);
      }

      if (wasNearBottom) { scrollToBottom(); }
      firstLoad = false;
    }

    function fetchMessages(force) {
      return fetch(messagesUrl, { headers: headers(), credentials: 'same-origin' })
        .then(function (res) {
          if (!res.ok) { throw new Error('تعذر تحميل الرسائل'); }
          return res.json();
        })
        .then(function (data) {
          var messages = data.messages || [];
          var signature = JSON.stringify(messages);
          cache = messages;
          updateStatus('متصل · يتم التحديث تلقائياً');
          if (force || signature !== lastSignature) {
            lastSignature = signature;
            render(messages);
          }
        })
        .catch(function () {
          updateStatus('تعذر الاتصال بالخادم، تتم إعادة المحاولة...');
        });
    }

    function resetEditing() {
      editingId = null;
      if (editingBar) { editingBar.classList.remove('open'); }
      if (editingText) { editingText.textContent = ''; }
    }

    function startEditing(id) {
      var msg = cache.find(function (m) { return String(m.id) === String(id); });
      if (!msg || !input) { return; }
      editingId = msg.id;
      input.value = msg.body;
      if (editingBar) { editingBar.classList.add('open'); }
      if (editingText) { editingText.textContent = 'تعديل الرسالة: ' + (msg.body.length > 60 ? msg.body.slice(0, 60) + '…' : msg.body); }
      input.focus();
      input.setSelectionRange(input.value.length, input.value.length);
    }

    /* --- إرسال / تعديل --- */
    if (form && input) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (busy) { return; }
        var body = input.value.trim();
        if (!body) {
          showToast('اكتب نص الرسالة أولاً.', 'error');
          input.focus();
          return;
        }
        if (body.length > 1000) {
          showToast('الرسالة طويلة جداً (الحد 1000 حرف).', 'error');
          return;
        }

        busy = true;
        var isEdit = editingId !== null;
        var url = isEdit ? messageUrl(editingId) : storeUrl;
        var method = isEdit ? 'PATCH' : 'POST';

        fetch(url, {
          method: method,
          headers: headers({ 'Content-Type': 'application/json' }),
          credentials: 'same-origin',
          body: JSON.stringify({ body: body })
        })
          .then(function (res) {
            if (res.status === 422) {
              return res.json().then(function (data) {
                var first = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'بيانات غير صحيحة');
                throw new Error(first);
              });
            }
            if (res.status === 403) { throw new Error('لا يمكنك تنفيذ هذا الإجراء.'); }
            if (res.status === 419) { throw new Error('انتهت صلاحية الجلسة، حدّث الصفحة وحاول مجدداً.'); }
            if (!res.ok) { throw new Error('تعذر إرسال الرسالة.'); }
            return res.json();
          })
          .then(function () {
            input.value = '';
            resetEditing();
            firstLoad = true;
            return fetchMessages(true).then(scrollToBottom);
          })
          .catch(function (err) {
            showToast(err.message || 'حدث خطأ، حاول مجدداً.', 'error');
          })
          .finally(function () { busy = false; });
      });
    }

    /* --- أزرار التعديل والحذف داخل الرسائل --- */
    listEl.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-action]');
      if (!btn) { return; }
      var wrap = btn.closest('.msg');
      if (!wrap) { return; }
      var id = wrap.getAttribute('data-id');
      var action = btn.getAttribute('data-action');

      if (action === 'edit') {
        startEditing(id);
        return;
      }

      if (action === 'delete') {
        if (!window.confirm('هل تريد حذف هذه الرسالة نهائياً؟')) { return; }
        fetch(messageUrl(id), { method: 'DELETE', headers: headers(), credentials: 'same-origin' })
          .then(function (res) {
            if (res.status === 403) { throw new Error('لا تملك صلاحية حذف هذه الرسالة.'); }
            if (!res.ok) { throw new Error('تعذر حذف الرسالة.'); }
            if (editingId !== null && String(editingId) === String(id)) {
              resetEditing();
              if (input) { input.value = ''; }
            }
            firstLoad = true;
            return fetchMessages(true);
          })
          .catch(function (err) { showToast(err.message || 'حدث خطأ، حاول مجدداً.', 'error'); });
      }
    });

    if (cancelEditBtn) {
      cancelEditBtn.addEventListener('click', function () {
        resetEditing();
        if (input) { input.value = ''; input.focus(); }
      });
    }

    /* --- منتقي الإيموجي --- */
    if (emojiToggle && emojiPicker && input) {
      emojiToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        emojiPicker.classList.toggle('open');
      });

      emojiPicker.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-emoji]');
        if (!btn) { return; }
        var emoji = btn.getAttribute('data-emoji');
        var start = input.selectionStart || input.value.length;
        var end = input.selectionEnd || input.value.length;
        input.value = input.value.slice(0, start) + emoji + input.value.slice(end);
        var pos = start + emoji.length;
        input.focus();
        try { input.setSelectionRange(pos, pos); } catch (err) {}
      });

      document.addEventListener('click', function (e) {
        if (!emojiPicker.contains(e.target) && e.target !== emojiToggle && !emojiToggle.contains(e.target)) {
          emojiPicker.classList.remove('open');
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { emojiPicker.classList.remove('open'); }
      });
    }

    /* --- التحديث التلقائي كل 4 ثوانٍ --- */
    fetchMessages(true);
    window.setInterval(function () {
      if (document.hidden) { return; }
      fetchMessages(false);
    }, 4000);
  }

  /* ============ التهيئة عند تحميل الصفحة ============ */
  document.addEventListener('DOMContentLoaded', function () {
    /* 1) المظهر */
    var stored = 'light';
    try { stored = localStorage.getItem(THEME_KEY) || 'light'; } catch (e) {}
    if (stored !== 'dark' && stored !== 'light') { stored = 'light'; }
    document.documentElement.setAttribute('data-theme', stored);
    updateThemeUi();

    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      btn.addEventListener('click', toggleTheme);
    });

    /* 2) قائمة الحساب المنسدلة */
    var trigger = document.querySelector('[data-profile-trigger]');
    var menu = document.querySelector('[data-profile-menu]');
    if (trigger && menu) {
      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = menu.classList.toggle('open');
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.addEventListener('click', function (e) {
        if (!menu.classList.contains('open')) { return; }
        if (!menu.contains(e.target) && !trigger.contains(e.target)) {
          menu.classList.remove('open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.classList.contains('open')) {
          menu.classList.remove('open');
          trigger.setAttribute('aria-expanded', 'false');
          trigger.focus();
        }
      });
    }

    /* 3) إشعار الفلاش من الخادم (success / error) */
    var toast = document.getElementById('toast');
    if (toast && toast.getAttribute('data-message')) {
      showToast(toast.getAttribute('data-message'), toast.getAttribute('data-type') || 'success');
    }

    /* 4) تأكيد قبل الحذف: <form data-confirm="نص السؤال"> */
    document.addEventListener('submit', function (e) {
      var form = e.target.closest ? e.target.closest('form[data-confirm]') : null;
      if (form && !window.confirm(form.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    });

    /* 5) معاينة اسم الملف المختار: <input type="file" data-file-target="elemId"> */
    document.querySelectorAll('input[type=file][data-file-target]').forEach(function (fileInput) {
      fileInput.addEventListener('change', function () {
        var target = document.getElementById(fileInput.getAttribute('data-file-target'));
        if (!target) { return; }
        var file = fileInput.files && fileInput.files[0];
        target.textContent = file ? 'الملف المختار: ' + file.name + ' (' + humanSize(file.size) + ')' : '';
      });
    });

    /* 6) سلايدر صور الخريجين: يتغير تلقائياً كل 4 ثوانٍ */
    document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
      var slides = Array.prototype.slice.call(carousel.querySelectorAll('.graduate-slide'));
      var dots = Array.prototype.slice.call(carousel.querySelectorAll('[data-slide-dot]'));
      var prevBtn = carousel.querySelector('[data-slide-prev]');
      var nextBtn = carousel.querySelector('[data-slide-next]');
      if (slides.length < 2) { return; }

      var index = slides.findIndex(function (s) { return s.classList.contains('active'); });
      if (index < 0) { index = 0; }
      var timer = null;

      function show(next) {
        index = (next + slides.length) % slides.length;
        slides.forEach(function (slide, i) { slide.classList.toggle('active', i === index); });
        dots.forEach(function (dot, i) {
          dot.classList.toggle('active', i === index);
          dot.setAttribute('aria-current', i === index ? 'true' : 'false');
        });
      }

      function start() {
        window.clearInterval(timer);
        timer = window.setInterval(function () { show(index + 1); }, 4000);
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', function () { show(index - 1); start(); });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', function () { show(index + 1); start(); });
      }
      dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () { show(i); start(); });
      });

      show(index);
      start();
    });

    /* 7) صفحة تسجيل الدخول: تبويبات الأدوار + شاشة البداية + إظهار كلمة السر */
    var loginForm = document.querySelector('[data-login-form]');
    if (loginForm) {
      var roleInput = loginForm.querySelector('[data-role-input]');
      var identifierInput = loginForm.querySelector('[data-identifier-input]');
      var identifierLabel = loginForm.querySelector('[data-identifier-label]');
      var tabs = Array.prototype.slice.call(loginForm.querySelectorAll('[data-role-tab]'));

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var role = tab.getAttribute('data-role');
          tabs.forEach(function (t) {
            t.classList.toggle('active', t === tab);
            t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
          });
          if (roleInput) { roleInput.value = role; }
          if (identifierLabel) { identifierLabel.textContent = tab.getAttribute('data-label'); }
          if (identifierInput) {
            identifierInput.placeholder = tab.getAttribute('data-placeholder');
            identifierInput.setAttribute('inputmode', role === 'admin' ? 'text' : 'numeric');
            identifierInput.focus();
          }
        });
      });

      /* شاشة البداية: رمز شفاف داخل إطار بيضاوي تحيط به هالة، وتحته خط تحميل عادي والنسبة من 100.
         عند اكتمال التحميل يصغر الرمز ويطير إلى مكانه أعلى صفحة الدخول ثم تُدخل الصفحة بحركة ناعمة.
         التقدّم يُحسب من الوقت الفعلي (Date.now) بمؤثرين: requestAnimationFrame للرسم السلس،
         وsetInterval احتياطي يضمن عدم تجمّد الشاشة إن توقف rAF (تبويب في الخلفية مثلاً). */
      var splash = document.getElementById('splash');
      if (splash) {
        var root = document.documentElement;
        var authPage = document.querySelector('.auth-page');
        var splashLogo = document.getElementById('splashLogo');
        var splashBar = document.getElementById('splashBar');
        var progressTrack = splashBar ? splashBar.parentNode : null;
        var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

        var LOAD_MS = 2400;      // مدة امتلاء الخط إلى 92%
        var MAX_WAIT_MS = 3600;  // أقصى انتظار لتحميل الصفحة قبل المتابعة تلقائياً
        var TAIL_MS = 240;       // مدة إكمال آخر 8% بعد جهوز الصفحة
        var HOLD_MS = 420;       // وقفة قصيرة عند 100% لإبراز الشعار المكتمل قبل انطلاقه
        var FLY_MS = 900;        // مدة طيران الشعار إلى مكانه أعلى الصفحة
        var now = function () { return Date.now(); };
        var startedAt = now();
        var loadedAt = null;
        var flying = false;
        var done = false;
        var landingTarget = null;
        var rafId = null;
        var watchdogId = null;
        var holdId = null;
        var finishTimer = null;
        var lastPercent = -1;
        var lastProgress = -1;

        /* الخط الدودي المتحرك الذي يبني الحلقة اللانهائية للشعار (انظر wormStart في الأسفل) */
        var NS = 'http://www.w3.org/2000/svg';
        var fx = document.getElementById('splashFx');
        var emblem = splash.querySelector('.splash-emblem');
        var wormRaf = null;
        var wormSparks = [];
        var wormStop = function () {
          if (wormRaf !== null) { window.cancelAnimationFrame(wormRaf); wormRaf = null; }
          for (var i = 0; i < wormSparks.length; i++) {
            if (wormSparks[i].el && wormSparks[i].el.parentNode) { wormSparks[i].el.parentNode.removeChild(wormSparks[i].el); }
          }
          wormSparks.length = 0;
        };

        if (document.readyState === 'complete') {
          loadedAt = 0;
        } else {
          window.addEventListener('load', function () {
            if (loadedAt === null) { loadedAt = Math.max(0, now() - startedAt); }
            step();
          }, { once: true });
        }

        // منع التفاعل مع نموذج الدخول المخفي أثناء الشاشة التمهيدية (حتى لا يُكتب في الحقول أو يُرسل النموذج)
        if (authPage) { authPage.setAttribute('inert', ''); }
        try { splash.focus({ preventScroll: true }); } catch (err) { try { splash.focus(); } catch (e2) {} }

        var setProgress = function (value) {
          var p = Math.max(0, Math.min(1, value));
          if (Math.abs(p - lastProgress) > 0.0005) {
            lastProgress = p;
            if (splashBar) { splashBar.style.transform = 'scaleX(' + p + ')'; }
          }
          var percent = Math.round(p * 100);
          if (percent !== lastPercent) {
            lastPercent = percent;
            if (progressTrack) { progressTrack.setAttribute('aria-valuenow', percent); }
          }
        };

        var clearTimeline = function () {
          if (rafId !== null) { window.cancelAnimationFrame(rafId); rafId = null; }
          if (watchdogId !== null) { window.clearInterval(watchdogId); watchdogId = null; }
          if (holdId !== null) { window.clearTimeout(holdId); holdId = null; }
          wormStop();
        };

        /* ---------- الخط الدودي: ينساب من يسار الشاشة ويبني الحلقة اللانهائية ثم يستقر تحت القبعة ---------- */
        var WORM_DELAY_MS = 130;        // انتظار قصير قبل انطلاق الخط
        var WORM_BODY = 172;            // طول جسم الخط الدودي بوحدات viewBox (344)
        var WORM_AMP = 10;              // أقصى تمايل جانبي للجسم
        var WORM_LAMBDA = 56;           // طول الموجة
        var WORM_OMEGA = 15.5;          // سرعة انتشار الموجة (راديان/ثانية)
        var WORM_SLICES = 16;           // عدد شرائح الجسم (لتضييق الذيل تدريجياً)
        var WORM_SAMPLES = 48;          // عدد نقاط جسم الخط
        var worm = null;
        var wormBuilt = false;
        var wormStartAt = null;
        var wormLastTs = null;
        var wormLastSpark = 0;
        var clamp01 = function (v) { return v < 0 ? 0 : (v > 1 ? 1 : v); };
        var easeInOutSine = function (t) { return 0.5 - 0.5 * Math.cos(Math.PI * clamp01(t)); };

        // تجهيز مسار الحركة: امتداد أفقي من حافة يسار الشاشة إلى أول الحلقة + مسار الحلقة المرسوم في SVG
        var wormInit = function () {
          if (!fx || !emblem) { return false; }
          var path = document.getElementById('splashWormPath');
          var glow = document.getElementById('splashWormGlow');
          var core = document.getElementById('splashDrawnCore');
          var coreGlow = document.getElementById('splashDrawnGlow');
          var headDot = document.getElementById('splashHeadDot');
          var headHalo = document.getElementById('splashHeadHalo');
          var slicesGroup = document.getElementById('splashWormSlices');
          var sparksGroup = document.getElementById('splashSparks');
          if (!path || !glow || !slicesGroup || typeof path.getTotalLength !== 'function') { return false; }

          var pathLen = 0;
          try { pathLen = path.getTotalLength(); } catch (err) { return false; }
          if (!(pathLen > 10)) { return false; }
          var p0 = path.getPointAtLength(0);

          // حافة يسار الشاشة بوحدات viewBox حتى يبدأ الخط من خارج الشاشة تماماً أياً كان عرضها
          var rect = emblem.getBoundingClientRect();
          var emblemW = rect.width > 1 ? rect.width : 232;
          var unitsPerPx = 344 / emblemW;
          var entryFrom = Math.min(p0.x - 40, -rect.left * unitsPerPx - 26);
          var leadLen = p0.x - entryFrom;
          var total = leadLen + pathLen;

          // إعادة أخذ العينات بخطوات متساوية الطول لتسهيل البحث الفوري عن أي نقطة على المسار
          var step = 1.2;
          var count = Math.max(2, Math.ceil(total / step));
          step = total / count;
          var tx = new Float32Array(count + 1);
          var ty = new Float32Array(count + 1);
          for (var i = 0; i <= count; i++) {
            var s = i * step;
            if (s <= leadLen) { tx[i] = entryFrom + s; ty[i] = p0.y; }
            else { var pt = path.getPointAtLength(s - leadLen); tx[i] = pt.x; ty[i] = pt.y; }
          }

          // إنشاء شرائح الجسم (سماكات متناقصة من الرأس إلى الذيل)
          slicesGroup.innerHTML = '';
          var sliceEls = [];
          for (var j = 0; j < WORM_SLICES; j++) {
            var el = document.createElementNS(NS, 'path');
            var k = (j + 0.5) / WORM_SLICES;
            el.setAttribute('fill', 'none');
            el.setAttribute('stroke', 'url(#splashDrawnGrad)');
            el.setAttribute('stroke-linecap', 'round');
            el.setAttribute('stroke-linejoin', 'round');
            el.setAttribute('stroke-width', (6.3 - 4.9 * Math.pow(k, 0.82)).toFixed(2));
            slicesGroup.appendChild(el);
            sliceEls.push(el);
          }

          // مدة الحركة الكاملة: تنساب من حافة الشاشة ثم ترسم الحلقة في منحنى سرعة واحد ناعم (تسارع → ذروة → استقرار)
          var durMs = Math.max(1500, Math.min(2000, 1500 + leadLen * 0.25));

          worm = {
            pathLen: pathLen, leadLen: leadLen, total: total, step: step, count: count,
            durSec: durMs / 1000,
            tx: tx, ty: ty, glow: glow, core: core, coreGlow: coreGlow,
            headDot: headDot, headHalo: headHalo, slices: sliceEls, sparksGroup: sparksGroup,
            bx: new Float32Array(WORM_SAMPLES), by: new Float32Array(WORM_SAMPLES), valid: 0
          };

          if (core && coreGlow) {
            core.style.strokeDasharray = '1';
            coreGlow.style.strokeDasharray = '1';
            core.style.strokeDashoffset = '1';
            coreGlow.style.strokeDashoffset = '1';
          }
          return true;
        };

        // نقطة على المسار عند طول قوسي معيّن (استيفاء خطي بين عينات المسار)
        var wormAt = function (s, out) {
          var u = s / worm.step;
          if (u <= 0) { u = 0; }
          if (u >= worm.count) { u = worm.count; }
          var i = Math.floor(u);
          if (i >= worm.count) { i = worm.count - 1; }
          var f = u - i;
          out.x = worm.tx[i] + (worm.tx[i + 1] - worm.tx[i]) * f;
          out.y = worm.ty[i] + (worm.ty[i + 1] - worm.ty[i]) * f;
        };

        var wPtA = { x: 0, y: 0 };
        var wPtB = { x: 0, y: 0 };
        var wPtC = { x: 0, y: 0 };

        // رسم جسم الخط الدودي عند موضع الرأس sHead مع تموّج مرن يتلاشى كلما استقر في مكانه
        var wormDraw = function (sHead, seconds, settle) {
          var M = WORM_SAMPLES;
          var bodyLen = Math.min(WORM_BODY, Math.max(0, sHead));
          var bx = worm.bx;
          var by = worm.by;
          var kWave = (Math.PI * 2) / WORM_LAMBDA;
          var valid = 0;

          if (bodyLen > 0.5) {
            valid = M;
            for (var i = 0; i < M; i++) {
              var d = (i / (M - 1)) * bodyLen;
              var s = sHead - d;
              if (s < 0) { valid = i; break; }
              wormAt(s, wPtA);
              var rel = d / WORM_BODY;
              // غلاف التمايل: صفر عند الرأس، أقصى تموّج في المنتصف، ويتلاشى عند الذيل
              var env = Math.sin(Math.PI * Math.pow(rel, 0.85));
              var amp = WORM_AMP * settle * env;
              if (amp > 0.02) {
                wormAt(s + 1.2, wPtB);
                wormAt(s - 1.2, wPtC);
                var tanX = wPtB.x - wPtC.x;
                var tanY = wPtB.y - wPtC.y;
                var tanLen = Math.sqrt(tanX * tanX + tanY * tanY) || 1;
                var off = amp * Math.sin(kWave * d - WORM_OMEGA * seconds);
                bx[i] = wPtA.x + (-tanY / tanLen) * off;
                by[i] = wPtA.y + (tanX / tanLen) * off;
              } else {
                bx[i] = wPtA.x;
                by[i] = wPtA.y;
              }
            }
          }
          worm.valid = valid;

          // مسار التوهج المحيط بجسم الخط
          var dGlow = '';
          var dStr = '';
          for (var g = 0; g < valid; g++) {
            dStr += (g === 0 ? 'M' : 'L') + bx[g].toFixed(1) + ' ' + by[g].toFixed(1) + ' ';
          }
          dGlow = dStr;
          worm.glow.setAttribute('d', dGlow);

          // شرائح الجسم (كل شريحة جزء من المنحنى بسماكة مختلفة)
          var SL = WORM_SLICES;
          for (var j = 0; j < SL; j++) {
            var i0 = Math.round(j * (M - 1) / SL);
            var i1 = Math.round((j + 1) * (M - 1) / SL) + 1;
            if (i1 > valid - 1) { i1 = valid - 1; }
            var seg = '';
            for (var q = i0; q <= i1; q++) {
              seg += (q === i0 ? 'M' : 'L') + bx[q].toFixed(1) + ' ' + by[q].toFixed(1) + ' ';
            }
            worm.slices[j].setAttribute('d', (i0 < i1) ? seg : '');
          }

          // رأس الخط المضيء
          if (valid > 0 && sHead >= 0) {
            var hx = bx[0], hy = by[0];
            if (worm.headDot) { worm.headDot.setAttribute('cx', hx.toFixed(1)); worm.headDot.setAttribute('cy', hy.toFixed(1)); }
            if (worm.headHalo) {
              worm.headHalo.setAttribute('cx', hx.toFixed(1));
              worm.headHalo.setAttribute('cy', hy.toFixed(1));
            }
            return { x: hx, y: hy };
          }
          return null;
        };

        // شرارات صغيرة تتناثر خلف رأس الخط ثم تتلاشى
        var wormEmit = function (ts, head, tracing) {
          if (!head || !worm.sparksGroup) { return; }
          var gap = tracing ? 38 : 52;
          if (ts - wormLastSpark < gap) { return; }
          wormLastSpark = ts;
          var n = tracing ? 2 : 1;
          for (var i = 0; i < n; i++) {
            var el = document.createElementNS(NS, 'circle');
            var r = 0.9 + Math.random() * 1.5;
            el.setAttribute('r', r.toFixed(2));
            el.setAttribute('fill', Math.random() < 0.45 ? '#ffffff' : '#e4ff9a');
            worm.sparksGroup.appendChild(el);
            var ang = Math.random() * Math.PI * 2;
            var sp = 14 + Math.random() * 34;
            wormSparks.push({
              el: el, x: head.x + (Math.random() - 0.5) * 6, y: head.y + (Math.random() - 0.5) * 6,
              vx: Math.cos(ang) * sp, vy: Math.sin(ang) * sp - 10,
              r: r, life: 0, max: 0.42 + Math.random() * 0.3
            });
          }
          while (wormSparks.length > 26) {
            var old = wormSparks.shift();
            if (old.el.parentNode) { old.el.parentNode.removeChild(old.el); }
          }
        };

        var wormUpdateSparks = function (dt) {
          for (var i = wormSparks.length - 1; i >= 0; i--) {
            var sp = wormSparks[i];
            sp.life += dt;
            if (sp.life >= sp.max) {
              if (sp.el.parentNode) { sp.el.parentNode.removeChild(sp.el); }
              wormSparks.splice(i, 1);
              continue;
            }
            sp.x += sp.vx * dt;
            sp.y += sp.vy * dt;
            sp.vy += 26 * dt;
            var k = sp.life / sp.max;
            sp.el.setAttribute('cx', sp.x.toFixed(1));
            sp.el.setAttribute('cy', sp.y.toFixed(1));
            sp.el.setAttribute('r', (sp.r * (1 - k) * (1 - k * 0.4)).toFixed(2));
            sp.el.setAttribute('opacity', (1 - k).toFixed(2));
          }
        };

        var wormFrame = function (ts) {
          wormRaf = null;
          if (wormBuilt || flying || done || !worm) { return; }
          if (wormStartAt === null) { wormStartAt = ts; wormLastTs = ts; }
          var elapsed = ts - wormStartAt;
          var dt = Math.min(0.05, Math.max(0, (ts - (wormLastTs === null ? ts : wormLastTs)) / 1000));
          wormLastTs = ts;

          var t = (elapsed - WORM_DELAY_MS) / 1000;
          var u = clamp01(t / worm.durSec);
          var sHead = worm.total * easeInOutSine(u);
          var traced = clamp01((sHead - worm.leadLen) / worm.pathLen);
          var tracing = sHead > worm.leadLen;
          var finished = t > 0 && u >= 1;

          // شدة التموّج: مرنة أثناء الانسياب والرسم ثم تستقر الحلقة بنعومة قبل اكتمالها
          var settle = 1 - easeInOutSine((traced - 0.55) / 0.45);

          var head = wormDraw(t > 0 ? sHead : 0, t > 0 ? t : 0, settle);

          // الخط المرسوم الثابت الذي يبقى خلف الخط الدودي (يتقدم مع الرأس ثم يكتمل عند الاستقرار)
          var prog = traced;
          if (worm.core) { worm.core.style.strokeDashoffset = (1 - prog).toFixed(4); }
          if (worm.coreGlow) { worm.coreGlow.style.strokeDashoffset = (1 - prog).toFixed(4); }

          if (finished) {
            wormBuilt = true;
            wormUpdateSparks(dt);
            // اكتملت الحلقة: يظهر الشعار الكامل (القبعة والترس وزر التشغيل) فوق الخط المستقر
            splash.classList.add('is-built');
            return;
          }

          if (t > 0) {
            wormEmit(ts, head, tracing);
            wormUpdateSparks(dt);
          }
          wormRaf = window.requestAnimationFrame(wormFrame);
        };

        var wormStart = function () {
          if (reduceMotion || document.hidden || !fx) {
            // بدون حركة أو في تبويب مخفي: يظهر الشعار النهائي مباشرةً
            splash.classList.add('is-built');
            wormBuilt = true;
            return;
          }
          if (!wormInit()) {
            splash.classList.add('is-built');
            wormBuilt = true;
            return;
          }
          wormStartAt = null;
          wormLastTs = null;
          wormLastSpark = 0;
          wormRaf = window.requestAnimationFrame(wormFrame);
        };

        // شعار العلامة الظاهر في أعلى صفحة الدخول (شاشة كبيرة أو هاتف)
        var visibleBrandLogo = function () {
          var logos = document.querySelectorAll('.auth-brand .brand-emblem, .auth-mobile-brand .brand-emblem');
          for (var i = 0; i < logos.length; i++) {
            var rect = logos[i].getBoundingClientRect();
            if (rect.width > 1 && rect.height > 1) { return logos[i]; }
          }
          return null;
        };

        var focusLogin = function () {
          if (identifierInput && !loginForm.querySelector('.form-error')) {
            try { identifierInput.focus({ preventScroll: true }); } catch (err) { identifierInput.focus(); }
          }
        };

        var finish = function () {
          if (done) { return; }
          done = true;
          flying = true;
          clearTimeline();
          if (finishTimer !== null) { window.clearTimeout(finishTimer); finishTimer = null; }
          if (landingTarget) {
            landingTarget.classList.remove('brand-arriving');
            landingTarget = null;
          }
          if (authPage) { authPage.removeAttribute('inert'); }
          if (splash.parentNode) { splash.parentNode.removeChild(splash); }
          root.classList.remove('splash-on', 'splash-reveal');
          focusLogin();
        };

        var fly = function () {
          if (flying || done) { return; }
          flying = true;
          clearTimeline();
          // ضمان ظهور الشعار الكامل قبل قياس موضعه والطيران به
          splash.classList.add('is-built');

          // في تبويب مخفي لا فائدة من الحركة: نُكمل فوراً لتظهر صفحة الدخول جاهزة عند العودة
          if (document.hidden) { finish(); return; }

          var startedReveal = false;
          try {
            var target = visibleBrandLogo();
            var canAnimate = !reduceMotion && target && splashLogo && typeof splashLogo.animate === 'function';

            // كشف صفحة الدخول تدريجياً خلف الشعار المتحرك
            root.classList.add('splash-reveal');
            splash.classList.add('is-flying');
            startedReveal = true;

            if (!canAnimate) {
              finishTimer = window.setTimeout(finish, reduceMotion ? 60 : 380);
              return;
            }

            // تثبيت الشعار في موضعه الحالي (وسط الشاشة) لبدء التحليق منه (تقنية FLIP)
            splashLogo.style.animation = 'none';
            var start = splashLogo.getBoundingClientRect();
            var end = target.getBoundingClientRect();

            splashLogo.style.position = 'fixed';
            splashLogo.style.left = start.left + 'px';
            splashLogo.style.top = start.top + 'px';
            splashLogo.style.width = start.width + 'px';
            splashLogo.style.height = start.height + 'px';
            splashLogo.style.maxWidth = 'none';
            splashLogo.style.margin = '0';
            splashLogo.style.zIndex = '130';
            splashLogo.style.transformOrigin = 'top left';
            splashLogo.style.transition = 'none';
            splashLogo.style.transform = 'none';

            // إخفاء شعار الوجهة مؤقتاً حتى يهبط الشعار المتحرك فوقه تماماً
            landingTarget = target;
            target.classList.add('brand-arriving');

            var dx = Math.round((end.left - start.left) * 100) / 100;
            var dy = Math.round((end.top - start.top) * 100) / 100;
            var scale = end.width / start.width;
            var fromT = 'translate3d(0, 0, 0) scale(1)';
            var toT = 'translate3d(' + dx + 'px, ' + dy + 'px, 0) scale(' + scale + ')';

            var landed = false;
            var onLanded = function () {
              if (landed) { return; }
              landed = true;
              finish();
            };
            splashLogo.addEventListener('transitionend', function (e) {
              if (e.target === splashLogo && e.propertyName === 'transform') { onLanded(); }
            });

            var flight = null;
            try {
              // Web Animations API: حركة مركّبة على GPU مع وعد اكتمال دقيق
              flight = splashLogo.animate(
                [{ transform: fromT }, { transform: toT }],
                { duration: FLY_MS, easing: 'cubic-bezier(.6, .02, .18, 1)', fill: 'forwards' }
              );
            } catch (err) { flight = null; }

            if (flight && flight.finished && typeof flight.finished.then === 'function') {
              flight.finished.then(onLanded, onLanded);
            } else {
              // بديل للمتصفحات القديمة: انتقال CSS عادي
              void splashLogo.offsetWidth;
              splashLogo.style.transition = 'transform ' + FLY_MS + 'ms cubic-bezier(.6, .02, .18, 1)';
              splashLogo.style.transform = toT;
            }

            // شبكة أمان: إن لم يصل حدث الانتهاء لأي سبب نُكمل بعد مدة الحركة
            finishTimer = window.setTimeout(onLanded, FLY_MS + 180);
          } catch (err) {
            if (!startedReveal) {
              root.classList.add('splash-reveal');
              splash.classList.add('is-flying');
            }
            finishTimer = window.setTimeout(finish, 260);
          }
        };

        // حساب التقدّم من الوقت الفعلي (يعمل بنفس السلاسة مع rAF أو المؤقت الاحتياطي)
        var step = function () {
          if (flying || done || holdId !== null) { return; }
          var elapsed = now() - startedAt;
          var readyAt = loadedAt;
          if (readyAt === null && elapsed >= MAX_WAIT_MS) { readyAt = MAX_WAIT_MS; }
          if (readyAt !== null && readyAt > MAX_WAIT_MS) { readyAt = MAX_WAIT_MS; }

          var progress;
          var tailStart = Math.max(LOAD_MS, readyAt === null ? MAX_WAIT_MS : readyAt);
          if (elapsed < LOAD_MS) {
            var ratio = Math.max(0, elapsed / LOAD_MS);
            progress = 0.92 * (1 - Math.pow(1 - ratio, 2.5));
          } else if (elapsed < tailStart) {
            progress = 0.92;
          } else {
            var tail = Math.min((elapsed - tailStart) / TAIL_MS, 1);
            progress = 0.92 + 0.08 * (1 - Math.pow(1 - tail, 2));
            if (tail >= 1) {
              setProgress(1);
              clearTimeline();
              if (document.hidden) { finish(); return; }
              holdId = window.setTimeout(function () { holdId = null; fly(); }, HOLD_MS);
              return;
            }
          }
          setProgress(progress);
        };

        var startRaf = function () {
          if (rafId === null && !flying && !done && holdId === null) {
            rafId = window.requestAnimationFrame(rafLoop);
          }
        };
        var rafLoop = function () {
          rafId = null;
          if (flying || done) { return; }
          step();
          startRaf();
        };

        // تخطي شاشة البداية بالنقر أو بمفاتيح Escape / Enter / المسافة
        var skip = function () {
          if (flying || done) { return; }
          flying = true;
          clearTimeline();
          root.classList.add('splash-reveal');
          splash.classList.add('is-flying');
          if (splashLogo) {
            splashLogo.style.animation = 'none';
            splashLogo.style.transition = 'opacity .18s ease';
            splashLogo.style.opacity = '0';
          }
          finishTimer = window.setTimeout(finish, 190);
        };
        splash.addEventListener('click', skip);
        document.addEventListener('keydown', function (e) {
          if (done || flying) { return; }
          if (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
            var tag = e.target && e.target.tagName ? e.target.tagName : '';
            if (/^(INPUT|TEXTAREA|SELECT|BUTTON|A)$/.test(tag)) { return; }
            e.preventDefault();
            skip();
          }
        });
        window.addEventListener('pageshow', function (e) { if (e.persisted) { finish(); } });
        document.addEventListener('visibilitychange', function () {
          if (!document.hidden && !flying && !done) {
            step();
            startRaf();
          }
        });

        setProgress(0);
        wormStart();
        step();
        if (!flying && !done) {
          startRaf();
          watchdogId = window.setInterval(step, 200);
        }
      }

      loginForm.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var target = document.getElementById(btn.getAttribute('data-target'));
          if (!target) { return; }
          var showing = target.type === 'text';
          target.type = showing ? 'password' : 'text';
          btn.textContent = showing ? 'إظهار' : 'إخفاء';
          btn.setAttribute('aria-label', showing ? 'إظهار كلمة السر' : 'إخفاء كلمة السر');
        });
      });
    }

    /* 8) المحادثة */
    document.querySelectorAll('[data-chat]').forEach(initChat);
  });
})();
