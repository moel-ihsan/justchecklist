(() => {
	'use strict';

	const MONTH_LABELS_ID = [
		'Jan',
		'Feb',
		'Mar',
		'Apr',
		'Mei',
		'Jun',
		'Jul',
		'Agu',
		'Sep',
		'Okt',
		'Nov',
		'Des',
	];

	const MONTH_NAME_MAP_ID = {
		january: 'Jan',
		januari: 'Jan',
		february: 'Feb',
		februari: 'Feb',
		march: 'Mar',
		maret: 'Mar',
		april: 'Apr',
		may: 'Mei',
		mei: 'Mei',
		june: 'Jun',
		juni: 'Jun',
		july: 'Jul',
		juli: 'Jul',
		august: 'Agu',
		agustus: 'Agu',
		september: 'Sep',
		october: 'Okt',
		oktober: 'Okt',
		november: 'Nov',
		december: 'Des',
		desember: 'Des',
	};

	const DELAY_DATASETS = [
		{ label: 'Cuaca Buruk', borderColor: '#435d7d' },
		{ label: 'Tangkapan Belum Target', borderColor: '#b45309' },
		{ label: 'Kapal Rusak', borderColor: '#dc2626' },
	];

	const normalizeMonthLabelId = (label) => {
		const key = String(label || '')
			.trim()
			.toLowerCase();
		return MONTH_NAME_MAP_ID[key] || String(label || '');
	};

	const parseJsonAttribute = (element, attrName, fallback) => {
		try {
			const raw = element.getAttribute(attrName);
			return raw ? JSON.parse(raw) : fallback;
		} catch {
			return fallback;
		}
	};

	const initCopyrightYear = () => {
		const year = String(new Date().getFullYear());
		document.querySelectorAll('[data-current-year]').forEach((el) => {
			el.textContent = year;
		});
	};

	const initTooltips = () => {
		if (window.jQuery && typeof window.jQuery.fn.tooltip === 'function') {
			window.jQuery('[data-toggle="tooltip"]').tooltip({ trigger: 'hover focus' });
		}
	};

	const initDatepickers = () => {
		if (!window.jQuery || typeof window.jQuery.fn.datepicker !== 'function') {
			return;
		}

		window.jQuery.fn.datepicker.dates.id = {
			days: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
			daysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
			daysMin: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
			months: [
				'Januari',
				'Februari',
				'Maret',
				'April',
				'Mei',
				'Juni',
				'Juli',
				'Agustus',
				'September',
				'Oktober',
				'November',
				'Desember',
			],
			monthsShort: [
				'Jan',
				'Feb',
				'Mar',
				'Apr',
				'Mei',
				'Jun',
				'Jul',
				'Agu',
				'Sep',
				'Okt',
				'Nov',
				'Des',
			],
			today: 'Hari Ini',
			clear: 'Hapus',
			format: 'mm/dd/yyyy',
			titleFormat: 'MM yyyy',
			weekStart: 1,
		};

		window.jQuery('.date-picker').datepicker({
			language: 'id',
			autoclose: true,
			todayHighlight: true,
			orientation: 'bottom auto',
			format: 'mm/dd/yyyy',
		});
	};

	const initAutoOpenModal = () => {
		const trigger = document.querySelector('[data-auto-open-modal]');
		if (!trigger || !window.jQuery || typeof window.jQuery.fn.modal !== 'function') {
			return;
		}
		const modalId = trigger.getAttribute('data-auto-open-modal');
		if (modalId) {
			window.jQuery(`#${modalId}`).modal('show');
		}
	};

	const initAutoPrint = () => {
		if (document.body && document.body.getAttribute('data-auto-print') === 'true') {
			window.print();
		}
	};

	const initImageUploadPreviews = () => {
		document.querySelectorAll('.js-image-upload').forEach((input) => {
			input.addEventListener('change', () => {
				const file = input.files && input.files[0];
				if (!file) {
					return;
				}

				const nameTargetId = input.getAttribute('data-filename-target');
				if (nameTargetId) {
					const nameEl = document.getElementById(nameTargetId);
					if (nameEl) {
						nameEl.textContent = file.name;
					}
				}

				const previewTargetId = input.getAttribute('data-preview-target');
				if (previewTargetId && file.type.startsWith('image/')) {
					const imgEl = document.getElementById(previewTargetId);
					if (imgEl) {
						const reader = new FileReader();
						reader.onload = (ev) => {
							if (ev.target && typeof ev.target.result === 'string') {
								imgEl.src = ev.target.result;
							}
						};
						reader.readAsDataURL(file);
					}
				}
			});
		});
	};

	/* Synchronize aria-invalid with :user-invalid (with fallback for older browsers) */
	const initAccessibleValidation = () => {
		const supportsUserInvalid =
			typeof window.CSS !== 'undefined' &&
			typeof window.CSS.supports === 'function' &&
			window.CSS.supports('selector(:user-invalid)');
		const dirtyState = new WeakMap();

		const syncField = (el) => {
			if (!el || !el.matches || !el.matches('input, select, textarea')) {
				return;
			}
			if (el.type === 'hidden' || el.readOnly || el.disabled) {
				return;
			}

			let isInvalid = false;
			if (supportsUserInvalid) {
				isInvalid = el.matches(':user-invalid');
			} else {
				const state = dirtyState.get(el);
				isInvalid = Boolean(state && state.blurred && !el.validity.valid);
				el.classList.toggle('user-invalid-fallback', isInvalid);
			}

			el.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');
		};

		document.querySelectorAll('input, select, textarea').forEach((el) => {
			if (el.type !== 'hidden' && !el.hasAttribute('aria-invalid')) {
				el.setAttribute('aria-invalid', 'false');
			}
		});

		document.addEventListener(
			'blur',
			(event) => {
				const target = event.target;
				if (!target || !target.matches || !target.matches('input, select, textarea')) {
					return;
				}
				const prev = dirtyState.get(target) || { interacted: false, blurred: false };
				prev.blurred = true;
				dirtyState.set(target, prev);
				syncField(target);
			},
			true
		);

		document.addEventListener('input', (event) => {
			const target = event.target;
			if (!target || !target.matches || !target.matches('input, select, textarea')) {
				return;
			}
			const prev = dirtyState.get(target) || { interacted: false, blurred: false };
			prev.interacted = true;
			dirtyState.set(target, prev);
			syncField(target);
		});

		document.addEventListener('change', (event) => {
			const target = event.target;
			if (
				!target ||
				!target.matches ||
				!target.matches('select, input[type="checkbox"], input[type="radio"]')
			) {
				return;
			}
			const prev = dirtyState.get(target) || { interacted: false, blurred: false };
			prev.interacted = true;
			prev.blurred = true;
			dirtyState.set(target, prev);
			syncField(target);
		});

		document.addEventListener(
			'invalid',
			(event) => {
				const target = event.target;
				dirtyState.set(target, { interacted: true, blurred: true });
				syncField(target);
			},
			true
		);
	};

	const initDashboardCharts = () => {
		if (typeof window.Chart !== 'function') {
			return;
		}

		const gridColor = 'rgba(17, 24, 39, 0.06)';
		const tickColor = '#647084';
		const sansFont = "'Source Sans 3', sans-serif";

		const barCanvas = document.getElementById('bar-chart');
		if (barCanvas) {
			const rawLabels = parseJsonAttribute(barCanvas, 'data-labels', []);
			const labels = Array.isArray(rawLabels) ? rawLabels.map(normalizeMonthLabelId) : [];
			const values = parseJsonAttribute(barCanvas, 'data-values', []);
			const maxVal = Math.max(5, ...values.map((v) => Number(v) || 0));

			new window.Chart(barCanvas, {
				type: 'bar',
				data: {
					labels,
					datasets: [
						{
							label: 'Kapal berlayar',
							backgroundColor: '#435d7d',
							hoverBackgroundColor: '#344a65',
							borderRadius: 4,
							data: values,
						},
					],
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					legend: { display: false },
					tooltips: {
						backgroundColor: '#1e293b',
						titleFontFamily: sansFont,
						bodyFontFamily: sansFont,
						cornerRadius: 6,
						xPadding: 10,
						yPadding: 8,
					},
					scales: {
						xAxes: [
							{
								gridLines: { display: false },
								ticks: { fontColor: tickColor, fontFamily: sansFont, fontSize: 11 },
							},
						],
						yAxes: [
							{
								gridLines: { color: gridColor, zeroLineColor: gridColor },
								ticks: {
									beginAtZero: true,
									suggestedMax: maxVal + 1,
									precision: 0,
									fontColor: tickColor,
									fontFamily: sansFont,
									fontSize: 11,
								},
							},
						],
					},
				},
			});
		}

		const lineCanvas = document.getElementById('line-chart');
		if (lineCanvas) {
			const series = parseJsonAttribute(lineCanvas, 'data-series', [[], [], []]);
			const flatVals = series.reduce(
				(acc, arr) => acc.concat(Array.isArray(arr) ? arr.map((v) => Number(v) || 0) : []),
				[]
			);
			const maxDelay = Math.max(4, ...flatVals);

			new window.Chart(lineCanvas, {
				type: 'line',
				data: {
					labels: MONTH_LABELS_ID,
					datasets: DELAY_DATASETS.map((meta, index) => ({
						data: Array.isArray(series[index]) ? series[index] : [],
						label: meta.label,
						borderColor: meta.borderColor,
						backgroundColor: meta.borderColor,
						borderWidth: 2,
						pointRadius: 3,
						pointHoverRadius: 5,
						lineTension: 0.25,
						fill: false,
					})),
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					legend: {
						position: 'bottom',
						labels: {
							boxWidth: 10,
							padding: 14,
							fontColor: '#4b5565',
							fontFamily: sansFont,
							fontSize: 12,
						},
					},
					tooltips: {
						mode: 'index',
						intersect: false,
						backgroundColor: '#1e293b',
						titleFontFamily: sansFont,
						bodyFontFamily: sansFont,
						cornerRadius: 6,
						xPadding: 10,
						yPadding: 8,
					},
					scales: {
						xAxes: [
							{
								gridLines: { display: false },
								ticks: { fontColor: tickColor, fontFamily: sansFont, fontSize: 11 },
							},
						],
						yAxes: [
							{
								gridLines: { color: gridColor, zeroLineColor: gridColor },
								ticks: {
									beginAtZero: true,
									suggestedMax: maxDelay + 1,
									precision: 0,
									fontColor: tickColor,
									fontFamily: sansFont,
									fontSize: 11,
								},
							},
						],
					},
				},
			});
		}
	};

	const initAutoDismissAlerts = () => {
		document.querySelectorAll('.jcl-alert[data-auto-dismiss]').forEach((alertEl) => {
			const delay = Number(alertEl.getAttribute('data-auto-dismiss')) || 5000;
			let remaining = delay;
			let startedAt = Date.now();
			let timerId = null;

			const dismiss = () => {
				if (!alertEl.isConnected) {
					return;
				}
				if (window.jQuery && typeof window.jQuery.fn.alert === 'function') {
					window.jQuery(alertEl).alert('close');
				} else {
					alertEl.remove();
				}
			};

			const start = () => {
				if (remaining <= 0) {
					dismiss();
					return;
				}
				startedAt = Date.now();
				timerId = window.setTimeout(dismiss, remaining);
			};

			const pause = () => {
				if (timerId !== null) {
					window.clearTimeout(timerId);
					timerId = null;
					remaining = Math.max(0, remaining - (Date.now() - startedAt));
				}
			};

			alertEl.addEventListener('mouseenter', pause);
			alertEl.addEventListener('focusin', pause);
			alertEl.addEventListener('mouseleave', start);
			alertEl.addEventListener('focusout', start);

			start();
		});
	};

	const boot = () => {
		initCopyrightYear();
		initTooltips();
		initDatepickers();
		initAutoOpenModal();
		initImageUploadPreviews();
		initAccessibleValidation();
		initAutoDismissAlerts();
		initDashboardCharts();
		initAutoPrint();
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
