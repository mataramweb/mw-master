/**
 * MW Master — Native Domain Checker (Vanilla ES6, zero jQuery).
 * Uses WordPress admin-ajax + RDAP endpoint with XSS-safe textContent rendering.
 */
(function () {
	'use strict';

	function formatDateId(val) {
		if (!val || typeof val !== 'string') {
			return '';
		}
		var m = val.trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
		return m ? (m[3] + '/' + m[2] + '/' + m[1]) : val;
	}

	function initWidget(root) {
		if (!root || root.dataset.mwDcInit === '1') {
			return;
		}
		root.dataset.mwDcInit = '1';

		var form = root.querySelector('[data-mw-dc-form]');
		var input = root.querySelector('input[name="domain"]');
		var btn = root.querySelector('[data-mw-dc-btn]');
		var resBox = root.querySelector('[data-mw-dc-result]');
		var tldBtns = root.querySelectorAll('[data-mw-dc-tld]');
		var waNumber = root.getAttribute('data-wa') || '6285739473500';
		var orderUrl = root.getAttribute('data-order-url') || '';
		var cfg = window.mwDomainChecker || {};
		var i18n = cfg.i18n || {};
		var ajaxUrl = cfg.ajaxUrl || root.getAttribute('data-ajax-url') || '/wp-admin/admin-ajax.php';
		var restUrl = cfg.restUrl || root.getAttribute('data-rest-url') || '/wp-json/mw-master/v1/check-domain';
		var activeCtrl = null;
		var reqSeq = 0;

		if (!form || !input || !btn || !resBox) {
			return;
		}

		function setLoading(loading) {
			btn.disabled = loading;
			if (loading) {
				if (!btn.dataset.origText) {
					btn.dataset.origText = btn.textContent;
				}
				btn.textContent = 'Mengecek...';
				resBox.hidden = false;
				resBox.className = 'mw-dc__result mw-dc__result--loading';
				resBox.textContent = i18n.checking || 'Mengecek ketersediaan domain...';
			} else if (btn.dataset.origText) {
				btn.textContent = btn.dataset.origText;
			}
		}

		function renderResult(data) {
			resBox.hidden = false;
			resBox.textContent = '';

			var isAvail = Boolean(data.available);
			resBox.className = 'mw-dc__result ' + (isAvail ? 'mw-dc__result--avail' : 'mw-dc__result--taken');

			var row = document.createElement('div');
			row.className = 'mw-dc__res-row';

			var msgWrap = document.createElement('div');
			msgWrap.className = 'mw-dc__res-msg';

			var badge = document.createElement('span');
			badge.className = 'mw-dc__badge';
			badge.textContent = isAvail ? 'Tersedia' : 'Sudah terdaftar';

			var text = document.createElement('p');
			text.textContent = data.message || '';

			msgWrap.appendChild(badge);
			msgWrap.appendChild(text);
			row.appendChild(msgWrap);

			if (isAvail) {
				var actions = document.createElement('div');
				actions.className = 'mw-dc__res-actions';

				if (waNumber) {
					var waLink = document.createElement('a');
					waLink.className = 'mw-us-btn mw-us-btn--primary';
					waLink.target = '_blank';
					waLink.rel = 'noopener noreferrer';
					waLink.href = 'https://wa.me/' + encodeURIComponent(waNumber) + '?text=' + encodeURIComponent('Halo Mataram Web, saya ingin pesan domain ' + data.domain + ' beserta pembuatan website.');
					waLink.textContent = i18n.orderWa || 'Pesan via WhatsApp';
					actions.appendChild(waLink);
				}

				if (orderUrl) {
					var pLink = document.createElement('a');
					pLink.className = 'mw-us-btn mw-us-btn--quiet';
					pLink.target = '_blank';
					pLink.rel = 'noopener noreferrer';
					pLink.href = orderUrl;
					pLink.textContent = i18n.orderLink || 'Order di Portal';
					actions.appendChild(pLink);
				}

				row.appendChild(actions);
			}

			var whois = (!isAvail && data.whois && typeof data.whois === 'object') ? data.whois : null;
			var hasWhois = whois && Object.keys(whois).length > 0;
			var whoisPanel = null;

			if (hasWhois) {
				var whoisBtn = document.createElement('button');
				whoisBtn.type = 'button';
				whoisBtn.className = 'mw-us-btn mw-us-btn--quiet mw-dc__whois-btn';
				whoisBtn.setAttribute('aria-expanded', 'false');
				whoisBtn.textContent = 'Lihat WHOIS';

				whoisPanel = document.createElement('div');
				whoisPanel.className = 'mw-dc__whois';
				whoisPanel.hidden = true;

				var dl = document.createElement('dl');
				dl.className = 'mw-dc__whois-grid';

				var fields = [
					['Registrar', whois.registrar],
					['Terdaftar', formatDateId(whois.registered)],
					['Kedaluwarsa', formatDateId(whois.expires)],
					['Diperbarui', formatDateId(whois.updated)],
					['Nameserver', Array.isArray(whois.nameservers) ? whois.nameservers.join(', ') : ''],
					['Status', Array.isArray(whois.statuses) ? whois.statuses.join(', ') : '']
				];

				fields.forEach(function (pair) {
					if (!pair[1]) {
						return;
					}
					var dt = document.createElement('dt');
					dt.textContent = pair[0];
					var dd = document.createElement('dd');
					dd.className = 'mw-us-num';
					dd.textContent = pair[1];
					dl.appendChild(dt);
					dl.appendChild(dd);
				});

				whoisPanel.appendChild(dl);

				whoisBtn.addEventListener('click', function () {
					var opening = whoisPanel.hidden;
					whoisPanel.hidden = !opening;
					whoisBtn.setAttribute('aria-expanded', opening ? 'true' : 'false');
					whoisBtn.textContent = opening ? 'Tutup WHOIS' : 'Lihat WHOIS';
				});

				row.appendChild(whoisBtn);
			}

			resBox.appendChild(row);

			if (whoisPanel) {
				resBox.appendChild(whoisPanel);
			}

			if (!isAvail && Array.isArray(data.alternatives) && data.alternatives.length) {
				var altWrap = document.createElement('div');
				altWrap.className = 'mw-dc__alts';

				var altLabel = document.createElement('span');
				altLabel.className = 'mw-dc__alts-label';
				altLabel.textContent = i18n.tryAlt || 'Coba ekstensi lain:';
				altWrap.appendChild(altLabel);

				data.alternatives.forEach(function (cand) {
					var b = document.createElement('button');
					b.type = 'button';
					b.className = 'mw-dc__alt-btn';
					b.textContent = cand;
					b.addEventListener('click', function () {
						input.value = cand;
						runCheck(cand);
					});
					altWrap.appendChild(b);
				});

				resBox.appendChild(altWrap);
			}
		}

		function renderError(msg) {
			resBox.hidden = false;
			resBox.className = 'mw-dc__result mw-dc__result--taken';
			resBox.textContent = msg || i18n.error || 'Gagal mengecek domain.';
		}

		function parseJsonResponse(r) {
			return r.text().then(function (txt) {
				var json = null;
				try {
					json = JSON.parse(txt);
				} catch (e) {
					json = null;
				}
				if (r.status === 403 || r.status >= 500 || typeof json !== 'object' || json === null) {
					var err = new Error('retryable');
					err.retryable = true;
					throw err;
				}
				return json;
			});
		}

		function requestViaAjax(clean, signal) {
			var body = new URLSearchParams();
			body.append('action', 'mw_master_check_domain');
			body.append('domain', clean);

			return fetch(ajaxUrl, {
				method: 'POST',
				credentials: 'omit',
				signal: signal,
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			}).then(parseJsonResponse);
		}

		function requestViaRest(clean, signal) {
			var body = new URLSearchParams();
			body.append('domain', clean);

			return fetch(restUrl, {
				method: 'POST',
				credentials: 'omit',
				signal: signal,
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			}).then(parseJsonResponse);
		}

		function runCheck(domainVal) {
			var clean = (domainVal || '').trim();
			if (!clean) {
				renderError(i18n.invalid || 'Masukkan nama domain yang valid.');
				return;
			}
			if (!ajaxUrl && !restUrl) {
				renderError(i18n.error || 'Konfigurasi cek domain belum termuat.');
				return;
			}

			if (activeCtrl) {
				activeCtrl.abort();
			}
			var mySeq = ++reqSeq;
			activeCtrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
			var signal = activeCtrl ? activeCtrl.signal : undefined;

			setLoading(true);

			var promise = ajaxUrl
				? requestViaAjax(clean, signal).catch(function (err) {
					if (err && err.name === 'AbortError') {
						throw err;
					}
					if (restUrl) {
						return requestViaRest(clean, signal);
					}
					throw err;
				})
				: requestViaRest(clean, signal);

			promise
				.then(function (json) {
					if (mySeq !== reqSeq) {
						return;
					}
					setLoading(false);
					if (json && json.success && json.data) {
						renderResult(json.data);
					} else {
						var msg = (json && json.data && json.data.message) ? json.data.message : i18n.error;
						renderError(msg);
					}
				})
				.catch(function (err) {
					if ((err && err.name === 'AbortError') || mySeq !== reqSeq) {
						return;
					}
					setLoading(false);
					renderError(i18n.error);
				});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			runCheck(input.value);
		});

		tldBtns.forEach(function (tldBtn) {
			tldBtn.addEventListener('click', function () {
				var ext = tldBtn.getAttribute('data-mw-dc-tld') || '.com';
				var current = (input.value || '').trim().replace(/^https?:\/\//i, '').replace(/^www\./i, '');
				var base = current ? current.split('.')[0].replace(/[^a-z0-9-]/gi, '') : '';
				if (base) {
					input.value = base + ext;
					runCheck(input.value);
				} else {
					input.placeholder = 'namabisnis' + ext;
					input.focus();
				}
			});
		});
	}

	function boot() {
		document.querySelectorAll('[data-mw-dc]').forEach(initWidget);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot, { once: true });
	} else {
		boot();
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/mwm_domain_checker.default', function ($scope) {
			var el = $scope && $scope[0] ? $scope[0].querySelector('[data-mw-dc]') : null;
			if (el) {
				initWidget(el);
			}
		});
	}
})();
