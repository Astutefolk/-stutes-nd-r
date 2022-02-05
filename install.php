<?php
#!/usr/bin/env php
require_once __DIR__ . '/composer.phar';

$installer = new \Composer\Installer();
$installer->setUpdate(true);
$installer->setVerbose(true);
$installer->setOptimizeAutoloader(true);
$installer->setDevMode(false);

$installer->run();
