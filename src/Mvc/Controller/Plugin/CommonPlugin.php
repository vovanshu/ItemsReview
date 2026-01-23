<?php declare(strict_types=1);

namespace ItemsReview\Mvc\Controller\Plugin;

use Laminas\Mvc\Controller\Plugin\AbstractPlugin;
use ItemsReview\Common;

class CommonPlugin extends AbstractPlugin
{

    use Common;

    public function __construct($serviceLocator, $requestedName = Null, array $options = null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function __invoke()
    {
        return $this;
    }

}
