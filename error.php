<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

$app = Factory::getApplication();
$document = $app->getDocument();
$wa = $document->getWebAssetManager();
$wa->getRegistry()->addTemplateRegistryFile($app->getTemplate(), $app->getClientId());
$wa->useStyle('template.asana24.custom');
$document->setMetaData('viewport', 'width=device-width, initial-scale=1');

$code = (int) $this->error->getCode();

if ($code > 0 && !headers_sent()) {
	header('X-Robots-Tag: noindex', true);
	http_response_code($code >= 400 ? $code : 500);
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
	<jdoc:include type="metas" />
	<jdoc:include type="styles" />
	<jdoc:include type="scripts" />
</head>
<body>
	<main class="site-shell content-shell">
		<h1><?php echo htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8'); ?> <?php echo htmlspecialchars((string) $this->error->getMessage(), ENT_QUOTES, 'UTF-8'); ?></h1>
		<p><?php echo Text::_('TPL_ASANA24_ERROR_DESCRIPTION'); ?></p>
		<p><a class="btn" href="<?php echo htmlspecialchars(Uri::root(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo Text::_('TPL_ASANA24_GO_HOME'); ?></a></p>
	</main>
</body>
</html>
