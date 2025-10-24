<?php

/*
Plugin Name: MP Elementor Extender
Plugin URI: https://www.multiprojekt.pl/
Description: Plugin for extra Elementor Widgets.
Version: 1.0.0
Author: [MultiProjekt] <a href="mailto:pcieslak@multiprojekt.pl">Patryk Cieślak</a>
License: GPLv2 or later
Text Domain: mp-elementor-extender
Domain Path: /languages
* Elementor tested up to: 3.16.4
* Elementor Pro tested up to: 3.16.2
*/

use App\MP\ElementorExtenderPlugin;

if (!defined('ABSPATH')) {
    die;
}

require_once __DIR__ . '/vendor/autoload.php';

ElementorExtenderPlugin::instance();
