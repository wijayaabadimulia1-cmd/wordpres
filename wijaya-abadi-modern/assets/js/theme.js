(function () {
	'use strict';

	const config = window.wamTheme || {};
	const header = document.querySelector('[data-site-header]');
	const toggle = document.querySelector('[data-nav-toggle]');
	const navigation = document.querySelector('[data-primary-navigation]');

	function updateHeader() {
		if (header) header.classList.toggle('is-scrolled', window.scrollY > 24);
	}
	updateHeader();
	window.addEventListener('scroll', updateHeader, { passive: true });

	if (toggle && header && navigation) {
		toggle.addEventListener('click', function () {
			const expanded = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!expanded));
			header.classList.toggle('menu-open', !expanded);
		});
		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				toggle.setAttribute('aria-expanded', 'false');
				header.classList.remove('menu-open');
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				toggle.setAttribute('aria-expanded', 'false');
				header.classList.remove('menu-open');
			}
		});
	}

	const hero = document.querySelector('[data-hero]');
	if (hero) {
		const slides = Array.from(hero.querySelectorAll('[data-hero-slide]'));
		let active = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
		function showSlide(index) {
			slides[active].classList.remove('is-active');
			slides[active].setAttribute('aria-hidden', 'true');
			active = (index + slides.length) % slides.length;
			slides[active].classList.add('is-active');
			slides[active].setAttribute('aria-hidden', 'false');
		}
		const previous = hero.querySelector('[data-hero-prev]');
		const next = hero.querySelector('[data-hero-next]');
		if (previous && next) {
			previous.addEventListener('click', function () { showSlide(active - 1); });
			next.addEventListener('click', function () { showSlide(active + 1); });
			if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
				window.setInterval(function () {
					if (!document.hidden && !hero.matches(':hover')) showSlide(active + 1);
				}, 7000);
			}
		}
	}

	const gallery = document.querySelector('[data-gallery-viewport]');
	if (gallery) {
		const previous = document.querySelector('[data-gallery-prev]');
		const next = document.querySelector('[data-gallery-next]');
		const distance = function () {
			const item = gallery.querySelector('.gallery-item');
			return item ? item.getBoundingClientRect().width + 14 : gallery.clientWidth;
		};
		if (previous) previous.addEventListener('click', function () { gallery.scrollBy({ left: -distance(), behavior: 'smooth' }); });
		if (next) next.addEventListener('click', function () { gallery.scrollBy({ left: distance(), behavior: 'smooth' }); });
	}

	const catalog = document.querySelector('[data-catalog]');
	const grid = catalog && catalog.querySelector('[data-product-grid]');
	const status = catalog && catalog.querySelector('[data-catalog-status]');
	const categorySelect = catalog && catalog.querySelector('[data-catalog-category]');
	const searchInput = catalog && catalog.querySelector('[data-catalog-search]');
	const sortSelect = catalog && catalog.querySelector('[data-catalog-sort]');
	const promoGrid = document.querySelector('[data-promo-grid]');
	const promoStatus = document.querySelector('[data-promo-status]');
	const simulator = document.querySelector('[data-credit-simulator]');
	const motorSelect = simulator && simulator.querySelector('[data-credit-motor]');
	const dpSelect = simulator && simulator.querySelector('[data-credit-dp]');
	const tenorSelect = simulator && simulator.querySelector('[data-credit-tenor]');
	const result = simulator && simulator.querySelector('[data-credit-result]');
	const creditStatus = simulator && simulator.querySelector('[data-credit-status]');
	const creditSubmit = simulator && simulator.querySelector('button[type="submit"]');
	let motors = [];
	let financingData = null;
	let financingLoaded = false;
	let creditMotorTouched = false;

	function formatPrice(value) {
		return new Intl.NumberFormat(config.locale || 'id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
	}
	function renderPromos(promos) {
		if (!promoGrid) return;
		promoGrid.replaceChildren();
		promos.forEach(function (promo) {
			const card = document.createElement('article');
			card.className = 'promo-card';
			if (promo.image) {
				const imageUrl = safeImageUrl(promo.image);
				if (imageUrl) {
					const imageLink = document.createElement('a');
					imageLink.className = 'promo-image';
					imageLink.href = imageUrl;
					imageLink.target = '_blank';
					imageLink.rel = 'noopener noreferrer';
					const image = document.createElement('img');
					image.src = imageUrl;
					image.alt = promo.title;
					image.loading = 'lazy';
					image.decoding = 'async';
					imageLink.appendChild(image);
					card.appendChild(imageLink);
				}
			}
			const content = document.createElement('div');
			content.className = 'promo-content';
			if (promo.badge) {
				const badge = document.createElement('span');
				badge.className = 'promo-badge';
				badge.textContent = promo.badge;
				content.appendChild(badge);
			}
			if (promo.discountValue) {
				const label = document.createElement('p');
				label.className = 'eyebrow eyebrow--red';
				label.textContent = promo.discountValue;
				content.appendChild(label);
			}
			const heading = document.createElement('h3');
			heading.textContent = promo.title;
			content.appendChild(heading);
			if (promo.description) {
				const description = document.createElement('p');
				description.textContent = promo.description;
				content.appendChild(description);
			}
			if (promo.terms) {
				const terms = document.createElement('p');
				terms.className = 'promo-terms';
				terms.textContent = promo.terms;
				content.appendChild(terms);
			}
			if (config.whatsapp) {
				const message = 'Halo Wijaya Abadi Mulia, saya ingin konsultasi tentang promo "' + promo.title + '". Halaman: ' + window.location.href;
				const link = makeButton(
					config.strings && config.strings.promoConsult || 'Konsultasikan promo ini',
					'button button--primary',
					'https://wa.me/' + encodeURIComponent(config.whatsapp) + '?text=' + encodeURIComponent(message)
				);
				content.appendChild(link);
			}
			card.appendChild(content);
			promoGrid.appendChild(card);
		});
	}
	function safeImageUrl(value) {
		try {
			const url = new URL(value, window.location.href);
			return url.protocol === 'https:' ? url.href : '';
		} catch (_error) {
			return '';
		}
	}
	function readInitialMotors() {
		if (!grid) return [];
		return Array.from(grid.querySelectorAll('[data-motor-json]')).map(function (node) {
			try { return JSON.parse(node.textContent); } catch (_error) { return null; }
		}).filter(Boolean);
	}
	function whatsappHref(motor) {
		if (!config.whatsapp) return '';
		const message = 'Halo Wijaya Abadi Mulia, saya ingin konsultasi tentang ' + motor.name + '. Halaman: ' + window.location.href;
		return 'https://wa.me/' + encodeURIComponent(config.whatsapp) + '?text=' + encodeURIComponent(message);
	}
	function makeButton(label, className, href, onClick) {
		const element = href ? document.createElement('a') : document.createElement('button');
		element.className = className;
		element.textContent = label;
		if (href) {
			element.href = href;
			element.target = '_blank';
			element.rel = 'noopener noreferrer';
		} else {
			element.type = 'button';
			element.addEventListener('click', onClick);
		}
		return element;
	}
	function openDetail(motor) {
		const dialog = document.querySelector('[data-product-dialog]');
		const content = dialog && dialog.querySelector('[data-dialog-content]');
		if (!dialog || !content) return;
		content.replaceChildren();
		const wrapper = document.createElement('div');
		wrapper.className = 'dialog-product';
		const media = document.createElement('div');
		const image = document.createElement('img');
		image.alt = motor.name;
		image.src = safeImageUrl(motor.image || (motor.images && motor.images[0])) || '';
		if (!image.src) image.hidden = true;
		media.appendChild(image);
		const gallery = document.createElement('div');
		gallery.className = 'dialog-gallery';
		(motor.images || []).map(safeImageUrl).filter(Boolean).forEach(function (src) {
			const thumb = document.createElement('img');
			thumb.src = src;
			thumb.alt = motor.name;
			thumb.loading = 'lazy';
			thumb.addEventListener('click', function () { image.src = src; image.hidden = false; });
			gallery.appendChild(thumb);
		});
		media.appendChild(gallery);
		const details = document.createElement('div');
		const heading = document.createElement('h2');
		heading.id = 'product-dialog-title';
		heading.textContent = motor.name;
		const category = document.createElement('p');
		category.textContent = motor.category || 'Honda';
		const price = document.createElement('p');
		price.className = 'product-price';
		price.textContent = formatPrice(Number(motor.numericPrice || motor.price));
		const description = document.createElement('p');
		description.textContent = motor.description || 'Hubungi kami untuk informasi spesifikasi, warna, dan ketersediaan unit.';
		details.append(heading, category, price, description);
		const wa = whatsappHref(motor);
		if (wa) details.appendChild(makeButton('Konsultasi via WhatsApp', 'button button--primary', wa));
		wrapper.append(media, details);
		content.appendChild(wrapper);
		dialog.showModal();
	}
	function renderCards() {
		if (!grid) return;
		const query = (searchInput && searchInput.value || '').trim().toLocaleLowerCase(config.locale || 'id-ID');
		const category = categorySelect && categorySelect.value || '';
		const order = sortSelect && sortSelect.value || '';
		let visible = motors.filter(function (motor) {
			return (!category || motor.category === category) && (!query || motor.name.toLocaleLowerCase(config.locale || 'id-ID').includes(query));
		});
		if (order) visible.sort(function (a, b) { return (Number(a.numericPrice) - Number(b.numericPrice)) * (order === 'desc' ? -1 : 1); });
		grid.replaceChildren();
		if (!visible.length) {
			const empty = document.createElement('p');
			empty.className = 'catalog-empty';
			empty.textContent = config.strings && config.strings.empty || 'Belum ada data motor yang tersedia.';
			grid.appendChild(empty);
		}
		visible.forEach(function (motor) {
			const card = document.createElement('article');
			card.className = 'product-card';
			card.dataset.motorCard = '';
			card.dataset.name = motor.name;
			card.dataset.category = motor.category || '';
			card.dataset.price = String(motor.numericPrice);
			const imageWrap = document.createElement('div');
			imageWrap.className = 'product-image-wrap';
			const imageUrl = safeImageUrl(motor.image || (motor.images && motor.images[0]));
			if (imageUrl) {
				const image = document.createElement('img');
				image.src = imageUrl;
				image.alt = motor.name;
				image.loading = 'lazy';
				image.decoding = 'async';
				imageWrap.appendChild(image);
			} else {
				const placeholder = document.createElement('div');
				placeholder.className = 'product-image-placeholder';
				placeholder.textContent = 'HONDA';
				imageWrap.appendChild(placeholder);
			}
			const tag = document.createElement('span');
			tag.className = 'product-category';
			tag.textContent = motor.category || 'Honda';
			imageWrap.appendChild(tag);
			const info = document.createElement('div');
			info.className = 'product-info';
			const name = document.createElement('h3');
			name.textContent = motor.name;
			const priceLabel = document.createElement('p');
			priceLabel.className = 'product-price-label';
			priceLabel.textContent = 'Harga OTR';
			const price = document.createElement('p');
			price.className = 'product-price';
			price.textContent = formatPrice(Number(motor.numericPrice));
			const actions = document.createElement('div');
			actions.className = 'product-actions';
			actions.appendChild(makeButton('Detail', 'button button--dark', '', function () { openDetail(motor); }));
			const wa = whatsappHref(motor);
			if (wa) actions.appendChild(makeButton('Konsultasi', 'button button--outline-red', wa));
			info.append(name, priceLabel, price, actions);
			card.append(imageWrap, info);
			grid.appendChild(card);
		});
		if (status) status.textContent = visible.length + ' pilihan motor';
		populateCreditOptions();
	}
	function setCategories() {
		if (!categorySelect) return;
		const current = categorySelect.value;
		const categories = Array.from(new Set(motors.map(function (motor) { return motor.category; }).filter(Boolean))).sort();
		categorySelect.replaceChildren(new Option('Semua kategori', ''));
		categories.forEach(function (category) { categorySelect.add(new Option(category, category)); });
		categorySelect.value = categories.includes(current) ? current : '';
	}
	function populateCreditOptions() {
		if (!motorSelect) return;
		let selected = motorSelect.value;
		if (financingLoaded && !creditMotorTouched) {
			const currentMotor = motors.find(function (motor) { return motor.id === selected; });
			const preferred = motors.find(function (motor) { return motor.name.toLocaleLowerCase('id-ID') === 'vario 125 cbs' && getFinancingModel(motor); })
				|| motors.find(getFinancingModel);
			if (!currentMotor || !getFinancingModel(currentMotor)) selected = preferred ? preferred.id : '';
		}
		motorSelect.replaceChildren(new Option('Pilih dari katalog', ''));
		motors.forEach(function (motor) {
			const option = new Option(motor.name + ' — ' + formatPrice(Number(motor.numericPrice)), motor.id);
			option.dataset.name = motor.name;
			option.dataset.price = String(motor.numericPrice);
			motorSelect.add(option);
		});
		motorSelect.value = selected;
		updateCreditControls();
	}

	function normalizeFinancingName(name) {
		return String(name).toLocaleLowerCase('id-ID')
			.replace(/\b(honda|all|new|evo)\b/g, ' ')
			.replace(/[^a-z0-9]/g, '');
	}

	function getFinancingModel(motor) {
		if (!motor || !financingData || !financingData.models) return null;
		const entries = Object.entries(financingData.models);
		const exact = entries.find(function (entry) { return entry[0] === motor.name; });
		if (exact) return exact[1];
		const matches = entries.filter(function (entry) {
			return entry[0].toLocaleLowerCase('id-ID') === motor.name.toLocaleLowerCase('id-ID');
		});
		if (matches.length === 1) return matches[0][1];
		if (matches.length > 1 && matches.every(function (entry) {
			return JSON.stringify(entry[1]) === JSON.stringify(matches[0][1]);
		})) return matches[0][1];
		const normalizedName = normalizeFinancingName(motor.name);
		const normalizedMatches = entries.filter(function (entry) { return normalizeFinancingName(entry[0]) === normalizedName; });
		if (normalizedMatches.length === 1) return normalizedMatches[0][1];
		if (normalizedMatches.length > 1 && normalizedMatches.every(function (entry) {
			return JSON.stringify(entry[1]) === JSON.stringify(normalizedMatches[0][1]);
		})) return normalizedMatches[0][1];
		return null;
	}

	function updateCreditControls() {
		if (!simulator || !motorSelect || !dpSelect || !tenorSelect) return;
		if (result) result.hidden = true;
		const motor = motors.find(function (item) { return item.id === motorSelect.value; });
		const financingModel = getFinancingModel(motor);
		const previousDp = dpSelect.value;
		const previousTenor = tenorSelect.value;
		dpSelect.replaceChildren();
		tenorSelect.replaceChildren();

		if (!motor || !financingModel) {
			dpSelect.add(new Option('Skema DP tidak tersedia', ''));
			tenorSelect.add(new Option('Tenor tidak tersedia', ''));
			dpSelect.disabled = true;
			tenorSelect.disabled = true;
			if (creditStatus) {
				creditStatus.textContent = !financingLoaded
					? config.strings && config.strings.financingLoading || 'Memuat skema pembiayaan…'
					: financingData
						? config.strings && config.strings.financingUnavailable || 'Skema cicilan untuk motor ini belum tersedia.'
						: config.strings && config.strings.financingError || 'Data skema cicilan belum dapat dimuat.';
			}
			if (creditSubmit) creditSubmit.disabled = true;
			return;
		}

		const dpOptions = Object.entries(financingModel.options || {})
			.filter(function (entry) {
				return Number(entry[0]) > 0 && Number(entry[1].downPayment) > 0 && entry[1].installments;
			})
			.sort(function (a, b) { return Number(a[0]) - Number(b[0]); });
		dpSelect.add(new Option('Pilih DP', ''));
		dpOptions.forEach(function (entry) {
			dpSelect.add(new Option(entry[0] + '% — ' + formatPrice(Number(entry[1].downPayment)), entry[0]));
		});
		const defaultDp = dpOptions.some(function (entry) { return entry[0] === '20'; }) ? '20' : (dpOptions[0] ? dpOptions[0][0] : '');
		dpSelect.value = dpOptions.some(function (entry) { return entry[0] === previousDp; }) ? previousDp : defaultDp;
		dpSelect.disabled = dpOptions.length === 0;

		const selectedDp = financingModel.options[dpSelect.value];
		const tenors = Object.keys(selectedDp && selectedDp.installments || {})
			.filter(function (months) { return Number(selectedDp.installments[months]) > 0; })
			.sort(function (a, b) { return Number(a) - Number(b); });
		tenorSelect.add(new Option('Pilih tenor', ''));
		tenors.forEach(function (months) {
			tenorSelect.add(new Option(months + ' bulan', months));
		});
		const defaultTenor = tenors.includes('35') ? '35' : (tenors[0] || '');
		tenorSelect.value = tenors.includes(previousTenor) ? previousTenor : defaultTenor;
		tenorSelect.disabled = tenors.length === 0;
		if (creditStatus) {
			let updated = '';
			if (financingData.updatedAt) {
				const date = new Date(financingData.updatedAt);
				if (!Number.isNaN(date.getTime())) {
					updated = ' Data diperbarui ' + new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(date) + '.';
				}
			}
			creditStatus.textContent = 'Menggunakan paket DP dan cicilan yang tersedia.' + updated;
		}
		if (creditSubmit) creditSubmit.disabled = dpOptions.length === 0 || tenors.length === 0;
	}

	if (grid) {
		motors = readInitialMotors().filter(function (motor) { return motor.name && Number(motor.numericPrice) > 0; });
		setCategories();
		if (searchInput) searchInput.addEventListener('input', renderCards);
		if (categorySelect) categorySelect.addEventListener('change', renderCards);
		if (sortSelect) sortSelect.addEventListener('change', renderCards);
		const closeButton = document.querySelector('[data-dialog-close]');
		const dialog = document.querySelector('[data-product-dialog]');
		if (closeButton && dialog) closeButton.addEventListener('click', function () { dialog.close(); });
		if (dialog) dialog.addEventListener('click', function (event) {
			if (event.target === dialog) dialog.close();
		});
		if (config.apiUrl) {
			fetch(config.apiUrl, { headers: { 'X-WP-Nonce': config.nonce || '' }, credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Catalog request failed');
					return response.json();
				})
				.then(function (data) {
					if (!data || !Array.isArray(data.motors)) throw new Error('Catalog payload is invalid');
					motors = data.motors.filter(function (motor) {
						return motor && typeof motor.name === 'string' && Number.isFinite(Number(motor.numericPrice)) && Number(motor.numericPrice) > 0;
					});
					setCategories();
					renderCards();
					if (data.source === 'wordpress' && status && motors.length) {
						status.textContent = (config.strings && config.strings.fallback || 'Katalog memakai data WordPress.') + ' ' + motors.length + ' motor.';
					}
				})
				.catch(function () {
					if (!motors.length && status) status.textContent = config.strings && config.strings.error || 'Katalog belum dapat dimuat.';
				});
		}
	}

	if (promoGrid && config.promosUrl) {
		fetch(config.promosUrl, { headers: { 'X-WP-Nonce': config.nonce || '' }, credentials: 'same-origin' })
			.then(function (response) {
				if (!response.ok) throw new Error('Promo request failed');
				return response.json();
			})
			.then(function (data) {
				if (!data || !Array.isArray(data.promos)) throw new Error('Promo payload is invalid');
				const promos = data.promos.filter(function (promo) {
					return promo && typeof promo.title === 'string' && promo.title.trim();
				});
				renderPromos(promos);
				if (promoStatus) {
					promoStatus.textContent = promos.length
						? ''
						: config.strings && config.strings.promosEmpty || 'Belum ada promo aktif. Hubungi kami untuk menanyakan informasi terbaru.';
				}
			})
			.catch(function () {
				if (promoStatus) promoStatus.textContent = config.strings && config.strings.promosError || 'Promo belum dapat dimuat. Silakan hubungi kami untuk informasi terbaru.';
			});
	} else if (promoStatus) {
		promoStatus.textContent = config.strings && config.strings.promosError || 'Promo belum dapat dimuat. Silakan hubungi kami untuk informasi terbaru.';
	}

	if (simulator) {
		if (motorSelect) {
			motorSelect.addEventListener('change', function () {
				creditMotorTouched = true;
				updateCreditControls();
			});
		}
		if (dpSelect) dpSelect.addEventListener('change', updateCreditControls);
		if (config.financingUrl) {
			fetch(config.financingUrl, { headers: { 'X-WP-Nonce': config.nonce || '' }, credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Financing request failed');
					return response.json();
				})
				.then(function (data) {
					if (!data || !Array.isArray(data.tenors) || !data.models || typeof data.models !== 'object') {
						throw new Error('Financing payload is invalid');
					}
					financingData = data;
					financingLoaded = true;
					populateCreditOptions();
				})
				.catch(function () {
					financingLoaded = true;
					financingData = null;
					updateCreditControls();
				});
		} else {
			financingLoaded = true;
			updateCreditControls();
		}

		simulator.addEventListener('submit', function (event) {
			event.preventDefault();
			const motor = motors.find(function (item) { return motorSelect && item.id === motorSelect.value; });
			const financingModel = getFinancingModel(motor);
			const downPaymentPercent = dpSelect ? dpSelect.value : '';
			const months = Number(tenorSelect.value);
			const financingOption = financingModel && financingModel.options && financingModel.options[downPaymentPercent];
			const installment = financingOption && financingOption.installments && Number(financingOption.installments[String(months)]);
			if (!motor || !financingModel || !financingOption || !Number.isFinite(installment) || installment <= 0 || !months) {
				result.hidden = false;
				result.textContent = !motor
					? config.strings && config.strings.chooseMotor || 'Pilih motor terlebih dahulu.'
					: !financingOption
						? config.strings && config.strings.chooseDownPayment || 'Pilih DP dari skema pembiayaan yang tersedia.'
						: config.strings && config.strings.chooseTenor || 'Pilih tenor yang tersedia pada skema pembiayaan.';
				return;
			}
			const price = Number(financingModel.price);
			const downPayment = Number(financingOption.downPayment);
			const motorName = motor.name;
			result.replaceChildren();
			const title = document.createElement('h3');
			title.textContent = 'Simulasi skema pembiayaan';
			const rows = [
				['Motor', motorName],
				['Harga pada skema', formatPrice(price)],
				['Uang muka (' + downPaymentPercent + '%)', formatPrice(downPayment)],
				['Tenor', months + ' bulan'],
				['Cicilan per bulan', formatPrice(installment)]
			];
			const list = document.createElement('dl');
			rows.forEach(function (row, index) {
				const label = document.createElement('dt');
				label.textContent = row[0];
				const value = document.createElement('dd');
				value.textContent = row[1];
				if (index === rows.length - 1) value.className = 'estimate-total';
				list.append(label, value);
			});
			result.append(title, list);
			const phone = config.whatsapp;
			if (phone) {
				const message = 'Halo Wijaya Abadi Mulia, saya ingin konsultasi simulasi ' + motorName + '. Harga pada skema: ' + formatPrice(price) + ', DP ' + downPaymentPercent + '% (' + formatPrice(downPayment) + '), tenor: ' + months + ' bulan, cicilan pada paket: ' + formatPrice(installment) + '/bulan. Halaman: ' + window.location.href;
				const link = makeButton('Konsultasikan via WhatsApp', 'button button--primary button--wide', 'https://wa.me/' + encodeURIComponent(phone) + '?text=' + encodeURIComponent(message));
				result.appendChild(link);
			}
			result.hidden = false;
		});
	}

}());
