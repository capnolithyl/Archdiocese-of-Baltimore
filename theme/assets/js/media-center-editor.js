/* Visual template preview, outside the serialized Gutenberg block tree. */
(() => {
	const config = window.baltMediaEditor;
	if (!config || !window.wp?.data || !window.baltMediaCenterInit) return;

	wp.domReady(() => {
		let mounted = null;
		let frame = null;
		let frameObserver = null;
		let queued = false;
		let imageId = null;
		const select = () => wp.data.select('core/editor');
		const field = (name, fallback) => {
			const input = document.querySelector('.acf-field[data-name="' + name + '"] input:not([type="hidden"])');
			return input ? input.value.trim() : fallback;
		};
		const remove = () => {
			if (!mounted) return;
			mounted.cleanup?.();
			mounted.hero.remove();
			mounted.hub.remove();
			mounted = null;
			imageId = null;
		};
		const schedule = () => {
			if (queued) return;
			queued = true;
			requestAnimationFrame(() => { queued = false; sync(); });
		};
		const canvas = () => {
			const next = document.querySelector('iframe[name="editor-canvas"], iframe.block-editor-iframe__iframe');
			if (frame !== next) {
				frame?.removeEventListener('load', schedule);
				frameObserver?.disconnect();
				frameObserver = null;
				frame = next;
				frame?.addEventListener('load', schedule);
			}
			const doc = frame ? frame.contentDocument : document;
			if (!doc) return null;
			if (frame && frameObserver?.document !== doc && doc.body) {
				frameObserver?.disconnect();
				frameObserver = new MutationObserver(schedule);
				frameObserver.document = doc;
				frameObserver.observe(doc.body, {childList:true, subtree:true});
			}
			const list = doc.querySelector('.block-editor-block-list__layout.is-root-container');
			return list ? {doc, list} : null;
		};
		function sync() {
			const store = select();
			if (!store || store.getCurrentPostType() !== 'page') { remove(); return; }
			const template = store.getEditedPostAttribute('template') ?? config.savedTemplate;
			if (template !== config.template) { remove(); return; }
			const target = canvas();
			if (!target) { if (mounted && !mounted.hub.isConnected) remove(); return; }
			const {doc, list} = target;
			if (!mounted || mounted.list !== list || !mounted.hero.isConnected || !mounted.hub.isConnected) {
				remove();
				const hero = doc.createElement('div');
				hero.className = 'not-prose balt-media-editor-hero';
				hero.setAttribute('contenteditable','false');
				hero.innerHTML = config.hero;
				const hub = doc.createElement('div');
				hub.className = 'not-prose balt-media-editor-preview';
				hub.setAttribute('contenteditable','false');
				hub.dataset.mediaHub = '';
				hub.dataset.mediaPreview = '';
				hub.dataset.mediaEndpoint = config.endpoint;
				hub.dataset.mediaUpdated = config.updated;
				hub.innerHTML = config.body;
				// A click on a preview document must not navigate the editor canvas.
				hub.addEventListener('click', event => {
					const anchor = event.target.closest('a[href]');
					if (anchor && !anchor.hasAttribute('data-media-clear')) {
						anchor.target = '_blank';
						anchor.rel = 'noopener noreferrer';
					}
				});
				list.before(hero);
				list.after(hub);
				mounted = {list, hero, hub, cleanup:window.baltMediaCenterInit(hub)};
			}
			const header = mounted.hero.querySelector('.balt-interior-hero');
			const title = header.querySelector('.balt-interior-hero__title');
			const eyebrow = header.querySelector('.balt-interior-hero__eyebrow');
			const editedTitle = store.getEditedPostAttribute('title');
			const nextTitle = field('balt_interior_title',config.title) || (typeof editedTitle === 'string' ? editedTitle : editedTitle?.raw) || config.defaultEyebrow;
			const nextEyebrow = field('balt_interior_eyebrow',config.eyebrow) || config.defaultEyebrow;
			if (title.textContent !== nextTitle) title.textContent = nextTitle;
			if (eyebrow && eyebrow.textContent !== nextEyebrow) eyebrow.textContent = nextEyebrow;

			const id = Number(store.getEditedPostAttribute('featured_media')) || 0;
			const media = id ? wp.data.select('core').getMedia(id) : null;
			const src = media?.source_url || '';
			let img = header.querySelector('.balt-interior-hero__image');
			// A new media selection resolves asynchronously through core-data.
			if (imageId !== id || (src && img?.getAttribute('src') !== src) || (!src && img)) {
				imageId = id;
				if (src) {
					if (!img) {
						img = doc.createElement('img');
						img.className = 'balt-interior-hero__image absolute inset-0 -z-[2] m-0! size-full max-w-none object-cover object-center';
						img.alt = '';
						header.prepend(img);
					}
					if (img.getAttribute('src') !== src) img.src = src;
				} else img?.remove();
				header.classList.toggle('balt-interior-hero--image', !!src);
				header.classList.toggle('balt-interior-hero--title', !src);
				for (const name of ['min-h-[300px]','md:min-h-[340px]']) header.classList.toggle(name, !!src);
				for (const name of ['min-h-[190px]','md:min-h-[230px]']) header.classList.toggle(name, !src);
			}
		}

		wp.data.subscribe(schedule);
		document.addEventListener('input', schedule);
		document.addEventListener('change', schedule);
		new MutationObserver(schedule).observe(document.body, {childList:true, subtree:true});
		schedule();
	});
})();
