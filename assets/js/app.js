(() => {
	'use strict';

	const MONTH_LABELS_ID = [
		'januari',
		'februari',
		'maret',
		'april',
		'mei',
		'juni',
		'juli',
		'agustus',
		'september',
		'oktober',
		'november',
		'desember',
	];

	const BAR_COLORS = [
		'#3e95cd',
		'#8e5ea2',
		'#3cba9f',
		'#e8c3b9',
		'#c45850',
		'#3e95cd',
		'#8e5ea2',
		'#3cba9f',
		'#e8c3b9',
		'#c45850',
		'#3e95cd',
		'#8e5ea2',
	];

	const DELAY_DATASETS = [
		{ label: 'Cuaca Buruk', borderColor: '#3e95cd' },
		{ label: 'Hasil tangkapan belum mencapai target', borderColor: '#8e5ea2' },
		{ label: 'Kapal rusak', borderColor: '#3cba9f' },
	];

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
			window.jQuery('[data-toggle="tooltip"]').tooltip();
		}
	};

	const initSelectAllCheckboxes = () => {
		const selectAll = document.getElementById('selectAll');
		if (!selectAll) {
			return;
		}

		const checkboxes = Array.from(document.querySelectorAll('table tbody input[type="checkbox"]'));

		selectAll.addEventListener('change', () => {
			checkboxes.forEach((cb) => {
				cb.checked = selectAll.checked;
			});
		});

		checkboxes.forEach((cb) => {
			cb.addEventListener('change', () => {
				if (!cb.checked) {
					selectAll.checked = false;
				}
			});
		});
	};

	const initSingleDelayReasonSelection = () => {
		const checkboxes = document.querySelectorAll('.js-delay-reason');
		checkboxes.forEach((checkbox) => {
			checkbox.addEventListener('change', () => {
				if (!checkbox.checked) {
					return;
				}
				const form = checkbox.closest('form');
				if (!form) {
					return;
				}
				form.querySelectorAll('.js-delay-reason').forEach((other) => {
					if (other !== checkbox) {
						other.checked = false;
					}
				});
			});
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

	const initDashboardCharts = () => {
		if (typeof window.Chart !== 'function') {
			return;
		}

		const barCanvas = document.getElementById('bar-chart');
		if (barCanvas) {
			const labels = parseJsonAttribute(barCanvas, 'data-labels', []);
			const values = parseJsonAttribute(barCanvas, 'data-values', []);

			new window.Chart(barCanvas, {
				type: 'bar',
				data: {
					labels,
					datasets: [
						{
							label: 'Jumlah kapal berlayar',
							backgroundColor: BAR_COLORS,
							data: values,
						},
					],
				},
				options: {
					scales: {
						yAxes: [
							{
								ticks: {
									suggestedMin: 0,
									suggestedMax: 100,
								},
							},
						],
					},
					legend: {
						display: false,
					},
					title: {
						display: true,
						text: 'statistik kapal yang berlayar di tahun 2019.',
					},
				},
			});
		}

		const lineCanvas = document.getElementById('line-chart');
		if (lineCanvas) {
			const series = parseJsonAttribute(lineCanvas, 'data-series', [[], [], []]);

			new window.Chart(lineCanvas, {
				type: 'line',
				data: {
					labels: MONTH_LABELS_ID,
					datasets: DELAY_DATASETS.map((meta, index) => ({
						data: Array.isArray(series[index]) ? series[index] : [],
						label: meta.label,
						borderColor: meta.borderColor,
						fill: false,
					})),
				},
				options: {
					scales: {
						yAxes: [
							{
								ticks: {
									suggestedMin: 0,
									suggestedMax: 30,
								},
							},
						],
					},
					title: {
						display: true,
						text: 'Kasus keterlambatan pada tahun 2019',
					},
				},
			});
		}
	};

	document.addEventListener('DOMContentLoaded', () => {
		initCopyrightYear();
		initTooltips();
		initSelectAllCheckboxes();
		initSingleDelayReasonSelection();
		initAutoOpenModal();
		initDashboardCharts();
		initAutoPrint();
	});
})();
