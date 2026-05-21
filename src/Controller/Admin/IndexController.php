<?php
namespace ItemsReview\Controller\Admin;

use Laminas\View\Model\ViewModel;
use Laminas\Mvc\Controller\AbstractActionController;
use ItemsReview\TraitGeneral;

class IndexController extends \Omeka\Controller\Admin\IndexController
{

    use TraitGeneral;

    public function __construct($serviceLocator = Null)
    {
        $this->setServiceLocator($serviceLocator);
        // parent::__construct();
    }
    
    public function browseAction()
    {

        $sitesResponse = $this->api()->search('sites');
        $itemsResponse = $this->api()->search('items', ['limit' => 0]);
        $itemSetsResponse = $this->api()->search('item_sets', ['limit' => 0]);
        $vocabulariesResponse = $this->api()->search('vocabularies', ['limit' => 0]);
        $resourceTemplatesResponse = $this->api()->search('resource_templates', ['limit' => 0]);
        
        $myItemCount = 0;
        if($this->roleIsContributor()){
            $myItemsResponse = $this->api()->search('items', ['owner_id' => $this->getCurrentUserID()]);
            $myItemCount = $myItemsResponse->getTotalResults();
        }

        $allowedItemSetsCount = $itemSetsResponse->getTotalResults();
        if($this->getServiceLocator()->has('RolesManager')){
            $RolesManager = $this->getServiceLocator()->get('RolesManager');
            $allowed = $RolesManager->getCurrentRoleOps('o:allowed_item_sets');
            if(!empty($allowed) && is_array($allowed)){
                $allowedItemSetsResponse = $this->api()->search('item_sets', ['id' => join(',', $allowed)]);
                $allowedItemSetsCount = $allowedItemSetsResponse->getTotalResults();
            }
        }

        $view = new ViewModel;
        $view->setVariable('sites', $sitesResponse->getContent());
        $view->setVariable('itemCount', $itemsResponse->getTotalResults());
        $view->setVariable('myItemCount', $myItemCount);
        $view->setVariable('itemSetCount', $itemSetsResponse->getTotalResults());
        $view->setVariable('allowedItemSetsCount', $allowedItemSetsCount);
        $view->setVariable('vocabularyCount', $vocabulariesResponse->getTotalResults());
        $view->setVariable('resourceTemplateCount', $resourceTemplatesResponse->getTotalResults());
        $view->setTemplate('omeka/admin/index/browse');
        return $view;
    }
}
