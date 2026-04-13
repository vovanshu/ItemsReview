<?php
namespace ItemsReview\Service\Controller\Admin;

use Interop\Container\ContainerInterface;
use ItemsReview\Controller\Admin\ContractsController;
use Laminas\ServiceManager\Factory\FactoryInterface;

class ContractsControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new ContractsController($services);
    }
}
