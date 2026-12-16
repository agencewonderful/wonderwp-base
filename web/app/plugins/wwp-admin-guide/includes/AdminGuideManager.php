<?php

namespace WonderWp\Plugin\AdminGuide;

use WonderWp\Plugin\AdminGuide\Service\AdminGuideActivator;
use WonderWp\Component\PluginSkeleton\AbstractPluginManager;
use WonderWp\Component\DependencyInjection\Container;
use WonderWp\Component\Service\ServiceInterface;


/**
 * The manager is the file that registers everything your plugin is going to use / need.
 * It's the most important file for your plugin, the one that bootstraps everything.
 * The manager registers itself with the DI container, so you can retrieve it somewhere else and use its config / controllers / services
 * @see http://wonderwp.net/Creating_a_plugin/Plugin_architecture/Plugin_Manager
 */
class AdminGuideManager extends AbstractPluginManager
{
    /**
     * Registers config, controllers, services etc usable by the plugin components
     *
     * @param Container $container
     *
     * @return $this
     */
    public function register(Container $container)
    {
        parent::register($container);

        // Register Config
        $this->setConfig('path.root', plugin_dir_path(dirname(__FILE__)));
        $this->setConfig('path.base', dirname(dirname(plugin_basename(__FILE__))));
        $this->setConfig('path.url', plugin_dir_url(dirname(__FILE__)));
        $this->setConfig('textDomain', WWP_ADMINGUIDE_TEXTDOMAIN);
        $this->setConfig('plugin.capability', $this->getConfig('plugin.capability', 'edit_posts'));

        // Register Controllers
        

        // Register Services
        
        $this->addService(ServiceInterface::ACTIVATOR_NAME, function () {
            //  Activator service
            return new AdminGuideActivator($this->getVersion());
        });


        return $this;
    }
}
