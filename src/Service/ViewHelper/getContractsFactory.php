<?php declare(strict_types=1);

namespace ItemsReview\Service\ViewHelper;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use ItemsReview\View\Helper\getContracts;

class getContractsFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new getContracts($services, $requestedName, $options);
    }
}
