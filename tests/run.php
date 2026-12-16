<?php

use Composer\InstalledVersions;

require dirname(__DIR__) . '/vendor/autoload.php';

$directory = dirname(__DIR__);
$version = InstalledVersions::getVersion('phpunit/phpunit');
$configuration = str_starts_with($version, '9.') ? 'phpunit-9.xml.dist' : 'phpunit.xml.dist';
$arguments = array_slice($argv, 1);
$command = [PHP_BINARY, "$directory/vendor/bin/phpunit", '--configuration', "$directory/$configuration", ...$arguments];

passthru(implode(' ', array_map('escapeshellarg', $command)), $status);
exit($status);
