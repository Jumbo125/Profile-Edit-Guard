<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.profileeditguard
 *
 * @copyright   (C) 2026 Rottmann
 * @license     GNU Affero General Public License version 3 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Rottmann\Plugin\System\Profileeditguard\Extension\Profileeditguard;

return new class () implements ServiceProviderInterface {
    /**
     * Registers the service provider with a DI container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     */
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $config = (array) PluginHelper::getPlugin('system', 'profileeditguard');

                $plugin = new Profileeditguard(
                    $container->get(DispatcherInterface::class),
                    $config
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
