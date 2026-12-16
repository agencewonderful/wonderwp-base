<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @wordpress-plugin
 * 
 * Plugin Name: wwp Admin Guide
 * Plugin URI: https://github.com/agencewonderful/wwp-admin-guide
 * Description: Guide d'administration pour les contributeurs WonderWP
 * Version: 0.0.1
 * Author: Wonderful
 * Author URI: https://wonderful.fr
 * Text Domain: wwp-admin-guide
 * Domain Path: /languages
 */

use WonderWp\Component\PluginSkeleton\Service\ActivatorInterface;
use WonderWp\Component\PluginSkeleton\Service\DeactivatorInterface;
use WonderWp\Component\DependencyInjection\Container;
use WonderWp\Component\PluginSkeleton\ManagerInterface;
use WonderWp\Component\PluginSkeleton\Exception\ServiceNotFoundException;
use WonderWp\Component\Service\ServiceInterface;
use WonderWp\Plugin\AdminGuide\AdminGuideManager;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

include __DIR__.'/wwp-admin-guide-constants.php';

/**
 * Register activation hook
 * The code that runs during plugin activation.
 */
register_activation_hook(__FILE__, function () {
    try {
        /** @var ActivatorInterface $activator */
        $activator = Container::getInstance()->offsetGet(WWP_PLUGIN_ADMINGUIDE_NAME . '.Manager')->getService(ServiceInterface::ACTIVATOR_NAME);
        $activator->activate();
    } catch (ServiceNotFoundException $e) {
        //This plugin hasn't registered an activator
    }
});

/**
 * Register deactivation hook
 * The code that runs during plugin deactivation.
 */
/*register_deactivation_hook(__FILE__, function () {
    try {
        /** @var DeactivatorInterface $deactivator *//*
        $deactivator = Container::getInstance()->offsetExists(WWP_PLUGIN_ADMINGUIDE_NAME . '.Manager') ? Container::getInstance()->offsetGet(WWP_PLUGIN_ADMINGUIDE_NAME . '.Manager')->getService(ServiceInterface::DEACTIVATOR_NAME) : null;
        $deactivator->deactivate();
    } catch (ServiceNotFoundException $e) {
        //This plugin hasn't registered a deactivator
    }
});*/

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 * This class is called the manager
 * Instanciate here because it handles autoloading
 */
$plugin = WWP_PLUGIN_ADMINGUIDE_MANAGER;
$plugin = new $plugin(WWP_PLUGIN_ADMINGUIDE_NAME, WWP_PLUGIN_ADMINGUIDE_VERSION);

if (!$plugin instanceof ManagerInterface) {
    throw new \BadMethodCallException(sprintf('Invalid manager class for %s plugin : %s', WWP_PLUGIN_ADMINGUIDE_NAME, WWP_PLUGIN_ADMINGUIDE_MANAGER));
}

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
$plugin->run();
