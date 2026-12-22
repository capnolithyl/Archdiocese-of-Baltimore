(() => {
	const start = () => {
		const mobile = window.matchMedia('(width < 62rem)');
		for (const root of document.querySelectorAll('[data-sidebar-dropdown]')) {
			const toggle = root.querySelector('[data-sidebar-toggle]');
			const panel = root.querySelector('[data-sidebar-panel]');
			if (!toggle || !panel) continue;
			const setOpen = (open, focus = false) => {
				root.toggleAttribute('data-sidebar-open', open);
				toggle.setAttribute('aria-expanded', String(open));
				if (!open && focus && mobile.matches) toggle.focus();
			};
			root.setAttribute('data-sidebar-ready', '');
			setOpen(false);
			toggle.addEventListener('click', () => setOpen(!root.hasAttribute('data-sidebar-open')));
			root.addEventListener('keydown', event => {
				if (event.key === 'Escape' && mobile.matches && root.hasAttribute('data-sidebar-open')) {
					event.preventDefault();
					setOpen(false, true);
				}
			});
			document.addEventListener('pointerdown', event => {
				if (mobile.matches && !root.contains(event.target) && root.hasAttribute('data-sidebar-open')) setOpen(false, panel.contains(document.activeElement));
			});
			mobile.addEventListener('change', () => setOpen(false, panel.contains(document.activeElement)));
		}
	};
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
	else start();
})();
