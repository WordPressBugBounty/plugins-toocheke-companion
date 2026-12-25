(function (root, factory) {
	if (typeof module === 'object' && module.exports) {
		module.exports = factory();
	} else {
		root.ToochekePBPDetect = factory();
	}
})(typeof self !== 'undefined' ? self : this, function () {
	'use strict';

	function estimateBackground(gray, W, H, tol) {
		var band = Math.max(2, Math.round(Math.min(W, H) * 0.012));
		var hist = new Int32Array(32);
		var total = 0;
		function add(i) {
			hist[gray[i] >> 3]++;
			total++;
		}
		var x, y;
		for (y = 0; y < H; y++) {
			var edgeRow = y < band || y >= H - band;
			if (edgeRow) {
				for (x = 0; x < W; x++) add(y * W + x);
			} else {
				for (x = 0; x < band; x++) add(y * W + x);
				for (x = W - band; x < W; x++) add(y * W + x);
			}
		}
		var best = 0;
		for (var b = 1; b < 32; b++) if (hist[b] > hist[best]) best = b;
		var center = best * 8 + 4;
		var near = 0;
		for (var k = 0; k < 32; k++) if (Math.abs(k * 8 + 4 - center) <= tol) near += hist[k];
		if (near / total >= 0.7) return center;

		var full = new Int32Array(32);
		for (var i = 0; i < gray.length; i++) full[gray[i] >> 3]++;
		var top = 0;
		for (var j = 1; j < 32; j++) if (full[j] > full[top]) top = j;
		if (full[top] / gray.length >= 0.15) return top * 8 + 4;
		return null;
	}

	function segments(proj, limit, minGap) {
		var out = [];
		var start = -1;
		var lastContent = -1;
		var gapStart = -1;
		for (var i = 0; i < proj.length; i++) {
			if (proj[i] > limit) {
				if (start === -1) {
					start = i;
				} else if (gapStart !== -1 && i - gapStart >= minGap) {
					out.push([start, lastContent + 1]);
					start = i;
				}
				lastContent = i;
				gapStart = -1;
			} else if (start !== -1 && gapStart === -1) {
				gapStart = i;
			}
		}
		if (start !== -1) out.push([start, lastContent + 1]);
		return out;
	}

	function detect(gray, W, H, opts) {
		opts = opts || {};
		var tol = opts.tolerance || 28;
		var noise = opts.noise || 0.012;
		var rtl = !!opts.rtl;
		var minGapY = Math.max(2, Math.round(H * 0.005));
		var minGapX = Math.max(2, Math.round(W * 0.005));
		var bg = estimateBackground(gray, W, H, tol);
		if (bg === null) return { panels: [], confident: false, reason: 'background' };

		var art = new Uint8Array(W * H);
		for (var i = 0; i < art.length; i++) art[i] = Math.abs(gray[i] - bg) > tol ? 1 : 0;

		var leaves = [];

		function split(x0, y0, x1, y1, depth) {
			var w = x1 - x0;
			var h = y1 - y0;
			if (w < 4 || h < 4) return;
			var rows = new Int32Array(h);
			var cols = new Int32Array(w);
			for (var y = y0; y < y1; y++) {
				var base = y * W;
				for (var x = x0; x < x1; x++) {
					if (art[base + x]) {
						rows[y - y0]++;
						cols[x - x0]++;
					}
				}
			}
			var hs = segments(rows, noise * w, minGapY);
			if (!hs.length) return;
			if (depth < 12 && hs.length > 1) {
				for (var a = 0; a < hs.length; a++) split(x0, y0 + hs[a][0], x1, y0 + hs[a][1], depth + 1);
				return;
			}
			var vs = segments(cols, noise * h, minGapX);
			if (!vs.length) return;
			if (depth < 12 && vs.length > 1) {
				var order = rtl ? vs.slice().reverse() : vs;
				for (var b = 0; b < order.length; b++) split(x0 + order[b][0], y0, x0 + order[b][1], y1, depth + 1);
				return;
			}
			leaves.push({ x: x0 + vs[0][0], y: y0 + hs[0][0], w: vs[0][1] - vs[0][0], h: hs[0][1] - hs[0][0] });
		}

		split(0, 0, W, H, 0);

		var padX = 0.004;
		var padY = 0.004;
		var panels = [];
		var maxArea = 0;
		leaves.forEach(function (l) {
			if (l.w < W * 0.05 || l.h < H * 0.03) return;
			var x = Math.max(0, l.x / W - padX);
			var y = Math.max(0, l.y / H - padY);
			var w = Math.min(1 - x, l.w / W + padX * 2);
			var h = Math.min(1 - y, l.h / H + padY * 2);
			maxArea = Math.max(maxArea, w * h);
			panels.push({ x: x, y: y, w: w, h: h });
		});

		if (panels.length < 2) return { panels: [], confident: false, reason: 'single' };
		return { panels: panels, confident: maxArea < 0.6, reason: '' };
	}

	function fromImageData(data, W, H, opts) {
		var gray = new Uint8Array(W * H);
		for (var i = 0, p = 0; i < gray.length; i++, p += 4) {
			gray[i] = (data[p] * 299 + data[p + 1] * 587 + data[p + 2] * 114) / 1000;
		}
		return detect(gray, W, H, opts);
	}

	return { detect: detect, fromImageData: fromImageData };
});
