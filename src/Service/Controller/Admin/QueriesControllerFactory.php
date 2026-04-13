<?php
namespace ItemsReview\Service\Controller\Admin;

use Interop\Container\ContainerInterface;
use ItemsReview\Controller\Admin\QueriesController;
use Laminas\ServiceManager\Factory\FactoryInterface;

class QueriesControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new QueriesController($services, $requestedName, $options);
    }
}
