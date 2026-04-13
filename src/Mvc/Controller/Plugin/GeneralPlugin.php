<?php declare(strict_types=1);

namespace ItemsReview\Mvc\Controller\Plugin;

use Laminas\Mvc\Controller\Plugin\AbstractPlugin;
use ItemsReview\General;

class GeneralPlugin extends AbstractPlugin
{

    use General;

    public function __construct($serviceLocator, $requestedName = Null, ?array $options = null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function __invoke()
    {
        return $this;
    }

}
