(function () {
    'use strict';
    var D = document;

    function $(s, r) { return (r || D).querySelector(s); }
    function vnd(n) { return new Intl.NumberFormat('vi-VN').format(Math.round(n || 0)) + ' ₫'; }
    function goodUrl(u) { return /^https?:\/\//i.test(u || '') ? u : ''; }

    var toastT;
    function toast(msg) {
        var t = $('#neko-toast');
        if (t) { t.remove(); }
        t = D.createElement('div');
        t.id = 'neko-toast';
        t.className = 'toast';
        t.setAttribute('role', 'status');
        t.textContent = msg;
        D.body.appendChild(t);
        clearTimeout(toastT);
        toastT = setTimeout(function () { t.remove(); }, 2800);
    }

    /* ---------------- giao diện sáng / tối ---------------- */
    function toggleTheme() {
        var root = D.documentElement, cur = root.getAttribute('data-theme');
        var dark = cur ? cur === 'dark' : !window.matchMedia('(prefers-color-scheme: light)').matches;
        var next = dark ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('neko.theme', next); } catch (e) {}
    }

    /* ---------------- giỏ hàng ---------------- */
    var cart = {};
    try { cart = JSON.parse(localStorage.getItem('neko.cart.v1') || '{}') || {}; } catch (e) { cart = {}; }
    function saveCart() { try { localStorage.setItem('neko.cart.v1', JSON.stringify(cart)); } catch (e) {} }
    function cartCount() { return Object.keys(cart).reduce(function (s, k) { return s + cart[k].q; }, 0); }
    function badge() {
        var n = $('#cartN');
        if (n && $('[data-act="cart-open"]')) { n.textContent = cartCount(); }
    }

    function renderCart() {
        var box = $('#cart-items'), tot = $('#cart-total'), btn = $('#cart-checkout');
        if (!box) { return; }
        var ids = Object.keys(cart), total = 0;
        box.textContent = '';
        if (!ids.length) {
            var em = D.createElement('div');
            em.className = 'empty';
            em.textContent = 'Giỏ hàng đang trống.';
            box.appendChild(em);
        }
        ids.forEach(function (id) {
            var it = cart[id];
            total += it.p * it.q;
            var row = D.createElement('div'); row.className = 'ci';
            var th = D.createElement('span'); th.className = 'th';
            if (it.i) { var im = D.createElement('img'); im.src = it.i; im.alt = ''; th.appendChild(im); }
            var m = D.createElement('div'); m.className = 'm';
            var b = D.createElement('b'); b.textContent = it.n;
            var s = D.createElement('small'); s.textContent = vnd(it.p);
            m.appendChild(b); m.appendChild(s);
            var q = D.createElement('div'); q.className = 'qty';
            var dec = D.createElement('button'); dec.type = 'button'; dec.textContent = '−'; dec.setAttribute('aria-label', 'Giảm'); dec.setAttribute('data-act', 'qty-dec'); dec.setAttribute('data-id', id);
            var num = D.createElement('span'); num.textContent = it.q;
            var inc = D.createElement('button'); inc.type = 'button'; inc.textContent = '+'; inc.setAttribute('aria-label', 'Tăng'); inc.setAttribute('data-act', 'qty-inc'); inc.setAttribute('data-id', id);
            q.appendChild(dec); q.appendChild(num); q.appendChild(inc);
            row.appendChild(th); row.appendChild(m); row.appendChild(q);
            box.appendChild(row);
        });
        tot.textContent = vnd(total);
        btn.disabled = !ids.length;
            badge();
    }
    function openCart() { var o = $('#cart-overlay'); if (o) { renderCart(); o.hidden = false; } }
    function closeCart() { var o = $('#cart-overlay'); if (o) { o.hidden = true; } }

    function checkout() {
        if (!Object.keys(cart).length) { return; }
        closeCart();
        location.href = (window.NEKO && NEKO.checkoutUrl) || '/dat-hang/';
    }

    /* ---------------- tìm kiếm trực tiếp ---------------- */
    var qIn = $('#neko-q'), resBox = $('#results'), searchT, reqId = 0;
    function renderResults(items, term) {
        resBox.textContent = '';
        if (!items.length) {
            var p = D.createElement('p');
            p.style.cssText = 'margin:10px;color:var(--muted)';
            p.textContent = 'Không có kết quả cho “' + term + '”.';
            resBox.appendChild(p);
            resBox.hidden = false;
            return;
        }
        [['anime', 'Anime'], ['post', 'Tin tức'], ['product', 'Sản phẩm'], ['san_pham', 'Sản phẩm']].forEach(function (g) {
            var list = items.filter(function (x) { return x.type === g[0]; });
            if (!list.length) { return; }
            var h = D.createElement('h4'); h.textContent = g[1]; resBox.appendChild(h);
            list.forEach(function (it) {
                var a = D.createElement('a'); a.className = 'res'; a.href = it.url;
                var th = D.createElement('span'); th.className = 'th';
                if (it.thumb) { var im = D.createElement('img'); im.src = it.thumb; im.alt = ''; th.appendChild(im); }
                var info = D.createElement('span');
                var b = D.createElement('b'); b.textContent = it.title;
                var s = D.createElement('small'); s.textContent = it.meta;
                info.appendChild(b); info.appendChild(s);
                a.appendChild(th); a.appendChild(info);
                resBox.appendChild(a);
            });
        });
        resBox.hidden = false;
    }
    if (qIn && resBox) {
        qIn.addEventListener('input', function () {
            var term = qIn.value.trim();
            clearTimeout(searchT);
            if (term.length < 2) { resBox.hidden = true; return; }
            searchT = setTimeout(function () {
                var my = ++reqId;
                fetch(NEKO.ajax + '?action=neko_search&s=' + encodeURIComponent(term))
                    .then(function (r) { return r.json(); })
                    .then(function (d) { if (my === reqId) { renderResults(d || [], term); } })
                    .catch(function () {});
            }, 250);
        });
        qIn.addEventListener('keydown', function (e) { if (e.key === 'Escape') { resBox.hidden = true; } });
        D.addEventListener('click', function (e) { if (!e.target.closest('.search')) { resBox.hidden = true; } });
    }

    /* ---------------- trình phát: đổi tập tại chỗ ---------------- */
    var watch = $('#watch'), eps = [], cur = 1, stage, poster = '', animeTitle = '', pid = '';
    if (watch) {
        try { eps = JSON.parse(watch.getAttribute('data-episodes') || '[]') || []; } catch (e) { eps = []; }
        stage = $('#stage');
        poster = stage.innerHTML;
        animeTitle = watch.getAttribute('data-title') || '';
        pid = watch.getAttribute('data-pid') || '0';
    }
    function store(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
    function load(k, d) { try { var v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch (e) { return d; } }
    function epName(i) { var e = eps[i - 1]; return (e && e.title) ? e.title : 'Tập ' + i; }

    function media(url) {
        var m, src = url, type = 'iframe';
        if ((m = url.match(/(?:youtube\.com\/watch\?(?:.*&)?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{11})/))) {
            src = 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1&rel=0';
        } else if ((m = url.match(/vimeo\.com\/(?:video\/)?(\d+)/))) {
            src = 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
        } else if (/\.(mp4|webm|ogg|m4v|m3u8)(\?.*)?$/i.test(url)) {
            type = 'video';
        }
        if (type === 'video') {
            var v = D.createElement('video');
            v.controls = true; v.autoplay = true; v.playsInline = true; v.src = src;
            v.addEventListener('ended', function () { if (cur < eps.length) { setEpisode(cur + 1, true); } });
            return v;
        }
        var f = D.createElement('iframe');
        f.src = src;
        f.allowFullscreen = true;
        f.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
        f.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        f.title = 'Trình phát video';
        return f;
    }

    function renderStage(auto) {
        var url = goodUrl((eps[cur - 1] || {}).url);
        if (url && auto) { stage.textContent = ''; stage.appendChild(media(url)); return; }
        stage.innerHTML = poster + '<div class="stage-shade"></div>' +
            '<button type="button" class="bigplay" data-act="play" aria-label="Phát">▶</button>' +
            '<div class="stage-cap"></div><div class="need" id="need" hidden><p></p></div>';
        $('.stage-cap', stage).textContent = animeTitle + (eps.length ? ' · ' + epName(cur) : '');
        var need = $('#need', stage), p = $('p', need);
        if (!eps.length) {
            p.textContent = 'Phim này chưa có tập nào. Thêm danh sách tập trong trang quản trị.';
            need.hidden = false;
            $('.bigplay', stage).hidden = true;
        } else {
            p.textContent = 'Tập này chưa có link video. Thêm link ở khung "Danh sách tập" khi sửa phim.';
        }
    }

    function setEpisode(n, user) {
        if (!eps.length) { renderStage(false); $('#btnPrev').disabled = true; $('#btnNext').disabled = true; return; }
        n = Math.min(Math.max(n, 1), eps.length);
        cur = n;
        store('neko.p.' + pid, n);
        var seen = load('neko.w.' + pid, []);
        if (seen.indexOf(n) < 0) { seen.push(n); store('neko.w.' + pid, seen); }
        renderStage(!!user);
        if (user) { stage.classList.remove('flash'); void stage.offsetWidth; stage.classList.add('flash'); }
        $('#nowT').textContent = epName(n);
        $('#nowM').textContent = animeTitle + ' · ' + eps.length + ' tập';
        $('#btnPrev').disabled = n <= 1;
        $('#btnNext').disabled = n >= eps.length;
        var list = $('#eplist'), act = null;
        list.querySelectorAll('.ep').forEach(function (b) {
            var k = +b.getAttribute('data-ep');
            b.classList.toggle('on', k === n);
            b.classList.toggle('watched', seen.indexOf(k) > -1);
            if (k === n) { b.setAttribute('aria-current', 'true'); act = b; } else { b.removeAttribute('aria-current'); }
        });
        if (act) { list.scrollTop = Math.max(0, act.offsetTop - list.offsetTop - list.clientHeight / 2 + act.clientHeight / 2); }
        try { history.replaceState(null, '', '#tap-' + n); } catch (e) {}
    }

    if (watch) {
        var m = location.hash.match(/^#tap-(\d+)$/);
        var start = m ? +m[1] : (load('neko.p.' + pid, 1) || 1);
        setEpisode(start, false);
    }

    /* ---------------- đăng nhập / đăng ký ---------------- */
    var authOverlay = $('#auth-overlay');
    function openAuth() { if (authOverlay) { authOverlay.hidden = false; var inp = $('form:not([hidden]) input', authOverlay); if (inp) { inp.focus(); } } }
    function closeAuth() { if (authOverlay) { authOverlay.hidden = true; } }
    function setAuthTab(tab) {
        var lf = $('#neko-login-form'), rf = $('#neko-reg-form'), msg = $('#auth-msg');
        if (msg) { msg.hidden = true; msg.classList.remove('ok'); }
        if (lf) { lf.hidden = (tab !== 'login'); }
        if (rf) { rf.hidden = (tab !== 'register'); }
        D.querySelectorAll('[data-act="auth-tab"]').forEach(function (b) {
            b.classList.toggle('primary', b.getAttribute('data-tab') === tab);
        });
    }
    function applyMath(box, data) {
        if (!box || !data) { return; }
        if (data.locked && data.locked > 0) {
            var mins = Math.ceil(data.locked / 60);
            box.innerHTML = '<label>Phép tính xác nhận (tối đa 3 lần) *</label><p class="neko-math-lock">Bạn đã nhập sai quá 3 lần. Vui lòng thử lại sau ' + mins + ' phút.</p>';
            return;
        }
        var q = $('.neko-math-q', box), tok = $('.neko-math-token', box), inp = $('.neko-math-input', box);
        if (q && data.question) { q.textContent = data.question; }
        if (tok && data.token) { tok.value = data.token; }
        if (inp) { inp.value = ''; }
    }
    function refreshMath(box) {
        if (!box) { return; }
        var btn = $('.neko-math-refresh', box);
        if (btn) { btn.disabled = true; }
        fetch(((window.NEKO && NEKO.ajax) || '/wp-admin/admin-ajax.php') + '?action=neko_math_refresh')
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success && res.data) {
                    applyMath(box, res.data);
                    var inp = $('.neko-math-input', box);
                    if (inp) { inp.focus(); }
                }
            })
            .catch(function () {})
            .finally(function () { if (btn) { btn.disabled = false; } });
    }
    function submitAuth(form, action) {
        var msg = $('#auth-msg'), btn = $('button[type="submit"]', form);
        if (msg) { msg.hidden = true; msg.classList.remove('ok'); }
        if (btn) { btn.disabled = true; }
        var fd = new FormData(form);
        fd.append('action', action);
        fd.append('nonce', (window.NEKO && NEKO.authNonce) || '');
        fetch((window.NEKO && NEKO.ajax) || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success) {
                    if (msg) { msg.textContent = (res.data && res.data.message) || 'Thành công!'; msg.classList.add('ok'); msg.hidden = false; }
                    toast((res.data && res.data.message) || 'Thành công!');
                    setTimeout(function () { location.reload(); }, 500);
                } else {
                    if (msg) { msg.textContent = (res && res.data && res.data.message) || 'Có lỗi xảy ra, vui lòng thử lại.'; msg.hidden = false; }
                    if (res && res.data && res.data.newMath) { applyMath($('[data-math-box]', form), res.data.newMath); }
                    if (btn) { btn.disabled = false; }
                }
            })
            .catch(function () {
                if (msg) { msg.textContent = 'Không thể kết nối máy chủ.'; msg.hidden = false; }
                if (btn) { btn.disabled = false; }
            });
    }
    if ($('#neko-login-form')) {
        $('#neko-login-form').addEventListener('submit', function (e) { e.preventDefault(); submitAuth(this, 'neko_login'); });
    }
    if ($('#neko-reg-form')) {
        $('#neko-reg-form').addEventListener('submit', function (e) { e.preventDefault(); submitAuth(this, 'neko_register'); });
    }

    /* ---------------- xử lý bấm chung ---------------- */
    D.addEventListener('click', function (e) {
        var t = e.target.closest('[data-act]');
        if (!t) { return; }
        var act = t.getAttribute('data-act');
        if (act === 'cart-overlay') { if (e.target === t) { closeCart(); } return; }
        if (act === 'auth-overlay') { if (e.target === t) { closeAuth(); } return; }
        switch (act) {
            case 'math-refresh': refreshMath(t.closest('[data-math-box]')); break;
            case 'copy-coupon': {
                var code = t.getAttribute('data-code') || '';
                if (!code) { break; }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).catch(function () {});
                }
                var nekoC = $('#neko-coupon-code');
                if (nekoC) { nekoC.value = code; nekoC.focus(); }
                var wcBtn = $('.wc-block-components-totals-coupon .wc-block-components-panel__button[aria-expanded="false"]');
                if (wcBtn) { wcBtn.click(); }
                toast('Đã sao chép mã: ' + code);
                break;
            }
            case 'copy-zalo': {
                var zp = (window.NEKO && NEKO.zaloPhone) || '0946665705';
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(zp).then(function () { toast('Đã sao chép số Zalo: ' + zp); }, function () { toast('Số Zalo: ' + zp); });
                } else {
                    toast('Số Zalo: ' + zp);
                }
                break;
            }
            case 'theme': toggleTheme(); break;
            case 'auth-open': openAuth(); break;
            case 'auth-close': closeAuth(); break;
            case 'auth-tab': setAuthTab(t.getAttribute('data-tab')); break;
            case 'cart-open': openCart(); break;
            case 'cart-close': closeCart(); break;
            case 'cart-add': {
                var id = t.getAttribute('data-id');
                if (!cart[id]) { cart[id] = { n: t.getAttribute('data-name'), p: +t.getAttribute('data-price') || 0, i: t.getAttribute('data-img') || '', q: 0 }; }
                cart[id].q++;
                saveCart(); badge(); toast('Đã thêm vào giỏ.');
                break;
            }
            case 'qty-inc': { var a = t.getAttribute('data-id'); if (cart[a]) { cart[a].q++; saveCart(); renderCart(); } break; }
            case 'qty-dec': { var b = t.getAttribute('data-id'); if (cart[b]) { cart[b].q--; if (cart[b].q <= 0) { delete cart[b]; } saveCart(); renderCart(); } break; }
            case 'checkout': checkout(); break;
            case 'ep': if (watch) { setEpisode(+t.getAttribute('data-ep'), true); } break;
            case 'prev': if (watch) { setEpisode(cur - 1, true); } break;
            case 'next': if (watch) { setEpisode(cur + 1, true); } break;
            case 'play': {
                var url = goodUrl((eps[cur - 1] || {}).url);
                if (url) { stage.textContent = ''; stage.appendChild(media(url)); }
                else { var need = $('#need'); if (need) { need.hidden = false; } }
                break;
            }
        }
    });

    D.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeCart(); closeAuth(); }
        if (!watch) { return; }
        var tag = (e.target.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || tag === 'select' || tag === 'video' || tag === 'iframe') { return; }
        if (e.key === 'ArrowRight') { setEpisode(cur + 1, true); }
        if (e.key === 'ArrowLeft') { setEpisode(cur - 1, true); }
    });

    /* ---------------- tự mở khung mã giảm giá WooCommerce ---------------- */
    if (D.querySelector('.wp-block-woocommerce-cart') && !D.querySelector('.wc-block-components-totals-discount .wc-block-components-chip')) {
        var openCouponPanel = function () {
            if ($('.wc-block-components-totals-discount .wc-block-components-chip')) { return true; }
            var btn = $('.wc-block-components-totals-coupon .wc-block-components-panel__button[aria-expanded="false"]');
            if (btn) { btn.click(); return true; }
            return false;
        };
        if (!openCouponPanel()) {
            var obs = new MutationObserver(function () {
                if (openCouponPanel()) { obs.disconnect(); }
            });
            obs.observe(D.body, { childList: true, subtree: true });
            setTimeout(function () { obs.disconnect(); }, 6000);
        }
    }

    /* ---------------- trang đặt hàng ---------------- */
    var coForm = $('#neko-checkout-form');
    if (coForm) {
        var coEmpty = $('#neko-checkout-empty'), coWrap = $('#neko-checkout-wrap'), coItems = $('#neko-checkout-items'), coTot = $('#neko-checkout-total');
        var coFinal = $('#neko-checkout-final'), coDiscRow = $('#neko-checkout-discount-row'), coDiscVal = $('#neko-checkout-discount'), coDiscLab = $('#neko-checkout-coupon-label');
        var cpIn = $('#neko-coupon-code'), cpApply = $('#neko-coupon-apply'), cpRem = $('#neko-coupon-remove'), cpMsg = $('#neko-coupon-msg'), cpHidden = $('#neko-coupon-hidden');
        var subtotal = 0;
        var ids = Object.keys(cart);
        if (!ids.length) {
            if (coEmpty) { coEmpty.hidden = false; }
        } else {
            if (coWrap) { coWrap.hidden = false; }
            ids.forEach(function (id) {
                var it = cart[id];
                subtotal += it.p * it.q;
                var row = D.createElement('div'); row.className = 'ci';
                var th = D.createElement('span'); th.className = 'th';
                if (it.i) { var im = D.createElement('img'); im.src = it.i; im.alt = ''; th.appendChild(im); }
                var m = D.createElement('div'); m.className = 'm';
                var b = D.createElement('b'); b.textContent = it.n + ' × ' + it.q;
                var s = D.createElement('small'); s.textContent = vnd(it.p * it.q);
                m.appendChild(b); m.appendChild(s);
                row.appendChild(th); row.appendChild(m);
                coItems.appendChild(row);
            });
            if (coTot) { coTot.textContent = vnd(subtotal); }
            if (coFinal) { coFinal.textContent = vnd(subtotal); }
        }

        function resetCoupon(keepMsg) {
            if (cpHidden) { cpHidden.value = ''; }
            if (coDiscRow) { coDiscRow.hidden = true; }
            if (coFinal) { coFinal.textContent = vnd(subtotal); }
            if (cpRem) { cpRem.hidden = true; }
            if (!keepMsg && cpMsg) { cpMsg.hidden = true; cpMsg.classList.remove('ok'); }
        }

        function applyNekoCoupon() {
            if (!cpIn) { return; }
            var code = cpIn.value.trim().toUpperCase();
            if (!code) {
                if (cpMsg) { cpMsg.textContent = 'Vui lòng nhập mã giảm giá.'; cpMsg.classList.remove('ok'); cpMsg.hidden = false; }
                return;
            }
            if (cpMsg) { cpMsg.hidden = true; cpMsg.classList.remove('ok'); }
            if (cpApply) { cpApply.disabled = true; cpApply.textContent = 'Đang kiểm tra...'; }
            var fd = new FormData();
            fd.append('action', 'neko_apply_coupon');
            fd.append('nonce', (window.NEKO && NEKO.couponNonce) || '');
            fd.append('code', code);
            fd.append('subtotal', String(Math.round(subtotal)));
            fetch((window.NEKO && NEKO.ajax) || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.success && res.data) {
                        if (cpHidden) { cpHidden.value = res.data.code; }
                        if (cpIn) { cpIn.value = res.data.code; }
                        if (coDiscLab) { coDiscLab.textContent = res.data.code; }
                        if (coDiscVal) { coDiscVal.textContent = '-' + vnd(res.data.discount); }
                        if (coDiscRow) { coDiscRow.hidden = false; }
                        if (coFinal) { coFinal.textContent = vnd(res.data.total); }
                        if (cpRem) { cpRem.hidden = false; }
                        if (cpMsg) { cpMsg.textContent = 'Đã áp dụng mã ' + res.data.code + ' (' + res.data.label + ').'; cpMsg.classList.add('ok'); cpMsg.hidden = false; }
                        toast('Đã áp dụng mã ' + res.data.code);
                    } else {
                        resetCoupon(true);
                        if (cpMsg) { cpMsg.textContent = (res && res.data && res.data.message) || 'Không thể áp dụng mã giảm giá.'; cpMsg.classList.remove('ok'); cpMsg.hidden = false; }
                    }
                    if (cpApply) { cpApply.disabled = false; cpApply.textContent = 'Áp dụng'; }
                })
                .catch(function () {
                    if (cpMsg) { cpMsg.textContent = 'Lỗi kết nối máy chủ.'; cpMsg.classList.remove('ok'); cpMsg.hidden = false; }
                    if (cpApply) { cpApply.disabled = false; cpApply.textContent = 'Áp dụng'; }
                });
        }

        if (cpApply) { cpApply.addEventListener('click', applyNekoCoupon); }
        if (cpIn) {
            cpIn.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); applyNekoCoupon(); }
            });
        }
        if (cpRem) {
            cpRem.addEventListener('click', function () {
                if (cpIn) { cpIn.value = ''; }
                resetCoupon(false);
                toast('Đã gỡ mã giảm giá.');
            });
        }

        coForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var msg = $('#neko-checkout-msg'), btn = $('#co-submit');
            if (msg) { msg.hidden = true; }
            if (btn) { btn.disabled = true; btn.textContent = 'Đang gửi...'; }
            var payload = Object.keys(cart).map(function (id) {
                return { id: id, n: cart[id].n, p: cart[id].p, q: cart[id].q };
            });
            var fd = new FormData(coForm);
            fd.append('action', 'neko_submit_order');
            fd.append('nonce', (window.NEKO && NEKO.orderNonce) || '');
            fd.append('items', JSON.stringify(payload));
            fetch((window.NEKO && NEKO.ajax) || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.success) {
                        cart = {}; saveCart(); badge();
                        if (coWrap) { coWrap.hidden = true; }
                        var ok = $('#neko-checkout-success'), txt = $('#co-success-text'), sum = $('#co-success-summary');
                        if (txt) {
                            txt.textContent = res.data && res.data.mailSent
                                ? 'Đơn hàng #' + res.data.orderId + ' đã được gửi tới Gmail của cửa hàng (' + res.data.adminMail + ').'
                                : 'Đơn hàng #' + (res.data ? res.data.orderId : '') + ' đã được ghi nhận trong hệ thống.';
                        }
                        if (sum && res.data && res.data.summary) { sum.textContent = res.data.summary; }
                        if (ok) { ok.hidden = false; }
                        toast('Đặt hàng thành công!');
                    } else {
                        if (msg) { msg.textContent = (res && res.data && res.data.message) || 'Không thể gửi đơn hàng.'; msg.hidden = false; }
                        if (btn) { btn.disabled = false; btn.textContent = 'Xác nhận đặt hàng'; }
                    }
                })
                .catch(function () {
                    if (msg) { msg.textContent = 'Lỗi kết nối máy chủ.'; msg.hidden = false; }
                    if (btn) { btn.disabled = false; btn.textContent = 'Xác nhận đặt hàng'; }
                });
        });
    }

    /* ---------------- form liên hệ khách hàng ---------------- */
    var ctForm = $('#neko-contact-form');
    if (ctForm) {
        ctForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var msg = $('#neko-contact-msg'), btn = $('#ct-submit');
            if (msg) { msg.hidden = true; msg.classList.remove('ok'); }
            if (btn) { btn.disabled = true; btn.textContent = 'Đang gửi...'; }
            var fd = new FormData(ctForm);
            fd.append('action', 'neko_submit_contact');
            fd.append('nonce', (window.NEKO && NEKO.contactNonce) || '');
            fetch((window.NEKO && NEKO.ajax) || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.success) {
                        if (msg) { msg.textContent = (res.data && res.data.message) || 'Đã gửi liên hệ thành công!'; msg.classList.add('ok'); msg.hidden = false; }
                        toast('Đã gửi liên hệ thành công!');
                        ctForm.reset();
                    } else {
                        if (msg) { msg.textContent = (res && res.data && res.data.message) || 'Không thể gửi liên hệ.'; msg.hidden = false; }
                    }
                    if (btn) { btn.disabled = false; btn.textContent = 'Gửi liên hệ'; }
                })
                .catch(function () {
                    if (msg) { msg.textContent = 'Lỗi kết nối máy chủ.'; msg.hidden = false; }
                    if (btn) { btn.disabled = false; btn.textContent = 'Gửi liên hệ'; }
                });
        });
    }

/* ---------------- hiển thị mã QR trên WooCommerce Checkout ---------------- */
    if (D.querySelector('.wp-block-woocommerce-checkout') && window.NEKO && NEKO.qrUrl) {
        var injectQr = function () {
            var radio = $('#radio-control-wc-payment-method-options-bacs');
            if (!radio) { return; }
            var item = radio.closest('.wc-block-components-radio-control-accordion-option') || radio.parentElement;
            if (!item) { return; }
            var content = $('#radio-control-wc-payment-method-options-bacs__content') || $('.wc-block-components-radio-control-accordion-content', item);
            if (content && !$('.neko-qr-pay', content)) {
                var box = D.createElement('div');
                box.className = 'neko-qr-pay';
                var img = D.createElement('img');
                img.src = NEKO.qrUrl;
                img.alt = 'Mã QR thanh toán AnimeList';
                img.width = 240;
                var p = D.createElement('p');
                p.innerHTML = 'Quét mã QR để chuyển khoản đúng tổng tiền đơn hàng.<br>Cần duyệt nhanh gửi biên lai qua <strong>Zalo: 0946665705</strong>.';
                box.appendChild(img);
                box.appendChild(p);
                content.appendChild(box);
            }
        };
        injectQr();
        var qrObs = new MutationObserver(injectQr);
        qrObs.observe(D.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['checked', 'aria-expanded', 'class'] });
    }

        badge();
})();