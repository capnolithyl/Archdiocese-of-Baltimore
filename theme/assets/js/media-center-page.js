(() => {
	const init = root => {
		if (root.dataset.mediaInitialized) return;
		root.dataset.mediaInitialized = 'true';
		const preview = root.hasAttribute?.('data-media-preview') || false;
		const doc = root.ownerDocument || document;
		const view = doc.defaultView || window;
		const form = root.querySelector('[data-media-form]');
		const results = root.querySelector('[data-media-results]');
		const status = root.querySelector('[data-media-status]');
		const error = root.querySelector('[data-media-error]');
		if (!results) return;
		const clear = form?.querySelector('[data-media-clear]');
		const apply = form?.querySelector('[data-media-apply]');
		const boxes = Array.from(form?.querySelectorAll('input[type="checkbox"]') || []);
		const selected = () => boxes.filter(box => box.checked).map(box => box.value);
		let request;
		let observers = [];
		const initSliders = () => {
			observers.forEach(observer => observer.disconnect());
			observers = [];
			for (const slider of results.querySelectorAll('[data-media-slider]')) {
				const track = slider.querySelector('[data-media-track]');
				const prev = slider.querySelector('[data-media-step="prev"]');
				const next = slider.querySelector('[data-media-step="next"]');
				const update = () => {
					const max = track.scrollWidth - track.clientWidth;
					const offset = Math.abs(track.scrollLeft);
					prev.hidden = offset <= 2;
					next.hidden = max - offset <= 2;
				};
				const move = direction => {
					const card = track.firstElementChild;
					if (!card) return;
					const gap = parseFloat((view.getComputedStyle ? view.getComputedStyle(track) : getComputedStyle(track)).columnGap) || 0;
					const step = card.getBoundingClientRect().width + gap;
					const rtl = (view.getComputedStyle ? view.getComputedStyle(track) : getComputedStyle(track)).direction === 'rtl' ? -1 : 1;
					track.scrollBy({left: direction * rtl * step, behavior: (view.matchMedia ? view.matchMedia('(prefers-reduced-motion: reduce)') : matchMedia('(prefers-reduced-motion: reduce)')).matches ? 'instant' : 'smooth'});
				};
				prev.addEventListener('click', () => move(-1));
				next.addEventListener('click', () => move(1));
				track.addEventListener('scroll', update, {passive:true});
				const Observer = view.ResizeObserver || (typeof ResizeObserver !== 'undefined' ? ResizeObserver : null);
				if (Observer) {
					const observer = new Observer(update);
					observer.observe(track);
					observers.push(observer);
				}
				update();
			}
		};
		if (!form) { initSliders(); return; }
		const syncClear = () => clear.setAttribute('aria-disabled', String(!selected().length));
		const readURL = () => {
			const params = new URL(location.href).searchParams;
			const values = [...params.getAll('media[]'), ...params.getAll('media'), ...params.getAll('type')].flatMap(value => value.split(','));
			for (const box of boxes) box.checked = values.includes(box.value);
		};
		const updateURL = values => {
			const url = new URL(location.href);
			for (const key of ['media[]','media','type']) url.searchParams.delete(key);
			if (values.length) url.searchParams.set('media', values.join(','));
			if (url.href !== location.href) history.pushState(null, '', url);
		};
		async function refresh(push = true) {
			request?.abort();
			const controller = new AbortController();
			request = controller;
			const values = selected();
			syncClear();
			error.hidden = true;
			apply.hidden = true;
			results.setAttribute('aria-busy', 'true');
			const url = new URL(root.dataset.mediaEndpoint, location.href);
			if (values.length) url.searchParams.set('media', values.join(','));
			try {
				const response = await fetch(url, {signal:controller.signal, headers:{Accept:'application/json'}, credentials:'same-origin'});
				if (!response.ok) throw new Error('Request failed');
				const data = await response.json();
				if (controller.signal.aborted || request !== controller) return;
				if (typeof data.html !== 'string') throw new Error('Invalid response');
				const focused = results.contains(doc.activeElement);
				results.innerHTML = data.html;
				initSliders();
				if (focused) { results.tabIndex = -1; results.focus(); }
				if (push && !preview) updateURL(values);
				status.textContent = root.dataset.mediaUpdated || 'Media results updated.';
			} catch (failure) {
				if (controller.signal.aborted || request !== controller) return;
				error.hidden = false;
				apply.hidden = false;
				status.textContent = error.textContent;
			} finally {
				if (request === controller) results.removeAttribute('aria-busy');
			}
		}
		for (const box of boxes) box.addEventListener('change', () => refresh());
		form.addEventListener('submit', event => {
			if (!preview && !apply.hidden) return; // standard GET fallback after an error
			event.preventDefault();
			refresh();
		});
		clear.addEventListener('click', event => {
			event.preventDefault();
			if (!selected().length && error.hidden) return;
			for (const box of boxes) box.checked = false;
			refresh();
		});
		const onPop = () => { readURL(); refresh(false); };
		if (!preview) window.addEventListener('popstate', onPop);
		apply.hidden = true;
		syncClear();
		initSliders();
		if (preview) refresh(false);
		return () => {
			request?.abort();
			observers.forEach(observer => observer.disconnect());
			if (!preview) window.removeEventListener('popstate', onPop);
		};
	};
	window.baltMediaCenterInit = init;
	const start = () => document.querySelectorAll('[data-media-hub], [data-news-hub], [data-staff-hub]').forEach(init);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
	else start();
})();
