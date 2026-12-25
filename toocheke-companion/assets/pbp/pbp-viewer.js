(function () {
	'use strict';
	var C = window.ToochekePBPConfig;
	if (!C || !C.pages || !C.pages.length) {
		return;
	}
	var I = C.i18n || {};
	var doc = document;
	var root = doc.documentElement;
	var FULL = [0, 0, 1, 1];
	var PAD = 0.96;
	var MAXZOOM = 6;
	var reduced = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	var isTouch = (window.matchMedia && matchMedia('(pointer: coarse)').matches) || 'ontouchstart' in window;

	var prefs = { dim: true, animate: true, auto: null, mode: 'panel' };
	try {
		var stored = JSON.parse(window.localStorage.getItem('toochekePBP') || '{}');
		for (var k in stored) {
			if (Object.prototype.hasOwnProperty.call(prefs, k)) {
				prefs[k] = stored[k];
			}
		}
	} catch (e) {}
	function savePrefs() {
		try {
			window.localStorage.setItem('toochekePBP', JSON.stringify(prefs));
		} catch (e) {}
	}

	var ov, view, stage, img, dim, bar, info, end, pop, live, btnFs, btnGear, btnClose;
	var pages = [];
	var pi = 0;
	var si = 0;
	var ready = false;
	var ended = false;
	var tok = 0;
	var uiTimer = 0;
	var opener = null;
	var swiper = null;
	var pt = null;
	var rafId = 0;

	function fmt(str, args) {
		return String(str).replace(/%(\d)\$s/g, function (m, n) {
			return args[n - 1];
		});
	}
	function el(tag, cls) {
		var n = doc.createElement(tag);
		if (cls) {
			n.className = cls;
		}
		return n;
	}
	function icon(inner) {
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + inner + '</svg>';
	}
	var ICON = {
		close: '<path d="M6 6l12 12M18 6L6 18"/>',
		prev: '<path d="M15 5l-7 7 7 7"/>',
		next: '<path d="M9 5l7 7-7 7"/>',
		grid: '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
		fs: '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
		fsx: '<path d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/>',
		gear: '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
	};
	function button(cls, label, inner) {
		var b = el('button', cls);
		b.type = 'button';
		b.setAttribute('aria-label', label);
		b.title = label;
		b.innerHTML = icon(inner);
		return b;
	}

	function fsEl() {
		return doc.fullscreenElement || doc.webkitFullscreenElement || null;
	}
	function getSwiper() {
		var host = doc.querySelector('swiper-container#manga-swiper') || doc.getElementById('manga-swiper');
		return host && host.swiper ? host.swiper : null;
	}
	function altVisible() {
		if (!C.alt) {
			return false;
		}
		return Array.prototype.some.call(doc.querySelectorAll('.alt-lang'), function (n) {
			return n.getClientRects().length > 0;
		});
	}
	function buildPages() {
		if (!altVisible()) {
			return C.pages;
		}
		var out = [];
		var len = Math.max(C.pages.length, C.alt.length);
		for (var i = 0; i < len; i++) {
			var a = C.alt[i];
			out.push(a && a.u ? a : C.pages[i]);
		}
		return out.filter(Boolean);
	}

	function steps(i) {
		var p = pages[i].p;
		return prefs.mode === 'panel' && p && p.length ? p : [FULL];
	}

	function apply(anim) {
		if (!ready) {
			return;
		}
		var vw = view.clientWidth;
		var vh = view.clientHeight;
		var nw = img.naturalWidth;
		var nh = img.naturalHeight;
		if (!vw || !vh || !nw || !nh) {
			return;
		}
		var f = Math.min(vw / nw, vh / nh);
		var W = nw * f;
		var H = nh * f;
		var list = steps(pi);
		var r = list[Math.min(si, list.length - 1)] || FULL;
		var full = r === FULL;
		var s = 1;
		var top = full ? 0 : Math.min(60, vh * 0.1);
		var ah = vh - top;
		if (!full) {
			s = Math.max(1, Math.min(MAXZOOM, vw * PAD / (r[2] * W), ah * PAD / (r[3] * H)));
		}
		var tx = vw / 2 - s * (r[0] + r[2] / 2) * W;
		var ty = top + ah / 2 - s * (r[1] + r[3] / 2) * H;
		var still = !anim || !prefs.animate || reduced;
		if (still) {
			ov.classList.add('is-still');
		}
		stage.style.width = W + 'px';
		stage.style.height = H + 'px';
		stage.style.transform = 'translate3d(' + tx + 'px,' + ty + 'px,0) scale(' + s + ')';
		if (!full && prefs.dim) {
			dim.style.display = 'block';
			dim.style.left = r[0] * 100 + '%';
			dim.style.top = r[1] * 100 + '%';
			dim.style.width = r[2] * 100 + '%';
			dim.style.height = r[3] * 100 + '%';
		} else {
			dim.style.display = 'none';
		}
		if (still) {
			void stage.offsetWidth;
			requestAnimationFrame(function () {
				if (ov) {
					ov.classList.remove('is-still');
				}
			});
		}
		var hasPanels = prefs.mode === 'panel' && pages[pi].p && pages[pi].p.length;
		live.textContent = hasPanels
			? fmt(I.panelOf || '%1$s/%2$s %3$s/%4$s', [si + 1, list.length, pi + 1, pages.length])
			: fmt(I.pageOf || '%1$s/%2$s', [pi + 1, pages.length]);
		info.textContent = pi + 1 + ' / ' + pages.length;
	}

	function preload() {
		var n = pages[pi + 1];
		if (n && n.u) {
			new Image().src = n.u;
		}
	}

	function loadPage() {
		var t = ++tok;
		ready = false;
		stage.style.visibility = 'hidden';
		var u = pages[pi].u;
		function done() {
			if (t !== tok) {
				return;
			}
			ready = true;
			img.alt = pages[pi].a || '';
			apply(false);
			stage.style.visibility = '';
			preload();
		}
		img.onload = done;
		img.onerror = function () {
			if (t === tok) {
				live.textContent = I.loading || '';
			}
		};
		if (img.getAttribute('src') === u && img.complete && img.naturalWidth) {
			done();
		} else {
			img.src = u;
		}
	}

	function showEnd(on) {
		ended = on;
		end.hidden = !on;
		ov.classList.toggle('is-ended', on);
		if (on) {
			dim.style.display = 'none';
			live.textContent = I.end || '';
			showUi(true);
			var first = end.querySelector('a,button');
			if (first) {
				first.focus();
			}
		} else {
			apply(true);
			ov.focus();
		}
	}

	function next() {
		if (ended || !ov) {
			return;
		}
		if (si < steps(pi).length - 1) {
			si++;
			apply(true);
		} else if (pi < pages.length - 1) {
			pi++;
			si = 0;
			loadPage();
		} else {
			showEnd(true);
		}
	}
	function prev() {
		if (!ov) {
			return;
		}
		if (ended) {
			showEnd(false);
			return;
		}
		if (si > 0) {
			si--;
			apply(true);
		} else if (pi > 0) {
			pi--;
			si = steps(pi).length - 1;
			loadPage();
		}
	}
	function leftAct() {
		C.rtl ? next() : prev();
	}
	function rightAct() {
		C.rtl ? prev() : next();
	}

	function showUi(keep) {
		ov.classList.remove('ui-hidden');
		clearTimeout(uiTimer);
		if (keep !== true) {
			uiTimer = setTimeout(function () {
				if (ov && pop.hidden && !ended && !bar.contains(doc.activeElement)) {
					ov.classList.add('ui-hidden');
				}
			}, 3000);
		}
	}
	function toggleUi() {
		if (ov.classList.contains('ui-hidden')) {
			showUi();
		} else {
			clearTimeout(uiTimer);
			ov.classList.add('ui-hidden');
		}
	}

	function togglePop(on) {
		pop.hidden = !on;
		btnGear.setAttribute('aria-expanded', on ? 'true' : 'false');
		if (on) {
			showUi(true);
		}
	}

	function updateFs() {
		if (!btnFs) {
			return;
		}
		var cur = fsEl();
		btnFs.hidden = !!(cur && cur !== ov);
		var own = cur === ov;
		btnFs.innerHTML = icon(own ? ICON.fsx : ICON.fs);
		btnFs.setAttribute('aria-label', own ? I.exitFull : I.fullscreen);
		btnFs.title = own ? I.exitFull : I.fullscreen;
		scheduleApply();
	}
	function toggleFs() {
		if (fsEl() === ov) {
			(doc.exitFullscreen || doc.webkitExitFullscreen).call(doc);
		} else {
			var req = ov.requestFullscreen || ov.webkitRequestFullscreen;
			if (req) {
				var p = req.call(ov);
				if (p && p.catch) {
					p.catch(function () {});
				}
			}
		}
	}

	function scheduleApply() {
		cancelAnimationFrame(rafId);
		rafId = requestAnimationFrame(function () {
			if (ov) {
				apply(false);
			}
		});
	}

	function trap(e) {
		var nodes = ov.querySelectorAll('button:not([hidden]):not([disabled]),a[href],input');
		var list = Array.prototype.filter.call(nodes, function (n) {
			return n.getClientRects().length;
		});
		if (!list.length) {
			e.preventDefault();
			ov.focus();
			return;
		}
		var first = list[0];
		var last = list[list.length - 1];
		if (e.shiftKey && (doc.activeElement === first || doc.activeElement === ov)) {
			e.preventDefault();
			last.focus();
		} else if (!e.shiftKey && doc.activeElement === last) {
			e.preventDefault();
			first.focus();
		}
	}

	function onKey(e) {
		if (!ov) {
			return;
		}
		var k = e.key;
		var tag = e.target && e.target.tagName;
		var onControl = tag === 'BUTTON' || tag === 'A' || tag === 'INPUT';
		var handled = true;
		if (k === 'Escape') {
			if (!pop.hidden) {
				togglePop(false);
				btnGear.focus();
			} else {
				close();
			}
		} else if (k === 'ArrowRight') {
			rightAct();
		} else if (k === 'ArrowLeft') {
			leftAct();
		} else if (k === 'PageDown' || ((k === ' ' || k === 'Enter') && !onControl)) {
			next();
		} else if (k === 'PageUp') {
			prev();
		} else if (k === 'ArrowUp' || k === 'ArrowDown' || k === 'Home' || k === 'End') {
			handled = true;
		} else if (k === 'Tab') {
			trap(e);
			handled = false;
			e.stopPropagation();
		} else {
			handled = false;
		}
		if (handled) {
			e.preventDefault();
			e.stopPropagation();
		}
		if (k !== 'Escape') {
			showUi();
		}
	}

	function build() {
		ov = el('div', 'tcpbp-ov');
		ov.setAttribute('role', 'dialog');
		ov.setAttribute('aria-modal', 'true');
		ov.setAttribute('aria-label', I.dialog || '');
		ov.tabIndex = -1;

		view = el('div', 'tcpbp-view');
		stage = el('div', 'tcpbp-stage');
		img = el('img', 'tcpbp-img');
		img.alt = '';
		img.draggable = false;
		dim = el('div', 'tcpbp-dim');
		stage.appendChild(img);
		stage.appendChild(dim);
		view.appendChild(stage);

		bar = el('div', 'tcpbp-bar');
		btnClose = button('tcpbp-btn', I.close, ICON.close);
		info = el('span', 'tcpbp-info');
		var btnMode = button('tcpbp-btn', I.panelMode, ICON.grid);
		btnMode.setAttribute('aria-pressed', prefs.mode === 'panel' ? 'true' : 'false');
		btnFs = button('tcpbp-btn', I.fullscreen, ICON.fs);
		btnGear = button('tcpbp-btn', I.settings, ICON.gear);
		btnGear.setAttribute('aria-expanded', 'false');
		bar.appendChild(btnClose);
		bar.appendChild(info);
		bar.appendChild(btnMode);
		if (ov.requestFullscreen || ov.webkitRequestFullscreen) {
			bar.appendChild(btnFs);
		} else {
			btnFs = null;
		}
		bar.appendChild(btnGear);

		var aL = button('tcpbp-btn tcpbp-arrow tcpbp-arrow--l', C.rtl ? I.next : I.prev, C.rtl ? ICON.next : ICON.prev);
		var aR = button('tcpbp-btn tcpbp-arrow tcpbp-arrow--r', C.rtl ? I.prev : I.next, C.rtl ? ICON.prev : ICON.next);
		aL.querySelector('svg').innerHTML = C.rtl ? ICON.next : ICON.prev;
		aR.querySelector('svg').innerHTML = C.rtl ? ICON.prev : ICON.next;

		pop = el('div', 'tcpbp-pop');
		pop.hidden = true;
		pop.appendChild(checkbox(I.dim, prefs.dim, function (v) {
			prefs.dim = v;
			savePrefs();
			apply(false);
		}));
		var an = checkbox(I.animate, prefs.animate && !reduced, function (v) {
			prefs.animate = v;
			savePrefs();
		});
		if (reduced) {
			an.querySelector('input').disabled = true;
			var sm = el('small');
			sm.textContent = I.reduced || '';
			an.appendChild(sm);
		}
		pop.appendChild(an);

		end = el('div', 'tcpbp-end');
		end.hidden = true;
		var h = el('h2');
		h.textContent = I.end || '';
		end.appendChild(h);
		if (C.next && C.next.url) {
			var a = el('a', 'tcpbp-link');
			a.href = C.next.url;
			a.textContent = C.next.label;
			end.appendChild(a);
		}
		var back = el('button', 'tcpbp-link tcpbp-link--ghost');
		back.type = 'button';
		back.textContent = I.back;
		back.addEventListener('click', function () {
			showEnd(false);
		});
		var cl = el('button', 'tcpbp-link tcpbp-link--ghost');
		cl.type = 'button';
		cl.textContent = I.close;
		cl.addEventListener('click', close);
		end.appendChild(back);
		end.appendChild(cl);

		live = el('div', 'tcpbp-live');
		live.setAttribute('aria-live', 'polite');

		ov.appendChild(view);
		ov.appendChild(bar);
		ov.appendChild(aL);
		ov.appendChild(aR);
		ov.appendChild(pop);
		ov.appendChild(end);
		ov.appendChild(live);

		btnClose.addEventListener('click', close);
		btnMode.addEventListener('click', function () {
			prefs.mode = prefs.mode === 'panel' ? 'page' : 'panel';
			btnMode.setAttribute('aria-pressed', prefs.mode === 'panel' ? 'true' : 'false');
			btnMode.title = prefs.mode === 'panel' ? I.panelMode : I.pageMode;
			btnMode.setAttribute('aria-label', btnMode.title);
			si = 0;
			savePrefs();
			apply(true);
		});
		if (btnFs) {
			btnFs.addEventListener('click', toggleFs);
		}
		btnGear.addEventListener('click', function () {
			togglePop(pop.hidden);
		});
		aL.addEventListener('click', leftAct);
		aR.addEventListener('click', rightAct);

		view.addEventListener('pointerdown', function (e) {
			if (!ended) {
				pt = { x: e.clientX, y: e.clientY };
			}
			if (!pop.hidden) {
				togglePop(false);
			}
		});
		view.addEventListener('pointercancel', function () {
			pt = null;
		});
		view.addEventListener('pointerup', function (e) {
			if (!pt) {
				return;
			}
			var dx = e.clientX - pt.x;
			var dy = e.clientY - pt.y;
			pt = null;
			if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) {
				dx < 0 !== !!C.rtl ? next() : prev();
			} else if (Math.abs(dx) < 12 && Math.abs(dy) < 12) {
				var r = view.getBoundingClientRect();
				var fx = (e.clientX - r.left) / r.width;
				if (fx < 0.3) {
					leftAct();
				} else if (fx > 0.7) {
					rightAct();
				} else {
					toggleUi();
				}
			}
		});
		ov.addEventListener('mousemove', function () {
			if (ov.classList.contains('ui-hidden')) {
				showUi();
			}
		});
	}

	function checkbox(label, checked, fn) {
		var l = el('label');
		var c = el('input');
		c.type = 'checkbox';
		c.checked = !!checked;
		c.addEventListener('change', function () {
			fn(c.checked);
		});
		var s = el('span');
		s.textContent = label;
		l.appendChild(c);
		l.appendChild(s);
		return l;
	}

	function open(from) {
		if (ov) {
			return;
		}
		pages = buildPages();
		if (!pages.length) {
			return;
		}
		opener = from || doc.activeElement;
		swiper = C.type === 'manga' ? getSwiper() : null;
		pi = 0;
		if (swiper && typeof swiper.activeIndex === 'number') {
			pi = Math.max(0, Math.min(pages.length - 1, swiper.activeIndex));
		}
		si = 0;
		ended = false;
		if (swiper) {
			try {
				swiper.disable();
				if (swiper.keyboard && swiper.keyboard.disable) {
					swiper.keyboard.disable();
				}
			} catch (e) {}
		}
		build();
		(fsEl() || doc.body).appendChild(ov);
		root.classList.add('tcpbp-lock');
		window.addEventListener('keydown', onKey, true);
		window.addEventListener('resize', scheduleApply);
		doc.addEventListener('fullscreenchange', updateFs);
		doc.addEventListener('webkitfullscreenchange', updateFs);
		updateFs();
		ov.focus();
		showUi();
		loadPage();
	}

	function close() {
		if (!ov) {
			return;
		}
		clearTimeout(uiTimer);
		cancelAnimationFrame(rafId);
		window.removeEventListener('keydown', onKey, true);
		window.removeEventListener('resize', scheduleApply);
		doc.removeEventListener('fullscreenchange', updateFs);
		doc.removeEventListener('webkitfullscreenchange', updateFs);
		if (fsEl() === ov) {
			(doc.exitFullscreen || doc.webkitExitFullscreen).call(doc);
		}
		ov.remove();
		ov = null;
		tok++;
		root.classList.remove('tcpbp-lock');
		if (swiper) {
			try {
				swiper.enable();
				if (swiper.keyboard && swiper.keyboard.enable) {
					swiper.keyboard.enable();
				}
				swiper.slideTo(pi, 0);
			} catch (e) {}
			swiper = null;
		}
		prefs.auto = false;
		savePrefs();
		if (opener && doc.body.contains(opener) && opener.focus) {
			opener.focus();
		}
	}

	function init() {
		var custom = doc.querySelectorAll('[data-tcpbp-open]');
		if (C.devices === 'touch' && !isTouch) {
			Array.prototype.forEach.call(custom, function (n) {
				n.hidden = true;
			});
			return;
		}
		function trigger(e) {
			if (e) {
				e.preventDefault();
			}
			prefs.auto = true;
			savePrefs();
			open(e && e.currentTarget);
		}
		if (custom.length) {
			Array.prototype.forEach.call(custom, function (n) {
				n.addEventListener('click', trigger);
			});
		} else {
			var b = el('button', 'tcpbp-open tcpbp-open--float');
			b.type = 'button';
			b.title = I.open || '';
			b.innerHTML = icon(ICON.grid) + '<span></span>';
			b.lastChild.textContent = I.open || '';
			if (C.theme) {
				b.className += ' tcpbp-open--icon';
				b.setAttribute('aria-label', I.open || '');
				var ref = doc.querySelector('#home-scroll-container .ScrollTop, #language-switch-container .SwitchLang');
				if (ref && window.getComputedStyle) {
					var cs = getComputedStyle(ref);
					b.style.backgroundColor = cs.backgroundColor;
					b.style.borderRadius = cs.borderRadius;
					b.style.color = cs.color;
				}
			}
			b.addEventListener('click', trigger);
			doc.body.appendChild(b);
		}
		if (C.autolaunch && isTouch && prefs.auto !== false && window.matchMedia && matchMedia('(max-width: 767px)').matches) {
			setTimeout(function () {
				open(null);
			}, 400);
		}
	}

	function start() {
		if (doc.readyState === 'complete') {
			init();
		} else {
			window.addEventListener('load', init);
		}
	}
	start();
})();
