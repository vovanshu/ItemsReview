<?php declare(strict_types=1);
/*
 * ItemsReview
 *
 * @copyright Volodimir Shumeyko, 2024
 * @license http://www.cecill.info/licences/Licence_CeCILL_V2.1-en.txt
 *
 */
namespace ItemsReview;

if (!class_exists(\Common\TraitModule::class)) {
    require_once dirname(__DIR__) . '/Common/TraitModule.php';
}

if (!class_exists(\ItemsReview\Common::class)) {
    require_once __DIR__ . '/Common.php';
}

// use Doctrine\ORM\Events;
use Omeka\Module\AbstractModule;
use Omeka\Permissions\Acl;
// use Omeka\Permissions\User;
use Laminas\EventManager\Event;
use Laminas\EventManager\SharedEventManagerInterface;
use Laminas\Mvc\MvcEvent;
// use Laminas\View\Renderer\PhpRenderer;
// use Laminas\Mvc\Controller\AbstractController;
// use Laminas\Permissions\Acl\Assertion\AssertionAggregate;
// use ItemsReview\Controller\Admin\SettingsController;
use Common\TraitModule;
use ItemsReview\Common;

/**
 * ItemsReview
 *
 */
class Module extends AbstractModule
{

    use TraitModule;

    use Common;
    
    const NAMESPACE = __NAMESPACE__;

    // protected $acl;
    // protected $logger;
    // protected $roles;
    // protected $config;
    // protected $settings;
    // protected $common;

    // protected $curentUser = Null;
    // protected $curentUserRole = 'public';

    // public function getConfig()
    // {
    //     return require __DIR__ . '/config/module.config.php';
    // }

    public function onBootstrap(MvcEvent $event): void
    {

        parent::onBootstrap($event);

        // $services = $this->getServiceLocator();
        // $this->acl = $services->get('Omeka\Acl');
        // $this->settings = $services->get('Omeka\Settings');
        // $this->common = $services->get('ItemsReview\Common');
        // $this->config = $services->get('Config')['ItemsReview']['config'];
        $this->addDefAclRules();

    }

    /**
     * Add ACL rules for this module.
     */

    protected function addDefAclRules()
    {

        $this->getAcl()
            ->allow(
                null,
                [
                    Controller\Admin\QueriesController::class,
                    Api\Adapter\QueriesAdapter::class,
                    Entity\Queries::class,
                ],
                ['browse', 'show', 'read', 'search', 'info', 'request', 'request-confirm']
            )
            ->allow(
                null,
                [
                    Controller\Admin\ContractsController::class,
                    Api\Adapter\ContractsAdapter::class,
                    Entity\Contracts::class,
                ],
                ['show', 'read', 'search']
            )
            // ->allow(
            //     Acl::ROLE_SITE_ADMIN,
            //     [
            //         Controller\Admin\QueriesController::class,
            //         Controller\Admin\ContractsController::class,
            //         Controller\Admin\SettingsController::class,
            //     ],
            //     ['search', 'info']
            // )
            ->allow(
                Acl::ROLE_GLOBAL_ADMIN,
                [
                    Controller\Admin\QueriesController::class,
                    Controller\Admin\ContractsController::class,
                    Controller\Admin\SettingsController::class,
                    Api\Adapter\QueriesAdapter::class,
                    Api\Adapter\ContractsAdapter::class,
                    Entity\Queries::class,
                    Entity\Contracts::class,
                ]
            );

    }

    public function attachListeners(SharedEventManagerInterface $sharedEventManager): void
    {

        $sharedEventManager->attach(
            '*',
            'view.layout',
            [$this, 'addAdminResourceHeaders']
        );

        $sharedEventManager->attach(
            'Omeka\Api\Adapter\ItemAdapter',
            'api.hydrate.pre',
            [$this, 'preHydrateItems']
        );

        $sharedEventManager->attach(
            'Omeka\Controller\Admin\Item',
            'view.add.after',
            [$this, 'hidePropertiesInItemForm']
        );

        $sharedEventManager->attach(
            'Omeka\Controller\Admin\Item',
            'view.edit.after',
            [$this, 'hidePropertiesInItemForm']
        );

    }

    public function addAdminResourceHeaders(Event $event): void
    {

        /** @var \Laminas\View\Renderer\PhpRenderer $view */
        $view = $event->getTarget();

        $plugins = $view->getHelperPluginManager();
        $params = $plugins->get('params');
        $action = $params->fromRoute('action');
        $assetUrl = $plugins->get('assetUrl');
        $plugins->get('headLink')->appendStylesheet($assetUrl('css/items-review.css', 'ItemsReview'));
        if (in_array($action, ['add', 'edit'])) {
            $plugins->get('headLink')->appendStylesheet($assetUrl('css/items-review-contract.css', 'ItemsReview'));
            $plugins->get('headScript')->appendFile($assetUrl('js/items-review.js', 'ItemsReview'), 'text/javascript', ['defer' => 'defer']);
        }

    }

    public function preHydrateItems(Event $event)
    {

        $routeMatch = $this->getServiceLocator()->get('Application')->getMvcEvent()->getRouteMatch();
        if(!empty($routeMatch) && is_object($routeMatch) && method_exists($routeMatch, 'getParam')){
            if($routeMatch->getParam('__ADMIN__') && $routeMatch->getParam('action') && ($routeMatch->getParam('action') == 'add' || $routeMatch->getParam('action') == 'edit')){
                if($this->getSets('savedatecreated') || $this->getSets('savedateupdated') || $this->getSets('savedateavailable')){
                
                    $itemID = $routeMatch->getParam('id');
                    if(!empty($itemID)){
                        $response = $this->getApiManager()->read('items', $itemID);
                        if(!empty($response)){
                            $item = $response->getContent();
                        }
                    }

                    $request = $event->getParam('request');
                    $data = $request->getContent();

                    // $entity = $event->getParam('entity');
                    // $request = $event->getParam('request');
                    // $params = $request->getContent();

                    // $this->getSets('savedatecreated')
                    // $this->getSets('savedateupdated')
                    // $this->getSets('savedateavailable')
                    // $this->getSets('savedatesubmitted')
                    // $this->getSets('savedateaccepted')

                    if($routeMatch->getParam('action') == 'add' && !empty($prop = $this->getSets('savedatecreated'))){
                        $data = $this->prepProperty($data, $prop, date('Y-m-d H:i:s'));
                    }

                    if($routeMatch->getParam('action') == 'edit' && !empty($prop = $this->getSets('savedateupdated'))){
                        $data = $this->prepProperty($data, $prop, date('Y-m-d H:i:s'));
                    }

                    $setAvailable = False;
                    if(!empty($item)){
                        $isPublic = 0;
                        if($item->isPublic()){
                            $isPublic = 1;
                        }
                        if(isset($data['o:is_public']) && $isPublic != $data['o:is_public'] && $data['o:is_public'] == 1){
                            $setAvailable = True;
                        }
                    }else{
                        if(isset($data['o:is_public']) && $data['o:is_public'] == 1){
                            $setAvailable = True;
                        }
                    }
                    if($setAvailable){
                        if($this->getSets('savedateavailable')){
                            $propAvailable = $this->getSets('savedateavailable');
                            $data = $this->prepProperty($data, $propAvailable, date('Y-m-d H:i:s'));
                        }
                        // $status = 'approved_item';
                        // $send_message = $this->getConf('response_type', $status);
                        // $this->sendNoticeMailContributor($item, $send_message, $send_message);
                    }
                    if(!empty($data['send_to_review']) && $this->getSets('savedatesubmitted')){
                        $data = $this->prepProperty($data, $this->getSets('savedatesubmitted'), date('Y-m-d H:i:s'));
                    }

                    // echo '<pre>';
                    // print_r(($data));
                    // print_r(get_class_methods($item));
                    // print_r(get_class_methods($routeMatch));
                    // print_r($routeMatch->getParams());
                    // echo var_export($item->isPublic());
                    // echo '</pre>';

                    $request->setContent($data);

                    // exit;

                }
            }
        }

    }

    private function checkRequestParams($params)
    {

        $ignored = ['sort_by_default', 'sort_order_default', 'sort_by', 'sort_order', 'page']; 
        if(!empty($params)){
            foreach($params as $k => $v){
                if(in_array($k, $ignored)){
                    unset($params[$k]);
                }
            }
            if(count($params) > 0){
                return False;
            }
        }
        return True;

    }

    public function hidePropertiesInItemForm(Event $event): void
    {

        if(!empty($hidingprop = $this->getSets('propertyofcontracts'))){
            $s = '<style>';
            $s .= '[data-property-term="'.$hidingprop.'"]{display: none;}';
            $s .= '</style>';
            // echo $s;
        }

    }


}
