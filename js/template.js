(() => {
	'use strict';

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initializeMenu, { once: true });
	} else {
		initializeMenu();
	}

	function initializeMenu() {
		const button = document.querySelector('.menu-toggle');
		const navigation = document.getElementById('navbar');

		if (!button || !navigation) {
			return;
		}

		const setMenuOpen = (isOpen) => {
			button.setAttribute('aria-expanded', String(isOpen));
			navigation.classList.toggle('is-open', isOpen);
			document.body.classList.toggle('menu-open', isOpen);

			button.setAttribute('aria-label', isOpen ? button.dataset.closeLabel : button.dataset.openLabel);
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
	}
})();
