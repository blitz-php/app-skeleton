<?php

/**
 * This file is part of Blitz PHP framework.
 *
 * (c) 2022 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use BlitzPHP\Initializer\Boot;

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

$_SERVER['ENVIRONMENT'] = 'testing';
defined('ENVIRONMENT') || define('ENVIRONMENT', 'testing');
defined('BLITZ_DEBUG') || define('BLITZ_DEBUG', true);

$rootPath   = realpath(rtrim(getcwd(), '\\/ ')) . DIRECTORY_SEPARATOR;
$pathsFile  = $rootPath . 'app' . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'paths.php';
$paths      = require $pathsFile;
$vendorPath = realpath(rtrim($paths['composer'], '\\/ ')) . DIRECTORY_SEPARATOR;

defined('HOME_PATH')   || define('HOME_PATH', $rootPath);
defined('VENDOR_PATH') || define('VENDOR_PATH', $vendorPath);
defined('WEBROOT')     || define('WEBROOT', $rootPath . 'public' . DIRECTORY_SEPARATOR);
defined('SYST_PATH')   || define('SYST_PATH', realpath(VENDOR_PATH . 'blitz-php/framework/src') . DIRECTORY_SEPARATOR);

require_once VENDOR_PATH . 'autoload.php';

if (! isset($_SERVER['app.baseURL'])) {
    $_SERVER['app.baseURL'] = 'http://localhost/';
}
defined('BASE_URL') || define('BASE_URL', $_SERVER['app.baseURL']);

Boot::test($paths, $pathsFile);

service('routes')->loadRoutes();
