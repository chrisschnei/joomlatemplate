<!DOCTYPE html>
<html lang="de">

<head>
	<jdoc:include type="head" />

<?php
	use Joomla\CMS\Factory;
	$doc = Factory::getDocument();

        // Unset unwanted jQuery JavaScript
        unset($doc->_scripts[$doc->baseurl . '/media/jui/js/jquery.min.js']);
        unset($doc->_scripts[$doc->baseurl . '/media/jui/js/jquery-noconflict.js']);
        unset($doc->_scripts[$doc->baseurl . '/media/jui/js/jquery-migrate.min.js']);
        unset($doc->_scripts[$doc->baseurl . '/media/system/js/caption.js']);
?>

	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/templates/asana24/css/bootstrap.css" type="text/css" />
	<link rel="stylesheet" href="/templates/asana24/css/font-awesome.min.css" type="text/css" />
	<link rel="stylesheet" href="/templates/asana24/css/custom.css" type="text/css" />
	<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="fe55f0cf-7949-40f4-826a-bdc04bbc6b65" data-blockingmode="auto" type="text/javascript"></script>
	<script id="CookieDeclaration" src="https://consent.cookiebot.com/fe55f0cf-7949-40f4-826a-bdc04bbc6b65/cd.js" type="text/javascript" async></script>
</head>

<body>
	<div class="contact-bar">
		<div class="site-shell contact-bar__inner">
			<div class="gruende">
				<jdoc:include type="modules" name="gruende" style="xhtml" />
			</div>
			<a class="contact-bar__phone" href="tel:+4970729279777" aria-label="Asana24 telefonisch erreichen">
				<span aria-hidden="true">&#9742;</span>
				+49 (0) 7072 9279777
			</a>
		</div>
	</div>

	<header class="site-header">
		<div class="site-shell site-header__inner">
			<div class="logo">
				<jdoc:include type="modules" name="logo" style="xhtml" />
			</div>

			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navbar" aria-label="Menü öffnen">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav id="navbar" class="navigation" aria-label="Hauptnavigation">
				<jdoc:include type="modules" name="navigation" style="xhtml" />
			</nav>

			<a class="header-contact" href="/kontakt">
				<span>Persönliche Beratung</span>
				<strong>Kontakt aufnehmen</strong>
			</a>
		</div>
	</header>

	<main class="main-content">
		<div class="hero">
			<jdoc:include type="modules" name="imageslider" style="xhtml" />
		</div>

		<div class="site-shell content-shell">
			<jdoc:include type="component" />
		</div>

		<div class="anruf">
			<jdoc:include type="modules" name="anruf" style="xhtml" />
		</div>

		<div class="site-shell form-shell">
			<jdoc:include type="modules" name="contactformular" style="xhtml" />
			<jdoc:include type="modules" name="fragebogen" style="xhtml" />
		</div>
	</main>

	<footer class="footer">
		<div class="site-shell footerelement">
			<jdoc:include type="modules" name="footer" style="xhtml" />
		</div>
	</footer>

<script>
	(function () {
		const button = document.querySelector('.menu-toggle');
		const navigation = document.getElementById('navbar');

		if (!button || !navigation) return;

		button.addEventListener('click', function () {
			const isOpen = button.getAttribute('aria-expanded') === 'true';
			button.setAttribute('aria-expanded', String(!isOpen));
			navigation.classList.toggle('is-open', !isOpen);
			document.body.classList.toggle('menu-open', !isOpen);
		});

		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				button.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
				document.body.classList.remove('menu-open');
			}
		});
	}());
</script>

</body>

</html>
