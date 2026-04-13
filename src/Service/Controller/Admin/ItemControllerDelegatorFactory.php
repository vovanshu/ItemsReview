<?php
namespace ItemsReview\Service\Controller\Admin;

use Interop\Container\ContainerInterface;
use ItemsReview\Controller\Admin\ItemControllerDelegator;
// use Laminas\ServiceManager\Factory\FactoryInterface;
use Laminas\ServiceManager\Factory\DelegatorFactoryInterface;

class ItemControllerDelegatorFactory implements DelegatorFactoryInterface
{
    public function __invoke(ContainerInterface $services, $name, callable $callback, ?array $options = null)
    {
        return new ItemControllerDelegator($services, $callback, $options);
    }
}
