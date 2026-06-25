<?php declare(strict_types=1);
namespace ItemsReview\Controller\Admin;

use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\JsonModel;
use Laminas\View\Model\ViewModel;
use Laminas\ModuleManager\ModuleManager;
use Laminas\Form\Form;
use Laminas\View\Renderer\PhpRenderer;
use Omeka\Form\ConfirmForm;
// use Omeka\Form\ResourceForm;
// use Omeka\Form\ResourceBatchUpdateForm;
use Omeka\Stdlib\Message;
// use Omeka\Form\ModuleStateChangeForm;
use Omeka\Module\Exception\ModuleCannotInstallException;
// use Omeka\Module\Manager as OmekaModuleManager;
use Omeka\Mvc\Exception;
// use Omeka\Stdlib\RdfImporter;
use ItemsReview\Form\ContractsForm;
use ItemsReview\Form\SignContractsForm;
use ItemsReview\TraitGeneral;

class ContractsController extends AbstractActionController
{

    use TraitGeneral;

    /**
     * @var PhpRenderer
     */
    // protected $viewRenderer;

    /**
     * @var ModuleManager
     */
    // protected $modules;

    /**
     * @var OmekaModuleManager
     */
    // protected $omekaModules;

    // public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    // {
    //     $this->setServiceLocator($serviceLocator);
    // }
    
    public function __construct($serviceLocator)
    {
        $this->setServiceLocator($serviceLocator);
        // parent::__construct();
    }

    public function browseAction()
    {

        $this->setBrowseDefaults('name', 'asc');
        $response = $this->api()->search('contracts', $this->params()->fromQuery());
        $this->paginator($response->getTotalResults(), $this->params()->fromQuery('page'));
        $contracts = $response->getContent();
        return new ViewModel([
            'contracts' => $contracts
        ]);
    }

    protected function getEntity()
    {

        $id = $this->params('id');
        if ($id) {
            $entity = $this->api()->read('contracts', $id)->getContent();
            if(!empty($entity)){
                return $entity;
            }
        }
        return Null;

    }

    public function showAction()
    {

        $contract = $this->getEntity();
        return new ViewModel([
            'resource' => $contract,
        ]);

    }

    public function showDetailsAction()
    {

        $contract = $this->getEntity();
        $view = new ViewModel([
            'resource' => $contract,
        ]);
        return $view->setTerminal(true);

    }

    public function addAction()
    {

        $form = $this->getForm(ContractsForm::class);
        $view = new ViewModel;
        $form->setAttribute('action', $this->url()->fromRoute(null, [], true));
        $form->setAttribute('enctype', 'multipart/form-data');
        $form->setAttribute('id', 'add-contract');
        if ($this->getRequest()->isPost()) {
            $data = $this->params()->fromPost();
            $form->setData($data);
            if ($form->isValid()) {
                $data['content'] = $data['contract_content'];
                if(!empty($data['required_inputs'])){
                    $data['data']['required_inputs'] = json_decode($data['required_inputs']);
                }
                $response = $this->api($form)->create('contracts', $data);
                if ($response) {
                    $message = new Message(
                        'Contract successfully created.' // @translate
                    );
                    $this->messenger()->addSuccess($message);
                    return $this->redirect()->toRoute('admin/item-review/default', ['controller' => 'contracts', 'action' => 'edit', 'id' => $response->getContent()->id()]);
                }
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }
        $view->setVariable('form', $form);
        return $view;

    }


    public function editAction()
    {

        $entity = $this->getEntity();
        $data = $entity->jsonSerialize();
        $data['contract_content'] = $data['content'];
        if(!empty($data['data']['required_inputs'])){
            $data['required_inputs'] = json_encode($data['data']['required_inputs'], JSON_UNESCAPED_UNICODE);
        }
        $form = $this->getForm(ContractsForm::class);
        $form->setAttribute('action', $this->url()->fromRoute(null, [], true));
        $form->setAttribute('enctype', 'multipart/form-data');
        $form->setAttribute('id', 'update-contracts');
        $form->populateValues($data);

        $view = new ViewModel;
        $view->setVariable('form', $form);
        $view->setVariable('data', $data);
        $view->setVariable('resource', $entity);
        if ($this->getRequest()->isPost()) {
            $data = $this->params()->fromPost();
            $form->setData($data);
            if($form->isValid()){
                $data['content'] = $data['contract_content'];
                if(!empty($data['required_inputs'])){
                    $data['data']['required_inputs'] = json_decode($data['required_inputs']);
                }
                $response = $this->api($form)->update('contracts', $entity->id(), $data);
                if ($response) {
                    $message = new Message(
                        'Contract successfully update.', // @translate
                    );
                    $this->messenger()->addSuccess($message);
                    return $this->redirect()->refresh();
                }
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }
        return $view;

    }

    public function deleteAction()
    {
        if ($this->getRequest()->isPost()) {
            $form = $this->getForm(ConfirmForm::class);
            $form->setData($this->getRequest()->getPost());
            if ($form->isValid()) {
                $entity = $this->getEntity();
                $response = $this->api($form)->delete('contracts', $entity->id());
                if ($response) {
                    $this->messenger()->addSuccess('Contract successfully deleted.'); // @translate
                }
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }
        return $this->redirect()->toRoute('admin/item-review/default', ['controller' => 'contracts', 'action' => 'browse']);
    }

    public function deleteConfirmAction()
    {

        $entity = $this->getEntity();
        // $countUsers = $this->viewHelpers()->get('countUsersByRole');
        // $countUsersVal = $countUsers($entity->name());
        // $allowDelete = True;
        // if($entity->created() && $countUsersVal > 0){
            // $allowDelete = False;
        // }
        $view = new ViewModel([
            'resource' => $entity,
            'resourceLabel' => 'Contract', // @translate
            'partialPath' => 'items-review/admin/contracts/show-details',
        ]);
        return $view
            ->setTemplate('items-review/admin/contracts/delete-confirm-details')
            ->setTerminal(true);
    }


    public function signContractsAction()
    {
        
        if (!$this->getRequest()->isPost()) {
            return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse'], true);
        }
        $result = [];
        $data = [];
        $returnQuery = $this->params()->fromQuery();
        $resourceIds = $this->params()->fromPost('resource_ids', []);
        if (!$resourceIds) {
            $this->messenger()->addError('You must select at least one item to batch edit.'); // @translate
            return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse'], ['query' => $returnQuery], true);
        }

        $form = $this->getForm(SignContractsForm::class);
        if ($this->params()->fromPost('sign_contracts')) {
            $data = $this->params()->fromPost();
            $form->setData($data);
            if ($form->isValid()) {
                if($data['doinjob'] == 'yes'){
                    $result = $this->signContractsInJob($data);
                }else{
                    $result = $this->doSignContracts($data);
                }
            } else {
                // Must set the value of these elements to a string because
                // their POST returns an array, which would result in an error.
                // $form->get('set_value_visibility')->setValue('');
                // $form->get('value')->setValue('');
                $this->messenger()->addFormErrors($form);
            }
        }

        $resources = [];
        foreach ($resourceIds as $resourceId) {
            $resources[] = $this->api()->read('items', $resourceId)->getContent();
        }

        $view = new ViewModel;
        $view->setTemplate('items-review/admin/contracts/sign-contracts');
        $view->setVariable('form', $form);
        $view->setVariable('resources', $resources);
        $view->setVariable('query', []);
        $view->setVariable('count', null);
        $view->setVariable('data', $data);
        $view->setVariable('result', $result);
        return $view;
    }

    public function signContractsAllAction()
    {
        
        if (!$this->getRequest()->isPost()) {
            return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse'], true);
        }

        $returnQuery = $this->params()->fromQuery();
        $result = [];
        $data = [];
        $form = $this->getForm(SignContractsForm::class);
        if ($this->params()->fromPost('sign_contracts')) {
            $data = $this->params()->fromPost();
            $form->setData($data);
            if ($form->isValid()) {
                if($data['doinjob'] == 'yes'){
                    $result = $this->signContractsInJob($data);
                }else{
                    $result = $this->doSignContracts($data);
                }
            } else {
                // Must set the value of these elements to a string because
                // their POST returns an array, which would result in an error.
                // $form->get('set_value_visibility')->setValue('');
                // $form->get('value')->setValue('');
                $this->messenger()->addFormErrors($form);
            }
        }

        $resources = $this->api()->search('items', $returnQuery)->getContent();

        $view = new ViewModel;
        $view->setTemplate('items-review/admin/contracts/sign-contracts');
        $view->setVariable('form', $form);
        $view->setVariable('resources', $resources);
        $view->setVariable('query', []);
        $view->setVariable('count', null);
        $view->setVariable('data', $data);
        $view->setVariable('result', $result);
        return $view;
    }

    public function signContractsInJob($data)
    {

        unset($data['csrf'], $data['sign_contracts']);
        $result = [];
        $jobdata = [];
        $count_items = count($data['resource_ids']);

        $job = 0;
        if($count_items > $data['itemsbyjob']){
            $i = 1;
            $a = 1;
            foreach ($data['resource_ids'] as $Id) {
                if($a <= $count_items){
                    if(!isset($jobdata[$job])){
                        $jobdata[$job] = $data;
                        $jobdata[$job]['resource_ids'] = [];
                    }
                    $jobdata[$job]['resource_ids'][] = $Id;                    
                    if($i == $data['itemsbyjob']){
                        $job++;
                        $i = 1;
                    }else{
                        $i++;
                    }
                }
                $a++;
            }
        }else{
            $jobdata[$job] = $data;
        }

        if(!empty($jobdata)){
            $result['doinjob'] = $count_items;
            $result['countjob'] = count($jobdata);
            $result['jobdata'] = $jobdata;
        
            foreach($jobdata as $v){
                $params = [
                    'process' => 'DoSignContracts',
                    'data' => $v
                ];
                $this->jobDispatcher()->dispatch(\ItemsReview\Job\DoSignContracts::class, $params);
            }
        }else{
            $result['signing']['noupdate'] = $data['resource_ids'];
        }


        return $result;

    }

}
