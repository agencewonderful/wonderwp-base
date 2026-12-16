<?php

define('WWP_PLUGIN_ADMINGUIDE_NAME', 'wwp-admin-guide');
define('WWP_PLUGIN_ADMINGUIDE_VERSION', '1.0.0');
define('WWP_ADMINGUIDE_TEXTDOMAIN', 'wwp-admin-guide');
if (!defined('WWP_PLUGIN_ADMINGUIDE_MANAGER')) {
    define('WWP_PLUGIN_ADMINGUIDE_MANAGER',WonderWp\Plugin\AdminGuide\AdminGuideManager::class);
}
