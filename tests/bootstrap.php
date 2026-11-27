<?php

$vendor = getenv('PAGEBUILDER_TEST_VENDOR') ?: __DIR__.'/../vendor';
if (!is_file($vendor.'/autoload.php')) $vendor = __DIR__.'/../../.ibtest/vendor';
$loader = require $vendor.'/autoload.php';
$loader->addPsr4('IlBronza\\PageBuilder\\', __DIR__.'/../src/', true);
$loader->addPsr4('IlBronza\\PageBuilder\\Tests\\', __DIR__.'/', true);
// Reuse an existing host installation when the shared test vendor lacks the
// optional image conversion dependencies; never install into the shared vendor.
if ($mediaVendor = getenv('PAGEBUILDER_MEDIA_VENDOR')) {
    $prefixes = require $mediaVendor.'/composer/autoload_psr4.php';
    foreach (['Spatie\\Image\\', 'Spatie\\ImageOptimizer\\', 'Spatie\\TemporaryDirectory\\'] as $prefix) {
        if (isset($prefixes[$prefix])) $loader->addPsr4($prefix, $prefixes[$prefix]);
    }
}
require __DIR__.'/runtime.php';
