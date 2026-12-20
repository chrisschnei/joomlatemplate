<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

$app = Factory::getApplication();
$document = $app->getDocument();
$wa = $document->getWebAssetManager();

$wa->getRegistry()->addTemplateRegistryFile($app->getTemplate(), $app->getClientId());

$wa->useStyle('template.asana24.fontawesome')
	->useStyle('template.asana24.custom')
	->useScript('template.asana24.template');

$document->setMetaData('viewport', 'width=device-width, initial-scale=1');
$document->setMetaData('theme-color', '#21409a');

$phone = trim((string) $this->params->get('phone', '+49 (0) 7072 9279777'));
$phoneHref = trim((string) $this->params->get('phone_href', '+4970729279777'));
$contactUrl = trim((string) $this->params->get('contact_url', '/kontakt'));
$cookiebotId = trim((string) $this->params->get('cookiebot_id', ''));
$cookiebotDomainGroup = trim((string) $this->params->get('cookiebot_domain_group', ''));

if ($cookiebotId !== '') {
	$document->addCustomTag(
		'<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js"'
		. ' data-cbid="' . htmlspecialchars($cookiebotId, ENT_QUOTES, 'UTF-8') . '"'
		. ' data-blockingmode="auto" type="text/javascript"></script>'
	);

	if ($cookiebotDomainGroup !== '') {
		$document->addCustomTag(
			'<script id="CookieDeclaration" src="https://consent.cookiebot.com/'
			. htmlspecialchars($cookiebotDomainGroup, ENT_QUOTES, 'UTF-8')
			. '/cd.js" type="text/javascript" async></script>'
		);
	}
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
	<jdoc:include type="head" />
</head>

<body>
	<a class="skip-link" href="#main-content"><?php echo Text::_('TPL_ASANA24_SKIP_TO_CONTENT'); ?></a>
	<div class="contact-bar">
		<div class="site-shell contact-bar__inner">
			<div class="gruende">
				<jdoc:include type="modules" name="gruende" style="xhtml" />
			</div>
			<a class="contact-bar__email" href="mailto:info@asana24.de">
				<span aria-hidden="true">&#9993;</span>
				info@asana24.de
			</a>
			<a class="contact-bar__phone" href="tel:<?php echo htmlspecialchars($phoneHref, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('TPL_ASANA24_CALL_US'), ENT_QUOTES, 'UTF-8'); ?>">
				<span aria-hidden="true">&#9742;</span>
				<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>
			</a>
		</div>
	</div>

	<header class="site-header">
		<div class="site-shell site-header__inner">
			<div class="logo">
				<jdoc:include type="modules" name="logo" style="xhtml" />
			</div>

			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navbar" aria-label="<?php echo Text::_('TPL_ASANA24_OPEN_MENU'); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav id="navbar" class="navigation" aria-label="<?php echo Text::_('TPL_ASANA24_MAIN_NAVIGATION'); ?>">
				<jdoc:include type="modules" name="navigation" style="xhtml" />
			</nav>

			<a class="header-contact" href="<?php echo htmlspecialchars($contactUrl, ENT_QUOTES, 'UTF-8'); ?>">
				<span><?php echo Text::_('TPL_ASANA24_PERSONAL_CONSULTATION'); ?></span>
				<strong><?php echo Text::_('TPL_ASANA24_CONTACT_US'); ?></strong>
			</a>
		</div>
	</header>

	<main id="main-content" class="main-content" tabindex="-1">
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
		// Mobile menu handler - inline to ensure it always works
		document.addEventListener('DOMContentLoaded', function() {
			const button = document.querySelector('.menu-toggle');
			const navigation = document.getElementById('navbar');

			if (!button || !navigation) {
				return;
			}

			const setMenuOpen = (isOpen) => {
				button.setAttribute('aria-expanded', String(isOpen));
				navigation.classList.toggle('is-open', isOpen);
				document.body.classList.toggle('menu-open', isOpen);
			};

			button.addEventListener('click', (e) => {
				e.preventDefault();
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
		});
	</script>
</body>
</html>
