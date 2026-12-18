(() => {
	'use strict';

	const button = document.querySelector('.menu-toggle');
	const navigation = document.getElementById('navbar');

	if (!button || !navigation) {
		return;
	}

	const setMenuOpen = (isOpen) => {
		button.setAttribute('aria-expanded', String(isOpen));
		navigation.classList.toggle('is-open', isOpen);
		document.body.classList.toggle('menu-open', isOpen);

		const openLabel = document.documentElement.lang === 'de'
			? 'Menü schließen'
			: 'Close menu';
		const closedLabel = document.documentElement.lang === 'de'
			? 'Menü öffnen'
			: 'Open menu';

		button.setAttribute('aria-label', isOpen ? openLabel : closedLabel);
	};

	button.addEventListener('click', () => {
		setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
	});

	navigation.addEventListener('click', (event) => {
		if (event.target.closest('a')) {
			setMenuOpen(false);
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
			setMenuOpen(false);
			button.focus();
		}
	});

	window.addEventListener('resize', () => {
		if (window.matchMedia('(min-width: 821px)').matches) {
			setMenuOpen(false);
		}
	});
})();
