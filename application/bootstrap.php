<?php

$siteRoot = realpath(dirname(__FILE__) . '/../');
set_include_path(get_include_path() . PATH_SEPARATOR .
	getenv('PEAR_PATH') . PATH_SEPARATOR .
	getenv('STONEWORK_PATH') . PATH_SEPARATOR .
	$siteRoot . '/application' . PATH_SEPARATOR .
	$siteRoot . '/application/models');

// Include Stonework Commons
require_once 'Stonework/Commons.php';
require_once 'Stonework/Logger.php';

// Auto Loader
function __autoload($className) {
	global $siteRoot;
	// Replace underscores with path separator
	$fileName = str_replace('_', DIRECTORY_SEPARATOR, $className) . '.php';
	Stonework_Logger::instance($siteRoot . '/log/development.log')->debug("Auto loading class: $className ($fileName)");
	try {
		require_once $fileName;
	} catch (Exception $e) {
		Stonework_Logger::instance($siteRoot . '/log/development.log')->fatal("Class not found: $className ($fileName)");
	}
}

// Set up include path
Stonework_Mvc_Settings::instance()->fileSystem = new Stonework_IO_FileSystem();
Stonework_Mvc_Settings::instance()->siteRoot = $siteRoot;
Stonework_Mvc_Settings::instance()->configPath = '/configuration/config.php';
Stonework_Mvc_Settings::instance()->routePath = '/configuration/routes.php';
Stonework_Mvc_Settings::instance()->controllerPath = 'controllers/';
Stonework_Mvc_Settings::instance()->layoutPath = '/application/layouts/';
Stonework_Mvc_Settings::instance()->defaultLayout = 'default';
Stonework_Mvc_Settings::instance()->viewPath = '/application/views/';
Stonework_Mvc_Settings::instance()->helperPath = 'helpers/';
Stonework_Mvc_Settings::instance()->partialPath = '/application/partials/';
Stonework_Mvc_Settings::instance()->assetPath = '/public/assets/';

unset($sitePath);