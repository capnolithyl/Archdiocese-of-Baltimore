(() => {
	const init = () => document.querySelectorAll('[data-balt-share]').forEach(root => {
		if (root.dataset.ready) return;
		root.dataset.ready = 'true';
		const status = root.querySelector('[data-share-status]');
		const manual = root.querySelector('[data-share-manual]');
		let timer;
		root.querySelectorAll('[data-share-action="copy"]').forEach(button => {
			button.hidden = false;
			button.classList.remove('hidden');
			button.addEventListener('click', async () => {
				clearTimeout(timer);
				status.textContent = '';
				try {
					await navigator.clipboard.writeText(root.dataset.url);
					manual.hidden = true;
					status.textContent = root.dataset.copied;
					timer = setTimeout(() => { status.textContent = ''; }, 2500);
				} catch {
					manual.hidden = false;
					status.textContent = root.dataset.manual;
					manual.focus();
					manual.select();
				}
			});
		});
		manual.addEventListener('blur', () => {
			manual.hidden = true;
			status.textContent = '';
		});
	});
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
