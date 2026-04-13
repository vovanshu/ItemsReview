<?php
namespace ItemsReview\Service\Controller\Admin;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use ItemsReview\Controller\Admin\SettingsController;

class SettingsControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new SettingsController($services, $requestedName, $options);
    }
}
