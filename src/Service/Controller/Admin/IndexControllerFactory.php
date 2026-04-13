<?php
namespace ItemsReview\Service\Controller\Admin;

use Interop\Container\ContainerInterface;
use ItemsReview\Controller\Admin\IndexController;
use Laminas\ServiceManager\Factory\FactoryInterface;

class IndexControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new IndexController($services);
    }
}
