<?php
namespace ItemsReview\Controller\Admin;

use Omeka\Form\ConfirmForm;
use Omeka\Form\ResourceForm;
use Omeka\Form\ResourceBatchUpdateForm;
use Omeka\Media\Ingester\Manager;
use Omeka\Stdlib\Message;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use ItemsReview\Common;

class ItemControllerDelegator extends \Omeka\Controller\Admin\ItemController
{

    use Common;

    public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    {
        $this->setServiceLocator($serviceLocator);
        parent::__construct($serviceLocator->get('Omeka\Media\Ingester\Manager'));
    }

    public function deleteConfirmAction()
    {

        $item = $this->api()->read('items', $this->params('id'))->getContent();
        if ($this->isAllowed($item, 'delete')){
            return parent::deleteConfirmAction();
        }else{
            return $this->redirect()->toRoute('admin/item-review', ['action' => 'request-confirm', 'request' => 'delete', 'id' => $item->id()]);
        }

    }

    public function deleteAction()
    {

        $item = $this->api()->read('items', $this->params('id'))->getContent();
        if ($this->isAllowed($item, 'delete')){
            return parent::deleteAction();
        }else{
            return $this->redirect()->toRoute('admin/item-review', ['action' => 'send-request', 'request' => 'delete', 'id' => $item->id()]);
        }

    }

    public function addAction()
    {

        $form = $this->getForm(ResourceForm::class);
        $form->setAttribute('action', $this->url()->fromRoute(null, [], true));
        $form->setAttribute('enctype', 'multipart/form-data');
        $form->setAttribute('id', 'add-item');
        if ($this->getRequest()->isPost()) {
            $data = $this->params()->fromPost();
            $data = $this->mergeValuesJson($data);
            $data = $this->prepareContracts(Null, $data);
            // Prevent the API from setting sites automatically if no sites are set.
            $data['o:site'] ??= [];
            $form->setData($data);
            if ($form->isValid()) {
                $fileData = $this->getRequest()->getFiles()->toArray();
                $response = $this->api($form)->create('items', $data, $fileData);
                if ($response) {
                    $item = $response->getContent();
                    if($this->isContributor()){
                        $this->setPublic($item, False);
                    }
                    $status = 'created';
                    $send_message = '';
                    // if(!empty($data['send_to_review'])){
                        // $status = 'review';
                        // $send_message = $this->translate('Request for review'); // @translate
                        // $this->putQuerie($status, $item, $send_message);
                        // $this->sendNoticeMailReviewers($item, $send_message, $send_message);
                    // }
                    $this->setStatus($status, $item, $send_message);
                    $message = new Message(
                        'Item successfully created. %s', // @translate
                        sprintf(
                            '<a href="%s">%s</a>',
                            htmlspecialchars($this->url()->fromRoute(null, [], true)),
                            $this->translate('Add another item?')
                        ));
                    $message->setEscapeHtml(false);
                    $this->messenger()->addSuccess($message);
                    if(!empty($data['send_to_review'])){
                        return $this->redirect()->toRoute('admin/item-review', ['action' => 'send-request', 'request' => 'review', 'id' => $item->id()]);
                    }
                    return $this->redirect()->toUrl($item->url());
                }
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }
        $view = new ViewModel;
        $view->setVariable('form', $form);
        $view->setVariable('mediaForms', $this->getMediaForms());
        $view->setVariable('contracts', $this->getListContracts());
        return $view;

    }

    public function editAction()
    {

        $item = $this->api()->read('items', $this->params('id'))->getContent();
        if ($this->isAllowed($item, 'update')){
            $isPublic = $item->isPublic();
            $form = $this->getForm(ResourceForm::class, ['resource' => $item]);
            $form->setAttribute('action', $this->url()->fromRoute(null, [], true));
            $form->setAttribute('enctype', 'multipart/form-data');
            $form->setAttribute('id', 'edit-item');
            if ($this->getRequest()->isPost()) {
                $data = $this->params()->fromPost();
                $data = $this->mergeValuesJson($data);
                $data = $this->prepareContracts($item, $data);
                $form->setData($data);
                if ($form->isValid()) {
                    $fileData = $this->getRequest()->getFiles()->toArray();
                    $response = $this->api($form)->update('items', $this->params('id'), $data, $fileData);
                    if ($response) {
                        // $entity = $response->getContent();

                        // echo var_export($item->isPublic(), True);
                        // echo var_export($entity->isPublic(), True);
                        // echo var_export($isPublic, True);
                        
                        // print_r(get_class_methods($entity));
                        $status = $this->getStatus($item);
                        if($status != 'onedit'){
                            $status = 'updated';
                        }
                        $send_message = '';
                        if($this->roleIsContributor()){
                            $this->setPublic($item, False);
                        }
                        if($this->roleIsReviewer() && $item->isPublic() && !$isPublic){
                            $status = 'approved_item';
                            $send_message = $this->getConf('response_type', $status);
                            $this->sendNoticeMailContributor($item, $send_message, $send_message);
                            $this->clearQueries($item->id());
                        }
                        // if(!empty($data['send_to_review'])){
                            // $status = 'review';
                            // $send_message = $this->translate('Request for review'); // @translate
                            // $this->putQuerie($status, $item, $send_message);
                            // $this->sendNoticeMailReviewers($item, $send_message, $send_message);
                        // }
                        $this->setStatus($status, $item, $send_message);
                        $this->messenger()->addSuccess('Item successfully updated'); // @translate
                        if(!empty($data['send_to_review'])){
                            return $this->redirect()->toRoute('admin/item-review', ['action' => 'send-request', 'request' => 'review', 'id' => $item->id()]);
                        }
                        return $this->redirect()->toUrl($item->url());
                    }
                } else {
                    $this->messenger()->addFormErrors($form);
                }
            }
            $view = new ViewModel;
            $view->setVariable('form', $form);
            $view->setVariable('item', $item);
            $view->setVariable('resource', $item);
            $view->setVariable('contracts', $this->getListContracts($item));
            $view->setVariable('mediaForms', $this->getMediaForms());
            return $view;
        }else{
            return $this->redirect()->toRoute('admin/item-review', ['action' => 'send-request', 'request' => 'edit', 'id' => $item->id()]);
        }
    }

    private function getContractsIgnoreToChange($item)
    {

        $result = Null;
        $rc = $this->getListContracts($item, False);
        if(!empty($rc)){
            foreach($rc as $k => $v){
                $result[] = $k;
            }
        }
        return $result;
        
    }

    private function getValContractByProp($prop, $cid, $vid)
    {

        if(($key = $this->getKeyPropByVal($prop)) !== False){
            if($key == 'conforms'){
                return $cid;
            }elseif($key == 'signed'){
                return $this->getCurentUserID();
            }elseif($key == 'timestamp'){
                if(!empty($vid['data'])){
                    $data = json_decode($vid['data'], True, 1024000, JSON_UNESCAPED_UNICODE);
                    if(!empty($data['%TIMESTAMP%'])){
                        return $data['%TIMESTAMP%'];
                    }elseif(!empty($data['%DATE%']) && !empty($data['%TIME%'])){
                        return strtotime($data['%DATE%'].' '.$data['%TIME%']);
                    }elseif(!empty($data['%DATE%'])){
                        return strtotime($data['%DATE%']);
                    }
                }
                return date('U');
            }elseif(isset($vid[$key])){
                return $vid[$key];
            }
        }
        return Null;

    }

    private function prepareContracts($item, $data)
    {

        $prop = $this->getSets('propertyofcommon');
        $propData = $this->getSets('propertyofcontdata');
        $propReconciliation = $this->getSets('propertyofcontreconciliation');
        $propTimestamp = $this->getSets('propertyofcontdt');
        $ignoreToChange = $this->getContractsIgnoreToChange($item);
        if(!empty($data['contract'])){

            $signer = $this->getUser($this->getCurentUserID());
            $tplId = $this->getSets('tplcontrannot');
            $tplProp = $this->getTemplateForPropContract($data);
            $tpl = $this->getResourceTemplate($tplId);
            $tplCont = $tpl->getResourceTemplateProperties()->toArray();

            if(!empty($data[$prop]) && !empty($keys = $this->getIndPropContr($data[$prop], array_keys($data['contract'])))){
                foreach($keys as $cid => $ind){

                    if(empty($ignoreToChange) || in_array($cid, $ignoreToChange) === False){

                        if(!empty($data['contract'][$cid]['reconciliation'])){
                            if($data['contract'][$cid]['reconciliation'] !== $data[$prop][$ind]['@annotation'][$propReconciliation][0]['@value'] || $data['contract'][$cid]['data'] !== $data[$prop][$ind]['@annotation'][$propData][0]['@value']){

                                $datetime = date('Y-m-d H:i:s', $this->getValContractByProp($propTimestamp, $cid, $data['contract'][$cid]));
                                $data[$prop][$ind]['@value'] = $this->getStrConf('tpl_str_msg_contract', [$data['contract'][$cid]['name'], $this->translate($data['contract'][$cid]['reconciliation']), $signer['name'], $datetime]);

                                foreach($tplCont as $tplVal){
                                    $curprop = $tplVal->getProperty()->getVocabulary()->getPrefix().':'.$tplVal->getProperty()->getLocalName();
                                    $curval = $this->getValContractByProp($curprop, $cid, $data['contract'][$cid]);
                                    if(isset($data[$prop][$ind]['@annotation'][$curprop][0])){
                                        $data[$prop][$ind]['@annotation'][$curprop][0]['@value'] = $curval;
                                    }else{
                                        $data[$prop][$ind]['@annotation'][$curprop][0] = [
                                            '@language' => $tplVal->getDefaultLang(),
                                            '@value' => $curval,
                                            'is_public' => $tplVal->getIsPrivate() ? '0' : '1',
                                            'type' => $tplVal->getDataType() ? join(',', $tplVal->getDataType()) : 'literal',
                                            'property_id' => $tplVal->getProperty()->getId(),
                                            // 'property_term' => $curprop
                                        ];

                                    }
                                    
                                }

                            }
                        }else{
                            // if(empty($ignoreToChange) || in_array($cid, array_keys($ignoreToChange)) === False){
                                $data[$prop][$ind] = [];
                                unset($keys[$cid]);
                            // }
                        }

                    }
                }

            }
            // else{
                
                if(!empty($data[$prop]) && !empty($ignoreToChange)){
                    if(!empty($keys)){
                        $keys = $keys + $this->getIndPropContr($data[$prop], $ignoreToChange);
                    }else{
                        $keys = $this->getIndPropContr($data[$prop], $ignoreToChange);
                    }
                }
                if(!empty($keys)){
                    $ind = count($keys);
                }else{
                    $ind = 0;
                }
                

                foreach($data['contract'] as $cid => $cval){

                    if((empty($keys) || in_array($cid, array_keys($keys)) === False) && !empty($cval['reconciliation']) && (empty($data[$prop][$ind][$propData][0]['@value']) || $cval['data'] !== $data[$prop][$ind]['@annotation'][$propData][0]['@value'])){

                        // $rc = [];
                        // if($ind > 0 && !isset($data[$prop][$ind])){
                        //     $rc = $data[$prop][($ind-1)];
                        //     $rc['@annotation'] = [];
                        // }elseif(isset($data[$prop][0])){
                        //     $rc = $data[$prop][0];
                        //     $rc['@annotation'] = [];
                        // }

                        $datetime = date('Y-m-d H:i:s', $this->getValContractByProp($propTimestamp, $cid, $cval));

                        $rc = [
                            '@language' => $tplProp->getDefaultLang(),
                            '@value' => $this->getStrConf('tpl_str_msg_contract', [$cval['name'], $this->translate($cval['reconciliation']), $signer['name'], $datetime]),
                            'is_public' => $tplProp->getIsPrivate() ? '0' : '1',
                            'type' => $tplProp->getDataType() ? join(',', $tplProp->getDataType()) : 'literal',
                            'property_id' => $tplProp->getProperty()->getId(),
                            // 'property_term' => $curprop
                        ];

                        $cav = 0;
                        foreach($tplCont as $tplVal){
                            $curprop = $tplVal->getProperty()->getVocabulary()->getPrefix().':'.$tplVal->getProperty()->getLocalName();
                            $curval = $this->getValContractByProp($curprop, $cid, $cval);
                            // if()
                            $rc['@annotation'][$curprop][0] = [
                                '@language' => $tplVal->getDefaultLang(),
                                '@value' => $curval,
                                'is_public' => $tplVal->getIsPrivate() ? '0' : '1',
                                'type' => $tplVal->getDataType() ? join(',', $tplVal->getDataType()) : 'literal',
                                'property_id' => $tplVal->getProperty()->getId(),
                                // 'property_term' => $curprop
                            ];
                            $cav++;
                        }
                        if($cav > 0){
                            $data[$prop][$ind] = $rc;
                        }else{
                            $data[$prop][$ind] = [];
                        }

                    }
                    $ind++;
                }
            // }

        }elseif(!empty($data[$prop])){
            if(empty($ignoreToChange) || empty($this->getIndPropContr($data[$prop], array_keys($ignoreToChange)))){
                $data[$prop] = [];
            }
        }

        // echo '<pre>';
        // print_r(get_class_methods($item->resourceTemplate()->resourceTemplateProperties()[0]));
        // print_r(get_class_methods($item->resourceTemplate()->resourceTemplateProperties()[0]->property()));

        // print_r($keys);
        // print_r($ignoreToChange);
        // print_r($data['contract']);
        // print_r($data[$prop]);
        // echo '</pre>';
        // exit;

        
        //     foreach($data['contract'] as $conid => $contval){
        //         if(empty($contval['signed'])){
        //             $data['contract'][$conid]['signed'] = $this->getCurentUserID();
        //         }
        //         if(!empty($contval['data'])){
        //             $data['contract'][$conid]['data'] = json_decode($contval['data'], True, 1048576, JSON_UNESCAPED_UNICODE);
        //         }
        //         if(!empty($contval['need'])){
        //             $data['contract'][$conid]['need'] = json_decode($contval['need'], True, 1048576, JSON_UNESCAPED_UNICODE);
        //         }
        //     }
        // }

        return $data;

    }
    
}
