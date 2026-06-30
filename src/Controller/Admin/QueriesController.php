<?php declare(strict_types=1);

namespace ItemsReview\Controller\Admin;

// use RolesManager\Form\RoleAddForm;
// use RolesManager\Form\RoleModForm;
// use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
// use Laminas\View\Model\JsonModel;
use Laminas\View\Model\ViewModel;
use Omeka\Form\ConfirmForm;
// use Omeka\Form\ResourceForm;
// use Omeka\Form\ResourceBatchUpdateForm;
// use Omeka\Stdlib\Message;

// use Omeka\Form\ModuleStateChangeForm;
// use Omeka\Module\Exception\ModuleCannotInstallException;
// use Omeka\Module\Manager as OmekaModuleManager;
// use Laminas\ModuleManager\ModuleManager;
// use Omeka\Mvc\Exception;
// use Laminas\Form\Form;
// use Laminas\View\Renderer\PhpRenderer;
// use Omeka\Stdlib\RdfImporter;
use ItemsReview\TraitGeneral;
// use Laminas\Mail\Exception\ExceptionInterface as MailException;

class QueriesController extends AbstractActionController
{

    use TraitGeneral;

    public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function browseAction()
    {

        $this->setBrowseDefaults('name', 'asc');
        $response = $this->api()->search('queries', $this->params()->fromQuery());
        $this->paginator($response->getTotalResults(), $this->params()->fromQuery('page'));
        $queries = $response->getContent();
        return new ViewModel([
            'queries' => $queries
        ]);

    }

    public function sendMessageAction()
    {

        $post = $this->getRequest()->getPost();
        if ($post) {
            $response = $this->api()->read('items', $post['item_id']);
            $item = $response->getContent();
            $subject = $this->getConf('tpl_subject_msg_sentto_contributor');
            $subject = $this->translate($subject);
            $owner = $this->getUser($item->owner()->id());
            $this->sendMail($owner['email'], $subject, $post['message'], $item, $this->getStrConf('tpl_str_msg_sentto_contributor'));
            $sucmsg = $this->translate('Sent Message'); // @translate
            $this->messenger()->addSuccess($sucmsg.': '. $subject);
            return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse', 'resource' => 'Omeka\Controller\Admin\Item'], true);
        }

    }

    public function requestAction()
    {

        $request = $this->getRequest()->getPost();
        if ($request) {
            $response = $this->api()->read('items', $request['item_id']);
            $item = $response->getContent();
            $subject = $this->getConf('request_type', $request->request_type);
            if(!$subject){
                $subject = $this->getConf('action_type', $request->request_type);
            }
            $subject = $message = $this->translate($subject);
            if(!empty($request['request_message'])){
                $message .= ': '.$request['request_message'];
            }
            if($request->request_type == 'message'){
                $this->sendNoticeMailContributor($item, $subject, $message);
                $sucmsg = $this->translate('Message sent'); // @translate
            }else{
                $this->putQuerie($request->request_type, $item, $message);
                $this->setStatus($request->request_type, $item, $message);
                if($request->request_type == 'review'){
                    $this->setItemValue($request['item_id'], $this->getSets('items_review_save_date_submitted'), date('Y-m-d H:i:s'));
                }
                $this->sendNoticeMailReviewers($item, $subject, $message);
                $sucmsg = $this->translate('Sent Request'); // @translate
            }
            $this->messenger()->addSuccess($sucmsg.': '. $subject);
            return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse', 'resource' => 'Omeka\Controller\Admin\Item'], true);
        }

    }

    public function sendMessageConfirmAction()
    {

        $linkTitle = (bool) $this->params()->fromQuery('link-title', true);
        $response = $this->api()->read('items', $this->params('id'));
        $item = $response->getContent();
        $status = $this->getStatus($item);
        $values = $item->valueRepresentation();
        $form = $this->messageForm($item);
        $view = new ViewModel;
        $view->setTerminal(true);
        $view->setTemplate('items-review/admin/queries/send-message');
        $view->setVariable('form', $form);
        $view->setVariable('resource', $item);
        $view->setVariable('item', $item);
        $view->setVariable('partialPath', 'omeka/admin/item/show-details');
        $view->setVariable('linkTitle', $linkTitle);
        $view->setVariable('values', json_encode($values));
        return $view;

    }

    public function requestConfirmAction()
    {

        $linkTitle = (bool) $this->params()->fromQuery('link-title', true);
        $response = $this->api()->read('items', $this->params('id'));
        $item = $response->getContent();
        $status = $this->getStatus($item);
        $values = $item->valueRepresentation();
        $form = $this->requestForm($item);
        $form->setAttribute('action', $this->url()->fromRoute('admin/item-review/default', ['controller' => 'queries', 'action' => 'request']));
        $view = new ViewModel;
        $view->setTerminal(true);
        if(in_array($status, ['onreview'])){
            $view->setTemplate('items-review/admin/queries/onreview');
        }else{
            $view->setTemplate('items-review/admin/queries/request-confirm');
            $view->setVariable('form', $form);
        }
        $view->setVariable('resource', $item);
        $view->setVariable('item', $item);
        $view->setVariable('partialPath', 'omeka/admin/item/show-details');
        $view->setVariable('linkTitle', $linkTitle);
        $view->setVariable('values', json_encode($values));
        return $view;

    }

    public function requestDetailsAction()
    {

        $linkTitle = (bool) $this->params()->fromQuery('link-title', true);
        $response = $this->api()->read('queries', $this->params('id'));
        $request = $response->getContent();
        $request_item = $this->api()->read('items', $request->item_id());
        $item = $request_item->getContent();
        $values = $item->valueRepresentation();
        $view = new ViewModel;
        $view->setTerminal(true);
        $view->setTemplate('omeka/admin/item/show-details');
        $view->setVariable('linkTitle', $linkTitle);
        $view->setVariable('resource', $item);
        $view->setVariable('values', json_encode($values));
        return $view;

    }

    public function sendRequestAction()
    {

        $linkTitle = (bool) $this->params()->fromQuery('link-title', true);
        // $requestname = $this->params('request');
        $response = $this->api()->read('items', $this->params('id'));
        $item = $response->getContent();
        $values = $item->valueRepresentation();

        // $form = $this->getForm(ConfirmForm::class);
        
        // $form->setButtonLabel('Send Request'); // @translate
        // $form->setAttribute('id', 'request-confirm');

        $form = $this->requestForm($item);
        $form->setAttribute('action', $this->url()->fromRoute('admin/item-review/default', ['controller' => 'queries', 'action' => 'request']));
        $view = new ViewModel;
        // $view->setTerminal(true);
        $view->setTemplate('items-review/admin/queries/send-request');
        $view->setVariable('form', $form);
        $view->setVariable('resource', $item);
        $view->setVariable('partialPath', 'omeka/admin/item/show-details');
        $view->setVariable('linkTitle', $linkTitle);
        // $view->setVariable('item', $item);
        $view->setVariable('values', json_encode($values));
        return $view;

    }

    private function messageForm($item)
    {

        $form = $this->getForm(ConfirmForm::class);
        $form->setAttribute('action', $this->url()->fromRoute('admin/item-review', ['action' => 'send-message']));
        $form->setAttribute('id', 'send-message-confirm');

        $form
            ->add([
                'name' => 'item_id',
                'type' => 'hidden',
                'attributes' => [
                    'value' => $item->id()
                ],
            ]);
        $form
            ->add([
                'name' => 'message',
                'type' => 'textarea',
                'options' => [
                    'label' => 'Message', // @translate
                    '' // ''
                ],
                'attributes' => [
                    'id' => 'message',
                    'required' => true,
                    'rows' => 5,
                    'maxlength' => 1000,
                    'data-placeholder' => 'Enter reason…', // @translate
                    'value' => Null
                ],
            ]);
        $form
            ->add([
                'type' => 'submit',
                'name' => 'submit',
                'attributes' => [
                    'value' => 'Send', // @translate
                    // '' // ''
                ],
            ]);
        return $form;

    }

    private function requestForm($item)
    {


        // $rc = [];
        $types = $this->getConf('request_type');
        // if($this->roleIsReviewer()){
        // }
        if($this->roleIsContributor()){
            unset($types['rereview']);
        }
        if(!empty($item)){
            if($item->isPublic()){
                if($this->roleIsReviewer()){
                    unset($types['review']);
                    unset($types['edit']);
                }
                if($this->roleIsContributor()){
                    unset($types['review']);
                }
            }else{
                if($this->roleIsReviewer()){
                    unset($types['edit']);
                    unset($types['rereview']);
                }
                if($this->roleIsContributor()){
                    unset($types['edit']);
                    unset($types['delete']);
                    unset($types['correct']);

                    if(!$this->checkRequeredContracts($item)){
                        unset($types['review']);
                    }
                }
            }
        }


        if(!empty($types)){
            $requestname = $this->params('request');
            $form = $this->getForm(ConfirmForm::class);
            $form->setAttribute('action', $this->url()->fromRoute('admin/item-review', ['action' => 'request']));
            // $form->setButtonLabel('Send Request'); // @translate
            $form->setAttribute('id', 'request-confirm');

            $form
                ->add([
                    'name' => 'item_id',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $item->id()
                    ],
                ]);
            $form
                ->add([
                    'name' => 'request_type',
                    'type' => 'select',
                    'options' => [
                        'label' => 'Request for', // @translate
                        'value_options' => $types,
                        'use_hidden_element' => true,
                    ],
                    'attributes' => [
                        'id' => 'request_type',
                        'required' => true,
                        'class' => 'chosen-select',
                        'data-placeholder' => 'Select reason…', // @translate
                        'value' => $requestname ? $requestname : Null
                    ],
                ]);
            $form
                ->add([
                    'name' => 'request_message',
                    'type' => 'textarea',
                    'options' => [
                        'label' => 'Message (as needed)', // @translate
                        '' // ''
                    ],
                    'attributes' => [
                        'id' => 'request_message',
                        'required' => false,
                        'rows' => 5,
                        'maxlength' => 1000,
                        'data-placeholder' => 'Enter reason…', // @translate
                        'value' => Null
                    ],
                ]);
            $form
                ->add([
                    'type' => 'submit',
                    'name' => 'submit',
                    'attributes' => [
                        'value' => 'Confirm', // @translate
                        // '' // ''
                    ],
                ]);
            return $form;
        }
        return Null;

    }

    public function takeReviewAction()
    {
        return $this->responsesDialog('take_review', 'onreview');
    }

    public function clarificationAction()
    {
        return $this->responsesDialog('clarification', 'clarification');
    }

    public function takeEditAction()
    {
       return $this->responsesDialog('take_edit', 'onedit');
    }

    public function releaseReviewAction()
    {
        return $this->responsesDialog('release_review', 'released_review');
    }

    public function sendRevisionAction()
    {
        return $this->responsesDialog('send_revision', 'sent_revision');
    }

    public function approveItemAction()
    {
        return $this->responsesDialog('approve_item', 'approved_item');
    }

    public function rejectActionsAction()
    {

        $querie = $this->api()->read('queries', $this->params('id'));
        $qc = $querie->getContent();
        return $this->responsesDialog('reject_'.$qc->status(), 'rejected_'.$qc->status());

    }

    public function approveActionsAction()
    {

        $querie = $this->api()->read('queries', $this->params('id'));
        $qc = $querie->getContent();
        return $this->responsesDialog('approve_'.$qc->status(), 'approved_'.$qc->status());

    }

    public function rejectItemAction()
    {
        return $this->responsesDialog('reject_item', 'rejected_item');
    }

    private function responsesDialog($type, $status)
    {

        $linkTitle = (bool) $this->params()->fromQuery('link-title', true);
        $response = $this->api()->read('queries', $this->params('id'));
        if(!empty($response)){
            $request = $response->getContent();
            $request_item = $this->api()->read('items', $request->item_id());
            if(!empty($request_item)){
                $item = $request_item->getContent();
                $values = $item->valueRepresentation();
                $requester_is_owner = True;
                if($request->user_id() !== $item->owner()->id()){
                    $requester_is_owner = False;    
                }
                $requester = $this->getUser($request->user_id())['name'];
                $msg = $this->getConf('action_type', $type);
                if(!$msg){
                    $msg = $this->getConf('response_type', $type);
                }
                if(!empty($msg) && is_string($msg)){
                    $msg = $this->translate($msg);
                }

                $responsename = $this->params('response');
                $form = $this->getForm(ConfirmForm::class);
                $form->setAttribute('action', $this->url()->fromRoute('admin/item-review/default', ['controller' => 'queries', 'action' => 'response']));
                $form->setAttribute('id', 'response-confirm');

                $form
                ->add([
                    'name' => 'query_id',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $this->params('id')
                    ],
                ])
                ->add([
                    'name' => 'status',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $request->status()
                    ],
                ])
                ->add([
                    'name' => 'item_id',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $item->id()
                    ],
                ])
                ->add([
                    'name' => 'response_type',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $type
                    ],
                ])
                ->add([
                    'name' => 'response_status',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $status
                    ],
                ])
                ->add([
                    'name' => 'response_title',
                    'type' => 'hidden',
                    'attributes' => [
                        'value' => $msg
                    ],
                ])
                ->add([
                    'name' => 'response_message',
                    'type' => 'textarea',
                    'options' => [
                        'element_group' => 'general',
                      'label' => 'Message (as needed)', // @translate
                    ],
                    'attributes' => [
                        'id' => 'response_message',
                      'required' => false,
                      'rows' => 5,
                      'maxlength' => 1000,
                      'data-placeholder' => 'Enter reason…', // @translate
                      'value' => Null
                    ],
                ])
                ->add([
                    'type' => 'submit',
                    'name' => 'submit',
                    'attributes' => [
                        'value' => 'Confirm', // @translate
                    ],
                ]);

            }
        }

        $view = new ViewModel;
        $view->setTerminal(true);
        $view->setTemplate('items-review/admin/queries/response-message');
        if(!empty($item)){
            $view->setVariable('linkTitle', $linkTitle);
            $view->setVariable('form', $form);
            $view->setVariable('message', $msg);
            $view->setVariable('resource', $item);
            $view->setVariable('requester_is_owner', $requester_is_owner);
            $view->setVariable('requester', $requester);
            $view->setVariable('partialPath', 'omeka/admin/item/show-details');
            $view->setVariable('values', json_encode($values));
        }else{
            $view->setVariable('linkTitle', False);
            $view->setVariable('message', 'Item no exists'); // @translate
        }
        return $view;

    }

    public function responseAction()
    {

        $response = $this->getRequest()->getPost();
        if(!empty($response)){
            $querie = $this->api()->read('queries', $response->query_id);
            $request = $querie->getContent();
            $resource = $this->api()->read('items', $response->item_id);
            $item = $resource->getContent();
            $subject = $this->getConf('response_type', $response->response_status);
            if(!$subject){
                $subject = $this->getConf('action_type', $response->response_status);
            }
            $subject = $message = $this->translate($subject);
            if(!empty($response->response_message)){
                $message .= ': '.$response->response_message;
            }
            // $common->putQuerie($response->response_type, $item, $response['message']);
            if($response->response_status == 'approved_delete'){
                $this->api()->delete('items', $response->item_id);
            }elseif($response->response_status == 'approved_edit'){
                $response->response_status = 'updated';
                $this->setPublic($response->item_id, False);
                if($request->user_id() !== $item->owner()->id()){
                    $this->setOwner($item, $request->user_id());
                }
            }elseif(in_array($response->response_status, ['onedit', 'sent_revision'])){
                $this->setPublic($response->item_id, False);
            }elseif($response->response_status == 'approved_item'){
                $this->setPublic($response->item_id, True);
            }
            $this->clearQueries($response->item_id, $response->status);
            if(in_array($response->response_status, ['onreview', 'onedit'])){
                // $common->putResponse($response);
                $this->putQuerie($response->response_status, $response->item_id, $message);
            // }else{
            }
            $this->setStatus($response->response_status, $item, $message);
            $this->sendNoticeMailContributor($item, $subject, $message);
            $sucmsg = $this->translate('Sent Response'); // @translate
            $this->messenger()->addSuccess($sucmsg.': '. $subject);
            // return $this->redirect()->toRoute('admin/default', ['controller' => 'item', 'action' => 'browse', 'resource' => 'Omeka\Controller\Admin\Item'], true);
            if(in_array($response->response_type, ['take_review', 'take_edit'])){
                $this->setItemValue($response->item_id, $this->getSets('items_review_save_date_accepted'), date('Y-m-d H:i:s'));
                return $this->redirect()->toUrl($resource->getContent()->url());
            }else{
                return $this->redirect()->toRoute('admin/item-review', ['action' => 'browse']);
            }
        }

    }

}
