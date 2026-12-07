// Mobile menu button. Without this script the menu simply stays open (CSS hides it only once `has-js` is set).
document.querySelectorAll('.meridian-header').forEach((header) => {
	const toggle = header.querySelector('.meridian-nav-toggle');
	if (!toggle) return;
	header.classList.add('has-js');
	const set = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		header.classList.toggle('is-open', open);
	};
	toggle.addEventListener('click', () => set(toggle.getAttribute('aria-expanded') !== 'true'));
	header.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			set(false);
			toggle.focus();
		}
	});
});
