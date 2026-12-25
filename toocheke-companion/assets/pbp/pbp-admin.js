(function () {
	'use strict';
	var C = window.toochekePBPAdmin;
	var T = window.ToochekePBPDetect;
	var box = document.getElementById('tcpbp-box');
	var field = document.getElementById('tcpbp-data');
	var list = document.getElementById('tcpbp-images');
	if (!C || !box || !field || !list) {
		return;
	}
	var i18n = C.i18n;
	var data = {};
	try {
		data = JSON.parse(field.value) || {};
		if (Array.isArray(data)) {
			data = {};
		}
	} catch (e) {
		data = {};
	}

	function t(s, n) {
		return s.replace('%d', n).replace('%s', n);
	}
	function el(tag, cls, text) {
		var n = document.createElement(tag);
		if (cls) {
			n.className = cls;
		}
		if (text !== undefined) {
			n.textContent = text;
		}
		return n;
	}
	function clamp(v) {
		return Math.max(0, Math.min(1, v));
	}
	function save() {
		field.value = JSON.stringify(data);
	}

	function editorHtml(id) {
		var ed = window.tinymce && window.tinymce.get(id);
		if (ed && !ed.isHidden()) {
			return ed.getContent();
		}
		var ta = document.getElementById(id);
		return ta ? ta.value : '';
	}
	function postHtml() {
		try {
			if (window.wp && wp.data && wp.data.select('core/editor')) {
				return wp.data.select('core/editor').getEditedPostContent() || '';
			}
		} catch (e) {}
		return editorHtml('content');
	}
	function imgsFromHtml(html) {
		var doc = new DOMParser().parseFromString(html || '', 'text/html');
		var out = [];
		var seen = {};
		doc.querySelectorAll('img').forEach(function (im) {
			var m = /(?:^|\s)wp-image-(\d+)(?:\s|$)/.exec(im.getAttribute('class') || '');
			if (!m || seen[m[1]]) {
				return;
			}
			seen[m[1]] = 1;
			out.push({ id: m[1], src: im.getAttribute('src') || '' });
		});
		return out;
	}

	function scan() {
		var groups = [];
		if (C.postType === 'manga_chapter') {
			var items = [];
			document.querySelectorAll('.manga-chapter-gallery li[data-id]').forEach(function (li) {
				var span = li.querySelector('.manga-chapter-page');
				var bg = span ? span.style.backgroundImage : '';
				items.push({ id: li.getAttribute('data-id'), thumb: bg, src: '' });
			});
			groups.push({ label: i18n.chapterPages, items: items, page: true });
			return groups;
		}
		var def = imgsFromHtml(editorHtml('desktop_comic_editor'));
		if (!def.length) {
			def = imgsFromHtml(postHtml());
		}
		groups.push({ label: C.bilingual ? i18n.defaultLang : '', items: def });
		if (C.bilingual) {
			var keys = ['desktop_comic_2nd_language_editor', 'mobile_comic_2nd_language_editor'];
			if (!C.dual) {
				keys.reverse();
			}
			var alt = imgsFromHtml(editorHtml(keys[0]));
			if (!alt.length) {
				alt = imgsFromHtml(editorHtml(keys[1]));
			}
			groups.push({ label: i18n.altLang, items: alt });
		}
		return groups;
	}

	var groups = [];
	var signature = '';

	function sig(gs) {
		return gs
			.map(function (g) {
				return g.items
					.map(function (i) {
						return i.id;
					})
					.join(',');
			})
			.join('|');
	}

	function statusText(id) {
		var n = data[id] && data[id].p ? data[id].p.length : 0;
		return { n: n, text: n ? t(i18n.panelsCount, n) : i18n.noPanels };
	}

	function render() {
		groups = scan();
		signature = sig(groups);
		list.textContent = '';
		var any = groups.some(function (g) {
			return g.items.length;
		});
		if (!any) {
			list.appendChild(el('p', 'tcpbp-empty', i18n.noImages));
		}
		groups.forEach(function (g, gi) {
			if (!g.items.length) {
				return;
			}
			var wrap = el('div', 'tcpbp-group');
			if (g.label) {
				wrap.appendChild(el('h4', '', g.label));
			}
			g.items.forEach(function (item, ii) {
				var row = el('div', 'tcpbp-row');
				var th = el('span', 'tcpbp-thumb');
				if (item.thumb) {
					th.style.backgroundImage = item.thumb;
				} else if (item.src) {
					th.style.backgroundImage = 'url("' + item.src.replace(/"/g, '%22') + '")';
				}
				row.appendChild(th);
				row.appendChild(el('span', 'tcpbp-name', t(g.page ? i18n.page : i18n.image, ii + 1)));
				var st = statusText(item.id);
				row.appendChild(el('span', 'tcpbp-status' + (st.n ? ' is-set' : ''), st.text));
				var b = el('button', 'button', st.n ? i18n.editPanels : i18n.mapPanels);
				b.type = 'button';
				b.addEventListener('click', function () {
					openMapper(gi, ii, b);
				});
				row.appendChild(b);
				wrap.appendChild(row);
			});
			if (g.page && g.items.length > 1 && T) {
				var bar = el('p', 'tcpbp-allbar');
				var all = el('button', 'button', i18n.detectAll);
				all.type = 'button';
				var stat = el('span', 'tcpbp-allstatus');
				stat.setAttribute('role', 'status');
				all.addEventListener('click', function () {
					detectAll(g, stat, all);
				});
				bar.appendChild(all);
				bar.appendChild(stat);
				wrap.appendChild(bar);
			}
			list.appendChild(wrap);
		});
		var rf = el('button', 'button-link', i18n.refresh);
		rf.type = 'button';
		rf.addEventListener('click', render);
		list.appendChild(rf);
	}

	function rescanIfChanged() {
		if (modal) {
			return;
		}
		if (sig(scan()) !== signature) {
			render();
		}
	}
	box.addEventListener('mouseenter', rescanIfChanged);
	box.addEventListener('focusin', rescanIfChanged);

	var modal = null;
	var S = null;
	var opener = null;

	function imageUrl(item, cb) {
		if (item.src) {
			cb(item.src);
			return;
		}
		if (!window.wp || !wp.media) {
			cb('');
			return;
		}
		var att = wp.media.attachment(item.id);
		var url = att.get('url');
		if (url) {
			cb(url);
			return;
		}
		att.fetch().then(function () {
			cb(att.get('url') || '');
		});
	}

	function openMapper(gi, ii, from) {
		opener = from;
		build();
		S = { gi: gi, ii: ii, panels: [], sel: -1, nw: 0, nh: 0, src: '', drag: null };
		document.body.classList.add('tcpbp-lock');
		loadPage();
	}

	function item() {
		return groups[S.gi].items[S.ii];
	}

	function loadPage() {
		var it = item();
		S.panels = [];
		S.sel = -1;
		msg('');
		var g = groups[S.gi];
		ui.info.textContent = (g.label ? g.label + ' - ' : '') + t(g.page ? i18n.page : i18n.image, S.ii + 1) + ' / ' + g.items.length;
		ui.prev.disabled = S.ii === 0;
		ui.next.disabled = S.ii >= g.items.length - 1;
		ui.stage.querySelectorAll('.tcpbp-pbox').forEach(function (n) {
			n.remove();
		});
		ui.img.removeAttribute('src');
		imageUrl(it, function (url) {
			S.src = url;
			ui.img.onload = function () {
				S.nw = ui.img.naturalWidth;
				S.nh = ui.img.naturalHeight;
				var d = data[it.id];
				if (d && d.p && d.p.length) {
					if (d.w && d.h && Math.abs(d.w / d.h - S.nw / S.nh) / (d.w / d.h) > 0.03) {
						delete data[it.id];
						save();
						msg(i18n.changed);
					} else {
						S.panels = d.p.map(function (p) {
							return { x: p[0], y: p[1], w: p[2], h: p[3] };
						});
					}
				}
				draw();
			};
			ui.img.src = url;
		});
	}

	function commit() {
		if (!S) {
			return;
		}
		var it = item();
		if (!S.nw) {
			return;
		}
		if (S.panels.length) {
			data[it.id] = {
				w: S.nw,
				h: S.nh,
				p: S.panels.map(function (p) {
					return [round(p.x), round(p.y), round(p.w), round(p.h)];
				}),
			};
		} else {
			delete data[it.id];
		}
		save();
	}
	function round(v) {
		return Math.round(v * 10000) / 10000;
	}

	function msg(text) {
		ui.msg.textContent = text;
	}

	var ui = {};

	function btn(label, fn, cls) {
		var b = el('button', cls || 'button', label);
		b.type = 'button';
		b.addEventListener('click', fn);
		return b;
	}

	function build() {
		modal = el('div', 'tcpbp-modal');
		modal.setAttribute('role', 'dialog');
		modal.setAttribute('aria-modal', 'true');
		modal.setAttribute('aria-label', i18n.mapperTitle);
		var bar = el('div', 'tcpbp-bar');
		bar.appendChild(el('h2', '', i18n.mapperTitle));
		ui.info = el('span', 'tcpbp-pageinfo');
		bar.appendChild(ui.info);
		ui.prev = btn(i18n.prevPage, function () {
			go(-1);
		});
		ui.next = btn(i18n.nextPage, function () {
			go(1);
		});
		ui.done = btn(i18n.done, close, 'button button-primary');
		bar.appendChild(ui.prev);
		bar.appendChild(ui.next);
		bar.appendChild(ui.done);
		var body = el('div', 'tcpbp-body');
		var sw = el('div', 'tcpbp-stagewrap');
		ui.stage = el('div', 'tcpbp-stage');
		ui.img = el('img');
		ui.img.alt = '';
		ui.stage.appendChild(ui.img);
		sw.appendChild(ui.stage);
		var side = el('div', 'tcpbp-side');
		side.appendChild(el('p', '', i18n.help));
		var bs = el('div', 'tcpbp-btns');
		bs.appendChild(btn(i18n.autoDetect, autoDetect));
		bs.appendChild(btn(i18n.copyPrev, copyPrev));
		bs.appendChild(
			btn(i18n.clearAll, function () {
				S.panels = [];
				S.sel = -1;
				draw();
			})
		);
		side.appendChild(bs);
		ui.msg = el('p', 'tcpbp-msg');
		ui.msg.setAttribute('role', 'status');
		side.appendChild(ui.msg);
		side.appendChild(el('h3', '', i18n.readingOrder));
		ui.order = el('ol', 'tcpbp-order');
		side.appendChild(ui.order);
		body.appendChild(sw);
		body.appendChild(side);
		modal.appendChild(bar);
		modal.appendChild(body);
		document.body.appendChild(modal);
		ui.stage.addEventListener('pointerdown', down);
		ui.stage.addEventListener('pointermove', move);
		ui.stage.addEventListener('pointerup', up);
		ui.stage.addEventListener('pointercancel', up);
		document.addEventListener('keydown', keys, true);
		ui.done.focus();
	}

	function close() {
		if (!modal) {
			return;
		}
		commit();
		document.removeEventListener('keydown', keys, true);
		modal.remove();
		modal = null;
		S = null;
		document.body.classList.remove('tcpbp-lock');
		render();
		if (opener && document.body.contains(opener)) {
			opener.focus();
		}
	}

	function go(d) {
		commit();
		var n = S.ii + d;
		if (n < 0 || n >= groups[S.gi].items.length) {
			return;
		}
		S.ii = n;
		loadPage();
	}

	function keys(e) {
		if (!modal) {
			return;
		}
		var tag = e.target && e.target.tagName;
		if (e.key === 'Escape') {
			e.preventDefault();
			e.stopPropagation();
			close();
		} else if ((e.key === 'Delete' || e.key === 'Backspace') && S.sel > -1 && tag !== 'INPUT' && tag !== 'TEXTAREA') {
			e.preventDefault();
			S.panels.splice(S.sel, 1);
			S.sel = -1;
			draw();
		}
	}

	function draw() {
		ui.stage.querySelectorAll('.tcpbp-pbox:not(.is-ghost)').forEach(function (n) {
			n.remove();
		});
		S.panels.forEach(function (p, i) {
			var b = el('div', 'tcpbp-pbox' + (i === S.sel ? ' is-sel' : ''));
			b.dataset.i = i;
			place(b, p);
			b.appendChild(el('span', 'tcpbp-pnum', String(i + 1)));
			if (i === S.sel) {
				['nw', 'ne', 'sw', 'se'].forEach(function (h) {
					var d = el('span', 'tcpbp-h');
					d.dataset.h = h;
					b.appendChild(d);
				});
			}
			ui.stage.appendChild(b);
		});
		ui.order.textContent = '';
		S.panels.forEach(function (p, i) {
			var li = el('li', i === S.sel ? 'is-sel' : '');
			li.appendChild(el('span', '', t(i18n.panelN, i + 1)));
			li.appendChild(small('\u2191', i18n.up, i > 0, function () {
				swap(i, i - 1);
			}));
			li.appendChild(small('\u2193', i18n.down, i < S.panels.length - 1, function () {
				swap(i, i + 1);
			}));
			li.appendChild(small('\u00d7', i18n.remove, true, function () {
				S.panels.splice(i, 1);
				S.sel = -1;
				draw();
			}));
			li.addEventListener('click', function () {
				S.sel = i;
				draw();
			});
			ui.order.appendChild(li);
		});
	}
	function small(sym, label, enabled, fn) {
		var b = el('button', 'button', sym);
		b.type = 'button';
		b.title = label;
		b.setAttribute('aria-label', label);
		b.disabled = !enabled;
		b.addEventListener('click', function (e) {
			e.stopPropagation();
			fn();
		});
		return b;
	}
	function swap(a, b) {
		var x = S.panels[a];
		S.panels[a] = S.panels[b];
		S.panels[b] = x;
		S.sel = b;
		draw();
	}
	function place(node, p) {
		node.style.left = p.x * 100 + '%';
		node.style.top = p.y * 100 + '%';
		node.style.width = p.w * 100 + '%';
		node.style.height = p.h * 100 + '%';
	}
	function rel(e) {
		var r = ui.img.getBoundingClientRect();
		return { x: clamp((e.clientX - r.left) / r.width), y: clamp((e.clientY - r.top) / r.height) };
	}

	function down(e) {
		if (e.button !== undefined && e.button !== 0) {
			return;
		}
		var pt = rel(e);
		var h = e.target.closest ? e.target.closest('.tcpbp-h') : null;
		var b = e.target.closest ? e.target.closest('.tcpbp-pbox') : null;
		ui.stage.setPointerCapture(e.pointerId);
		if (h && b) {
			var p = S.panels[+b.dataset.i];
			S.drag = { mode: 'resize', i: +b.dataset.i, h: h.dataset.h, ox: p.x, oy: p.y, ow: p.w, oh: p.h };
		} else if (b) {
			S.sel = +b.dataset.i;
			var q = S.panels[S.sel];
			S.drag = { mode: 'move', i: S.sel, dx: pt.x - q.x, dy: pt.y - q.y };
			draw();
		} else {
			S.sel = -1;
			S.drag = { mode: 'draw', sx: pt.x, sy: pt.y };
			var g = el('div', 'tcpbp-pbox is-ghost');
			ui.stage.appendChild(g);
			S.drag.ghost = g;
			draw();
			ui.stage.appendChild(g);
		}
		e.preventDefault();
	}

	function move(e) {
		var d = S && S.drag;
		if (!d) {
			return;
		}
		var pt = rel(e);
		if (d.mode === 'draw') {
			var r = rectOf(d.sx, d.sy, pt.x, pt.y);
			place(d.ghost, r);
		} else if (d.mode === 'move') {
			var p = S.panels[d.i];
			p.x = Math.max(0, Math.min(1 - p.w, pt.x - d.dx));
			p.y = Math.max(0, Math.min(1 - p.h, pt.y - d.dy));
			var n = ui.stage.querySelector('.tcpbp-pbox[data-i="' + d.i + '"]');
			if (n) {
				place(n, p);
			}
		} else {
			var ax = d.h.indexOf('w') > -1 ? d.ox + d.ow : d.ox;
			var ay = d.h.indexOf('n') > -1 ? d.oy + d.oh : d.oy;
			var rr = rectOf(ax, ay, pt.x, pt.y);
			S.panels[d.i] = rr;
			var m = ui.stage.querySelector('.tcpbp-pbox[data-i="' + d.i + '"]');
			if (m) {
				place(m, rr);
			}
		}
	}
	function rectOf(x0, y0, x1, y1) {
		return { x: Math.min(x0, x1), y: Math.min(y0, y1), w: Math.abs(x1 - x0), h: Math.abs(y1 - y0) };
	}

	function up(e) {
		var d = S && S.drag;
		if (!d) {
			return;
		}
		var pt = rel(e);
		S.drag = null;
		if (d.mode === 'draw') {
			d.ghost.remove();
			var r = rectOf(d.sx, d.sy, pt.x, pt.y);
			if (r.w >= 0.02 && r.h >= 0.02) {
				S.panels.push(r);
				S.sel = S.panels.length - 1;
			}
		} else if (d.mode === 'resize') {
			var p = S.panels[d.i];
			if (p.w < 0.02 || p.h < 0.02) {
				S.panels[d.i] = { x: d.ox, y: d.oy, w: d.ow, h: d.oh };
			}
		}
		draw();
	}

	function copyPrev() {
		var g = groups[S.gi].items;
		for (var i = S.ii - 1; i >= 0; i--) {
			var d = data[g[i].id];
			if (d && d.p && d.p.length) {
				if (S.panels.length && !window.confirm(i18n.replace)) {
					return;
				}
				S.panels = d.p.map(function (p) {
					return { x: p[0], y: p[1], w: p[2], h: p[3] };
				});
				S.sel = -1;
				draw();
				return;
			}
		}
	}

	function runDetect(url, cb) {
		var im = new Image();
		im.crossOrigin = 'anonymous';
		im.onerror = function () {
			cb(null, 'blocked');
		};
		im.onload = function () {
			var s = Math.min(1, 900 / im.naturalWidth, 6000 / im.naturalHeight);
			var W = Math.max(1, Math.round(im.naturalWidth * s));
			var H = Math.max(1, Math.round(im.naturalHeight * s));
			var cv = document.createElement('canvas');
			cv.width = W;
			cv.height = H;
			var px;
			try {
				var ctx = cv.getContext('2d');
				ctx.drawImage(im, 0, 0, W, H);
				px = ctx.getImageData(0, 0, W, H);
			} catch (err) {
				cb(null, 'blocked');
				return;
			}
			cb({ res: T.fromImageData(px.data, W, H, { rtl: C.rtl }), w: im.naturalWidth, h: im.naturalHeight });
		};
		im.src = url;
	}

	function autoDetect() {
		if (!T) {
			return;
		}
		if (S.panels.length && !window.confirm(i18n.replace)) {
			return;
		}
		runDetect(S.src, function (out, err) {
			if (err) {
				msg(i18n.detectBlocked);
				return;
			}
			var r = out.res;
			if (!r.panels.length) {
				msg(i18n.detectNone);
				return;
			}
			S.panels = r.panels;
			S.sel = -1;
			msg(t(r.confident ? i18n.detected : i18n.detectedCheck, r.panels.length));
			draw();
		});
	}

	function detectAll(g, statusEl, button) {
		if (!T) {
			return;
		}
		var todo = [];
		g.items.forEach(function (it, idx) {
			if (!(data[it.id] && data[it.id].p && data[it.id].p.length)) {
				todo.push({ item: it, n: idx + 1 });
			}
		});
		var mapped = 0;
		var review = [];
		var k = 0;
		button.disabled = true;
		function finish(blocked) {
			save();
			button.disabled = false;
			if (blocked) {
				statusEl.textContent = i18n.detectBlocked;
				return;
			}
			var text = t(i18n.detectAllDone, mapped);
			if (review.length) {
				text += ' ' + i18n.detectAllReview.replace('%s', review.join(', '));
			}
			statusEl.textContent = text;
			var snap = sig(scan());
			render();
			signature = snap;
			var again = list.querySelector('.tcpbp-allstatus');
			if (again) {
				again.textContent = text;
			}
		}
		function step() {
			if (k >= todo.length) {
				finish(false);
				return;
			}
			var cur = todo[k];
			statusEl.textContent = i18n.detectAllRunning.replace('%1', k + 1).replace('%2', todo.length);
			imageUrl(cur.item, function (url) {
				if (!url) {
					review.push(cur.n);
					k++;
					setTimeout(step, 0);
					return;
				}
				runDetect(url, function (out, err) {
					if (err) {
						finish(true);
						return;
					}
					if (out.res.confident && out.res.panels.length) {
						data[cur.item.id] = {
							w: out.w,
							h: out.h,
							p: out.res.panels.map(function (p) {
								return [round(p.x), round(p.y), round(p.w), round(p.h)];
							}),
						};
						mapped++;
					} else {
						review.push(cur.n);
					}
					k++;
					setTimeout(step, 0);
				});
			});
		}
		if (!todo.length) {
			statusEl.textContent = i18n.detectAllNone;
			button.disabled = false;
			return;
		}
		step();
	}

	render();
})();
