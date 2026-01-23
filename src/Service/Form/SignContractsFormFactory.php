<?php
namespace ItemsReview\Service\Form;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Interop\Container\ContainerInterface;
use ItemsReview\Form\SignContractsForm;

class SignContractsFormFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, array $options = null)
    {
        return new SignContractsForm($services);
    }
}
