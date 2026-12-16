// Shared directory drill-down and optional policy search, without changing URLs.
(() => {
	const normalize = (s) => s.normalize('NFKD').replace(/\p{M}/gu, '').toLowerCase().trim();
	function initNav(root, control, input, empty, status) {
		const list = root.querySelector('[data-policy-nav-root]');
		const panels = Array.from(root.querySelectorAll('[data-policy-nav-panel]'));
		const buttons = Array.from(root.querySelectorAll('[data-policy-open]'));
		const items = Array.from(root.querySelectorAll('[data-policy-item]'));
		const matches = (text, terms) => terms.every(term => normalize(text).includes(term));
		let active = panels.some(panel => panel.dataset.policyNavPanel === root.dataset.policyActive) ? root.dataset.policyActive : '';
		function render(animate = false, backwards = false) {
			const terms = normalize(input?.value ?? '').split(/\s+/).filter(Boolean);
			const searching = terms.length > 0;
			list.hidden = !searching && !!active;
			for (const button of buttons) {
				button.closest('[data-policy-folder-trigger]').hidden = searching;
				button.setAttribute('aria-expanded', String(!searching && button.dataset.policyOpen === active));
			}
			for (const item of list.querySelectorAll('[data-policy-item]')) item.hidden = !matches(item.textContent, terms);
			for (const panel of panels) {
				const label = panel.querySelector('[data-policy-folder-label]');
				const children = Array.from(panel.querySelectorAll('[data-policy-item]'));
				const folderMatch = matches(label.textContent, terms);
				for (const item of children) item.hidden = !(folderMatch || matches(item.textContent, terms));
				panel.hidden = searching ? !children.some(item => !item.hidden) : panel.dataset.policyNavPanel !== active;
				panel.querySelector('[data-policy-back]').hidden = searching;
			}
			const count = items.filter(item => !item.hidden && !item.closest('[data-policy-nav-panel]')?.hidden && !item.closest('[data-policy-nav-root]')?.hidden).length;
			empty.hidden = searching ? count > 0 : items.length > 0;
			if (status) status.textContent = searching ? status.dataset.countTemplate.replace('%1$s', String(count)).replace('%2$s', String(items.length)) : '';
			if (animate && !searching) {
				const target = active ? panels.find(panel => panel.dataset.policyNavPanel === active) : list;
				if (target?.animate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
					const direction = backwards ? -1 : 1;
					// Clip the moving panel to its original viewport without clipping
					// the active document's desktop arrow after the animation.
					const initialClip = backwards ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)';
					target.animate([
						{transform: `translateX(${direction * 100}%)`, clipPath: initialClip},
						{transform: 'translateX(0)', clipPath: 'inset(0 0 0 0)'}
					], {duration: 240, easing: 'ease-out'});
				}
			}
		}
		for (const button of buttons) button.addEventListener('click', () => {
			active = button.dataset.policyOpen;
			render(true);
			panels.find(panel => panel.dataset.policyNavPanel === active)?.querySelector('[data-policy-back]').focus();
		});
		for (const panel of panels) panel.querySelector('[data-policy-back]').addEventListener('click', () => {
			const previous = active;
			active = '';
			render(true, true);
			buttons.find(button => button.dataset.policyOpen === previous)?.focus();
		});
		input?.addEventListener('input', () => render());
		if (control) control.hidden = false;
		render();
		root.dataset.policyNavReady = 'true';
	}
	function init(root) {
		const control = root.querySelector('[data-policy-search]');
		const input = control?.querySelector('input');
		const empty = root.querySelector('[data-policy-empty]');
		const status = root.querySelector('[data-policy-status]');
		if (!empty) return;
		if (root.hasAttribute('data-policy-nav')) { initNav(root, control, input, empty, status); return; }
		if (!input || !status) return;
		const items = Array.from(root.querySelectorAll('[data-policy-item]'), item => ({ item, text: normalize(item.textContent) }));
		const groups = Array.from(root.querySelectorAll('[data-policy-group]'));
		function update() {
			const terms = normalize(input.value).split(/\s+/).filter(Boolean);
			
			for (const {item, text} of items) {
				const match = terms.every(term => text.includes(term));
				item.hidden = !match;
			}
			for (const group of groups) {
				const parent = group.querySelector('h2 [data-policy-item]');
				const children = Array.from(group.querySelectorAll('li[data-policy-item]'));
				// Keep group context for matching children, or show its children when its heading matches.
				const label = group.querySelector('[data-policy-folder-label]');
				const parentMatch = (parent && !parent.hidden) || (label && terms.every(term => normalize(label.textContent).includes(term)));
				if (parentMatch) for (const child of children) child.hidden = false;
				const visible = parentMatch || children.some(child => !child.hidden);
				group.hidden = !visible;
				if (parent && visible) parent.hidden = false;
			}
			const count = items.filter(({item}) => !item.hidden && !item.closest('[data-policy-group]')?.hidden).length;
			empty.hidden = count > 0;
			status.textContent = terms.length ? status.dataset.countTemplate.replace('%1$s', String(count)).replace('%2$s', String(items.length)) : '';
		}
		input.addEventListener('input', update);
		control.hidden = false;
		update();
	}
	const start = () => document.querySelectorAll('[data-policy-filter]').forEach(init);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once:true});
	else start();
})();
