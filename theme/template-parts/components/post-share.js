(() => {
	const init = () => document.querySelectorAll('[data-balt-share]').forEach(root => {
		if (root.dataset.ready) return;
		root.dataset.ready = 'true';
		const status = root.querySelector('[data-share-status]');
		const manual = root.querySelector('[data-share-manual]');
		const copy = async (instagram) => {
			try {
				await navigator.clipboard.writeText(root.dataset.url);
				manual.hidden = true;
				status.textContent = instagram ? root.dataset.instagram : root.dataset.copied;
			} catch {
				manual.hidden = false;
				manual.focus();
				manual.select();
				status.textContent = root.dataset.manual;
			}
		};
		root.querySelectorAll('[data-share-action]').forEach(button => {
			button.hidden = false;
			button.classList.remove('hidden');
			button.addEventListener('click', async () => {
				const instagram = button.dataset.shareAction === 'instagram';
				status.textContent = '';
				if (instagram && navigator.share) {
					try {
						await navigator.share({title: root.dataset.title, url: root.dataset.url});
						return;
					} catch (error) {
						if (error.name === 'AbortError') return;
					}
				}
				await copy(instagram);
			});
		});
	});
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
