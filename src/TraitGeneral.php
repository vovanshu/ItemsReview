<?php

namespace ItemsReview;

require_once __DIR__ . '/TraitCommon.php';

use Omeka\Api\Response;
use Omeka\Permissions\Acl;
use Omeka\Entity\Value;
use ItemsReview\TraitCommon;

trait TraitGeneral
{

    use TraitCommon;

    public function getReceiversReviewer()
    {

        // $settings = $this->services->get('Omeka\Settings');
        $items_review_roles_reviewers = $this->getSets('items_review_roles_reviewers');
        if(!empty($items_review_roles_reviewers)){
            $list = join('\', \'', $items_review_roles_reviewers);
            // $connect = $this->services->get('Omeka\Connection');
            $rc = $this->getConnection()->executeQuery("SELECT email FROM `user` WHERE `role` IN ('{$list}');");
            if(!empty($rc)){
                $r = [];
                foreach($rc->fetchAll() as $v){
                    $r[] = $v['email'];
                }
                return $r;
            }
        }
        return $this->getSets('administrator_email');

    }

    public function roleIsReviewer($role = Null)
    {

        if(!$role){
            $role = $this->getRoleCurrentUser();
        }
        $items_review_roles_reviewers = $this->getSets('items_review_roles_reviewers');
        if(!empty($items_review_roles_reviewers) && !empty($role) && in_array($role, $items_review_roles_reviewers)){
            return True;
        }
        return False;

    }

    public function isReviewer($role = Null)
    {
        return $this->roleIsReviewer($role);
    }

    public function userIsReviewer($userID = Null)
    {

        if($userID){
            $role = $this->getRoleUser($userID);
        }else{
            $role = $this->getRoleCurrentUser();
        }
        return $this->roleIsReviewer($role);

    }

    public function roleIsContributor($role = Null)
    {

        if(!$role){
            $role = $this->getRoleCurrentUser();
        }
        if(!$this->roleIsReviewer($role)){
            $contributors = $this->getSets('items_review_roles_contributors');
            if(!empty($contributors)){
                if($this->getSets('items_review_list_contributors_is') == 'exclude'){
                    if(!in_array($role, $contributors) && $role !== 'public'){
                        return True;
                    }
                }else{
                    if(in_array($role, $contributors)){
                        return True;
                    }
                }
            }
        }
        return False;

    }

    public function isContributor($role = Null)
    {
        return $this->roleIsContributor($role);
    }

    public function userIsContributor($userID = Null)
    {

        if($userID){
            $role = $this->getRoleUser($userID);
        }else{
            $role = $this->getRoleCurrentUser();
        }
        return $this->roleIsContributor($role);

    }

        public function isAllowed($item, $action)
    {

        $status = $this->getStatus($item);
        $denyedit = $this->getSets('items_review_deny_edit_for_contributors');
        if($this->roleIsReviewer() && $item->userIsAllowed($action) || $this->getRoleCurrentUser() == Acl::ROLE_GLOBAL_ADMIN){
            return True;

        }elseif($item->userIsAllowed($action)){
            if($this->roleIsContributor()){
                if($item->isPublic() && $denyedit !== 'never'){
                    return False;
                }else{
                    if($denyedit == 'onrequestreview' && in_array($status, ['review', 'rereview', 'onreview', 'onedit'])){
                        return False;
                    }elseif($denyedit == 'onreview' && in_array($status, ['onreview', 'onedit'])){
                        return False;
                    }else{
                        return True;
                    }
                }

            }else{
                return True;
            }
        }
        return False;

    }

    public function isItemReadAllowed($itemId)
    {

        if($this->getAcl()->userIsAllowed('Omeka\Entity\Resource', 'view-all')){
            return True;
        }
        try {
            if($this->getApiAdapterManager('items')->findEntity($itemId)){
                return True;
            }
        } catch(\Exception $e) {
            return False;
        }
        return False;

    }

    public function isMediaAllowed($media, $action = 'update')
    {

        $status = $this->getStatus($media->item(), True);
        $denyedit = $this->getSets('items_review_deny_edit_for_contributors');

        if($this->roleIsReviewer() && $media->userIsAllowed($action) || $this->getRoleCurrentUser() == Acl::ROLE_GLOBAL_ADMIN){
            return True;
        }elseif($this->roleIsContributor()){
            if($denyedit == 'never'){
                return True;
            }elseif(!empty($status) && !$status['is_public'] && $denyedit = 'ifpublic'){
                return True;
            }elseif(!empty($status) && !empty($status['status'])){
                
                // if($denyedit == 'onrequestreview' && in_array($status['status'], ['review', 'rereview', 'onreview', 'onedit', 'updated'])){
                    
                // }elseif($denyedit == 'onreview' && in_array($status['status'], ['onreview', 'onedit', 'updated'])){
                // }
                if(!$status['is_public'] && !in_array($status['status'], ['review', 'rereview', 'onreview', 'onedit'])){
                    return True;
                // }elseif($status['is_public'] && in_array( $status['status'], ['update'])){
                    // return False;
                }
                return False;
            }
        }
        return False;

    }

    public function getStatus($item, $all = False)
    {

        if(is_numeric($item)){
            $id = $item;
        }elseif(is_object($item)){
            $id = $item->id();
        }else{
            return False;
        }
        $q = "SELECT `items_review_status`.*, `resource`.`is_public` FROM `items_review_status`";
        $q .= " LEFT JOIN `resource` ON `resource`.`id` = `items_review_status`.`item_id`";
        $q .= " WHERE `items_review_status`.`item_id` = '{$id}' LIMIT 1;";
        $rc = $this->getConnection()->executeQuery($q);
        if(!empty($rc)){
            $r = $rc->fetchAssociative();
            if($all){
                return $r;
            }else{
                if(!empty($r['status'])){
                    return $r['status'];
                }
            }
        }
        return Null;

    }

    private function prepContract($contract, $tostr = True)
    {

        if(!empty($contract) && is_array($contract)){
            foreach($contract as $k => $v){
                if(!empty($v['reconciliation'])){
                    if($tostr){
                        $contract[$k]['content'] = htmlspecialchars($v['content']);
                    }else{
                        $contract[$k]['content'] = htmlspecialchars_decode($v['content']);
                    }
                }else{
                    unset($contract[$k]);
                }
            }
            return $contract;
        }
        return Null;
    }

    public function setStatus($status, $item, $message = Null, $contract = Null)
    {

        if(!empty($item)){
            if(is_numeric($item)){
                $id = $item;
            }elseif(is_object($item)){
                $id = $item->id();
            }else{
                return False;
            }
            if($status == 'approve_delete'){
                $q = "DELETE FROM `items_review_status` WHERE `item_id` = '{$id}'";
            }else{
                if(!empty($item_status = $this->getStatus($id, 1))){
                    $q = 'UPDATE `items_review_status` SET ';
                    $q .= '`timestamp` = current_timestamp(), ';
                    $q .= '`user_id` = \''.$this->getCurrentUserID().'\', ';
                    $q .= '`status` = \''.$status.'\', ';
                    $q .= '`message` = \''.addslashes($message).'\'';
                    $q .= ' WHERE `id` = '.$item_status['id'];
                }else{
                    $q = 'INSERT INTO `items_review_status` (`id`, `timestamp`, `user_id`, `item_id`, `status`, `message`) VALUES (NULL, current_timestamp(), \'';
                    $q .= $this->getCurrentUserID().'\', \'';
                    $q .= $item->id().'\', \'';
                    $q .= $status.'\', \'';
                    $q .= addslashes($message).'\')';
                }
            }
            $this->getConnection()->executeQuery($q);
        }

    }

    public function setPublic($item, $public = True)
    {

        if(!empty($item)){
            if(is_numeric($item)){
                $id = $item;
            }elseif(is_object($item)){
                $id = $item->id();
            }else{
                return False;
            }
            $q = 'UPDATE `resource` SET ';
            if($public){
                $q .= "`is_public` = 1";
            }else{
                $q .= "`is_public` = 0";
            }
            $q .= ' WHERE `id` = '.$id;
            $this->getConnection()->executeQuery($q);
        }

    }

    private function setOwner($item, $owner_id)
    {

        if(!empty($item)){
            if(is_object($item)){
                $id = $item->id();
            }else{
                return False;
            }
            $this->getConnection()->executeQuery('UPDATE `resource` SET `owner_id` = '.$owner_id.' WHERE `id` = '.$id.';');
            $ids = [];
            $medias = $item->media();
            if ($medias){
                foreach ($medias as $media){
                    $ids[] = $media->id();
                }
                $this->getConnection()->executeQuery('UPDATE `resource` SET `owner_id` = '.$owner_id.' WHERE `id` IN ('.join(', ', $ids).');');
            }
            $this->clearnSignedContractItem($id);
        }

    }

    private function clearnSignedContractItem($item_id)
    {

        $prop = $this->getSets('items_review_property_of_common');
        if(!empty($prop)){
            $propr = explode(':', $prop);
            $proprc = $this->getConnection()->executeQuery("SELECT `property`.`id` FROM `property` LEFT JOIN `vocabulary` ON `vocabulary`.`id` = `property`.`vocabulary_id` WHERE `vocabulary`.`prefix` = '{$propr[0]}' AND `property`.`local_name` = '{$propr[1]}' LIMIT 1;")->fetchAssociative();
            // $rc = $this->getConnection()->executeQuery("SELECT * FROM `value` WHERE `resource_id` = '{$item_id}' AND `property_id` = '{$proprc['id']}';")->fetchAll();
            // if(!empty($rc)){
                // foreach($rc as $vala){
                    // if(!empty($vala['value_annotation_id'])){
                        // $this->getConnection()->executeQuery("DELETE FROM `resource` WHERE `id` = '{$vala['value_annotation_id']}';");
                    // }
                // }
                $this->getConnection()->executeQuery("DELETE FROM `value` WHERE `resource_id` = '{$item_id}' AND `property_id` = '{$proprc['id']}';");
            // }

        }
      
    }

    protected function prepareQueryByOwner($resource = Null, $result = False)
    {

        if(!empty($resource)){
            $owner = $resource->owner()->id();
            if($this->userIsReviewer($owner)){
                $defaults = $this->getSets('items_review_defaults_contracts_for_reviewers');
            }elseif($this->userIsContributor($owner)){
                $defaults = $this->getSets('items_review_defaults_contracts_for_contributors');
            }

            if($this->getRoleCurrentUser() !== $this->getRoleUser($owner)){
                $for = $this->getRoleCurrentUser();
                if($this->isReviewer()){
                    $defaultsfor = $this->getSets('items_review_defaults_contracts_for_reviewers');
                }elseif($this->isContributor()){
                    $defaultsfor = $this->getSets('items_review_defaults_contracts_for_contributors');
                }
            }
        }else{
            $for = $this->getRoleCurrentUser();
            if($this->isReviewer()){
                $defaultsfor = $this->getSets('items_review_defaults_contracts_for_reviewers');
            }elseif($this->isContributor()){
                $defaultsfor = $this->getSets('items_review_defaults_contracts_for_contributors');
            }
        }
        if($result == 'noyour'){
            if($this->isReviewer()){
                $defaultsfor = $this->getSets('items_review_defaults_contracts_for_contributors');
            }elseif($this->isContributor()){
                $defaultsfor = $this->getSets('items_review_defaults_contracts_for_reviewers');
            }
        }
        
        $rq = [];
        if(!empty($defaults) && $result !== 'noyour'){
            $rq[] = '`id` IN ('.join(', ', $defaults).')';
        }
        if(!empty($defaultsfor)){
            $rq[] = '`id` IN ('.join(', ', $defaultsfor).')';
        }
        if(!empty($owner) && $result !== 'noyour'){
            $rq[] = '`audience` LIKE \'%'.$this->getRoleUser($owner).'%\'';
        }
        if(!empty($for) && $result !== 'noyour'){
            $rq[] = '`audience` LIKE \'%'.$for.'%\'';
        }

        $q = '';
        if(!empty($rq)){
            $q = ' AND ('.join(' OR ', $rq).')';
        }
        
        return $q;

    }

    protected function getContracts($resource = Null, $assigned = True)
    {

        if($this->isReviewer() && !$assigned){
            return Null;
        }
        $result = Null;
        $rq = [];
        $reqr = $this->getSets('items_review_require_contracts_from_reviewers');
        $reqc = $this->getSets('items_review_require_contracts_from_contributors');
        $defr = $this->getSets('items_review_defaults_contracts_for_reviewers');
        $defc = $this->getSets('items_review_defaults_contracts_for_contributors');
        if(!empty($resource)){
            $owner = $resource->owner()->id();
            if($assigned){
                if($this->userIsReviewer($owner)){
                    if(!empty($defr)){
                        $rq[] = '`id` IN ('.join(', ', $defr).')';
                    }
                }elseif($this->userIsContributor($owner)){
                    if(!empty($defc)){
                        $rq[] = '`id` IN ('.join(', ', $defc).')';
                    }
                }
                if($this->getRoleCurrentUser() !== $this->getRoleUser($owner)){
                    $for = $this->getRoleCurrentUser();
                    if($assigned){
                        $rq[] = '`audience` LIKE \'%'.$for.'%\'';
                    }
                    if($this->isReviewer()){
                        if(!empty($defr)){
                            $rq[] = '`id` IN ('.join(', ', $defr).')';
                        }
                    }elseif($this->isContributor()){
                        if(!empty($defc)){
                            $rq[] = '`id` IN ('.join(', ', $defc).')';
                        }
                    }
                }
            }else{
                if($this->isContributor()){
                    if(!empty($defr)){
                        $rq[] = '`id` IN ('.join(', ', $defr).')';
                    }
                }
            }
        }else{
            $for = $this->getRoleCurrentUser();
            if($assigned){
                $rq[] = '`audience` LIKE \'%'.$for.'%\'';
            }
            if($this->isReviewer()){
                if(!empty($defr)){
                    $rq[] = '`id` IN ('.join(', ', $defr).')';
                }
            }elseif($this->isContributor()){
                if(!empty($defc)){
                    $rq[] = '`id` IN ('.join(', ', $defc).')';
                }
            }
        }
        if(!empty($rq)){
            $q = "SELECT * FROM `items_review_contracts` WHERE `active` = '1'";
        
            $q .= ' AND ('.join(' OR ', $rq).')';
        
            $q .= ";";
        // echo $q.'<br>';
            $rc = $this->getConnection()->executeQuery($q);
            if(!empty($rc)){
                $result = $rc->fetchAll();
                if(!empty($result)){
                    foreach($result as $ci => $cv){
                        if($cv['required'] == 2){
                            if(in_array($cv['id'], $defr)){
                                if($reqr == 1){
                                    $result[$ci]['required'] = 1;
                                }else{
                                    $result[$ci]['required'] = 0;
                                }
                            }else{
                                if($reqc == 1){
                                    $result[$ci]['required'] = 1;
                                }else{
                                    $result[$ci]['required'] = 0;
                                }
                            }
                        }
                        if(!empty($cv['data'])){
                            $result[$ci]['data'] = json_decode($cv['data'], True, 1024000, JSON_UNESCAPED_UNICODE);
                        }
                    }
                }
            }
        }
        return $result;

    }

    protected function getListContracts($resource = Null, $assigned = True, $onlyowner = False)
    {

        if($this->isReviewer() && !$assigned){
            return Null;
        }
        $result = Null;
        $q = [];
        $reqr = $this->getSets('items_review_require_contracts_from_reviewers');
        $reqc = $this->getSets('items_review_require_contracts_from_contributors');
        $defr = $this->getSets('items_review_defaults_contracts_for_reviewers');
        $defc = $this->getSets('items_review_defaults_contracts_for_contributors');

        $IDs = [];
        if(!empty($resource)){
            if(is_object($resource)){
                $owner = $resource->owner()->id();
                if($assigned){
                    if($this->userIsReviewer($owner)){
                        if(!empty($defr)){
                            $IDs = array_merge($IDs, $defr);
                        }
                    }elseif($this->userIsContributor($owner)){
                        if(!empty($defc)){
                            $IDs = array_merge($IDs, $defc);
                        }
                    }
                    if(!$onlyowner){
                        // && $this->getRoleCurrentUser() !== $this->getRoleUser($owner)
                        $for = $this->getRoleCurrentUser();
                        if($assigned){
                            $q['audience'] = "%$for%";
                        }
                        if($this->isReviewer()){
                            if(!empty($defr)){
                                $IDs = array_merge($IDs, $defr);
                            }
                        }elseif($this->isContributor()){
                            if(!empty($defc)){
                                $IDs = array_merge($IDs, $defc);
                            }
                        }
                    }
                }else{
                    if($this->isContributor()){
                        if(!empty($defr)){
                            $IDs = array_merge($IDs, $defr);
                        }
                    }
                }
                
            }elseif(is_array($resource)){
                $IDs = $resource;
            }
        }else{
            $for = $this->getRoleCurrentUser();
            if($assigned){
                // $rq[] = '`audience` LIKE \'%'.$for.'%\'';
                $q['audience'] = "%$for%";
            }
            if($this->isReviewer()){
                // $rq[] = '`id` IN ('.join(', ', $defr).')';
                // $IDs = $IDs + $defr;
                if(!empty($defr)){
                    $IDs = array_merge($IDs, $defr);
                }
            }elseif($this->isContributor()){
                if(!empty($defc)){
                    $IDs = array_merge($IDs, $defc);
                }
            }
        }

        if(!empty($IDs) || !empty($q)){
            $q['active'] = True;
            // print_r($IDs);
            $q['id'] = array_unique($IDs);
            

            $rc = $this->getApiManager()->search('contracts', $q)->getContent();
            if(!empty($rc)){
                foreach($rc as $k => $v){
                    if($v->required() == 2){
                        if(!empty($defr) && in_array($v->id(), $defr)){
                            if($reqr == 1){
                                $v->setRequired(1);
                            }else{
                                $v->setRequired(0);
                            }
                        }else{
                            if($reqc == 1){
                                $v->setRequired(1);
                            }else{
                                $v->setRequired(0);
                            }
                        }
                    }
                    $result[$v->id()] = $v;
                }
            }
        }
        return $result;

    }

    protected function getContractsOps()
    {

        $result = [];
        $q = "SELECT * FROM `items_review_contracts` WHERE `active` = '1';";
        $rc = $this->getConnection()->executeQuery($q);
        if(!empty($rc)){
            $r = $rc->fetchAll();
            foreach($r as $v){
                $result[$v['id']] = $v['name'];
            }
        }
        return $result;

    }

    public function checkRequeredContracts($item)
    {

        if(!$this->isContributor()){
            return True;
        }
        $contracts = $this->getContracts($item);
        $prop = $this->getSets('items_review_property_of_common');
        $propCon = $this->getSets('items_review_property_of_contract_conforms');
        $propReq = $this->getSets('items_review_property_of_contract_required');
        $propRec = $this->getSets('items_review_property_of_contract_reconciliation');

        if(!empty($item->values()[$prop]) && !empty($values = $item->values()[$prop]['values'])){
            $checked = [];
            foreach($values as $val){
                    $con = $val->valueAnnotation()->value($propCon)->value();
                    $req = $val->valueAnnotation()->value($propReq)->value();
                    $rec = $val->valueAnnotation()->value($propRec)->value();
                    if(!empty($req) && $req && $rec !== 'agree'){
                        return False;
                    }
                    $checked[] = $con;

                // echo '<pre>';

                // print_r(get_class_methods($val->valueAnnotation()->value($propCon)));
                // print_r(array_keys($v->valueAnnotation()->values()));
                // print_r(get_class_methods($val->valueAnnotation()));

                // echo '</pre>';
            }
            if(!empty($contracts)){
                foreach($contracts as $k => $v){
                    if(!in_array($v['id'], $checked) && $v['required']){
                        return False;
                    }
                }
            }
            // return True;
        }elseif(!empty($contracts)){
            foreach($contracts as $k => $v){
                if($v['required']){
                    return False;
                }
            }
        }
        return True;

    }

    public function checkRequireAgree($item = Null)
    {

        $status = $this->getStatus($item, True);
        if(!empty($status['contract'])){
            foreach($status['contract'] as $conid => $contval){
                if($contval['required'] == 1 && $contval['reconciliation'] !== 'agree'){
                    return False;
                }
            }
        }
        return False;

    }

    public function getQueries($item, $status = Null, $userId = Null)
    {

        if(is_numeric($item)){
            $id = $item;
        }elseif(is_object($item)){
            $id = $item->id();
        }else{
            return False;
        }
        $q = "SELECT * FROM `items_review_queries` WHERE";
        $q .= " `item_id` = '{$id}'";
        if(!empty($status)){
            $q .= " AND `status` = '{$status}'";
        }
        if(!empty($userId)){
            $q .= " AND `user_id` = '{$userId}'";
        }
        $q .= ";";
        $rc = $this->getConnection()->executeQuery($q);
        if(!empty($rc)){
            return $rc->fetchAll();
        }
        return Null;

    }

    public function putQuerie($status, $item, $message = Null)
    {

        if(!empty($item)){
            if(is_numeric($item)){
                $id = $item;
            }elseif(is_object($item)){
                $id = $item->id();
            }else{
                return False;
            }
            $q = 'INSERT INTO `items_review_queries` (`id`, `timestamp`, `user_id`, `item_id`, `status`, `message`) VALUES (NULL, current_timestamp(), \'';
            $q .= $this->getCurrentUserID().'\', \'';
            $q .= $id.'\', \'';
            $q .= $status.'\', \'';
            $q .= $message.'\')';
            $this->getConnection()->executeQuery($q);
        }

    }

    protected function clearQueries($itemID, $status = Null)
    {

        $q = "DELETE FROM `items_review_queries` WHERE `item_id` = '{$itemID}'";
        if(!empty($status)){
            $q .= " AND `status` = '{$status}'";
        }
        $q .= ";";
        $this->getConnection()->executeQuery($q);
        // $this->getConnection()->executeQuery("DELETE FROM `items_review_queries` WHERE `item_id` = '{$response->item_id}' AND `status` = '{$response->status}';");

    }

    protected function sendMail($receivers, $subject, $message, $item = Null, $nameTpl = Null)
    {

        if(!empty($item) && !empty($nameTpl)){
            $vars = [
                $this->getSettings()->get('installation_title', 'Omeka S'),
                $message,
                $item->title(),
                $item->owner()->name(),
                $this->url()->fromRoute('admin/default', ['controller' => 'item', 'id' => $item->id()], ['force_canonical' => true]),
                $this->url()->fromRoute('admin/default', ['controller' => 'user', 'id' => $item->owner()->id()], ['force_canonical' => true]),
                $this->url()->fromRoute('admin/default', ['controller' => 'item'], ['query' => ['owner_id' => $item->owner()->id()], 'force_canonical' => true]),
                $this->getUser($this->getCurrentUserID(), 'name'),
                $this->url()->fromRoute('admin/default', ['controller' => 'user', 'id' => $this->getCurrentUserID()], ['force_canonical' => true])

            ];
            $text = $this->getStrConf('tpl_str_msg_reviewer_responded', $vars);
        }elseif(!empty($message)){
            $text = $message;
        }else{
            $text = $subject;
        }

        $params = [
            'process' => 'SentMail',
            'receivers' => $receivers,
            'subject' => $subject,
            'text' => $text
        ];
        $this->jobDispatcher()->dispatch(\ItemsReview\Job\SendMail::class, $params);

    }

    protected function sendNoticeMailReviewers($item, $subject, $message, $force = False)
    {

        if($this->getSets('items_review_sending_notification') == 'true' || $force){
            $receivers = $this->getReceiversReviewer();
            if(!empty($receivers)){
                $this->sendMail($receivers, $subject, $message, $item, 'tpl_str_msg_contributor_sent_request');
            }
        }

    }

    protected function sendNoticeMailContributor($item, $subject, $message, $force = False)
    {

        if($this->getSets('items_review_sending_notification') == 'true' || $force){
            $this->sendMail($this->getUser($item->owner()->id(), 'email'), $subject, $message, $item, 'tpl_str_msg_reviewer_responded');
        }

    }

    private function getKeyPropByVal($val)
    {

        $props['reconciliation'] = $this->getSets('items_review_property_of_contract_reconciliation');
        $props['content'] = $this->getSets('items_review_property_of_contracts');
        $props['required'] = $this->getSets('items_review_property_of_contract_required');
        $props['data'] = $this->getSets('items_review_property_of_contract_data');
        $props['need'] = $this->getSets('items_review_property_of_contract_need');
        $props['name'] = $this->getSets('items_review_property_of_contract_name');
        $props['signed'] = $this->getSets('items_review_property_of_contract_signed');
        $props['conforms'] = $this->getSets('items_review_property_of_contract_conforms');
        $props['timestamp'] = $this->getSets('items_review_property_of_contract_timestamp');

        foreach($props as $k => $v){
            if($val == $v){
                return $k;
            }
        }
        return False;

    }

    private function getIndPropContr($props, $needs)
    {

        $prop = $this->getSets('items_review_property_of_contract_conforms');
        $result = [];
        if(is_array($props)){
            foreach($props as $k => $v){
                $val = Null;
                if(is_array($v)){
                    if(!empty($v['@annotation'][$prop][0]['@value'])){
                        $val = $v['@annotation'][$prop][0]['@value'];
                        // echo $val.'<br>';
                        if(is_array($needs)){
                            if(in_array($val, $needs)){
                                $result[$val] = $k;
                            }
                        }else{
                            if($val == $needs){
                                $result = $k;
                            }
                        }
                    }
                }elseif(is_object($v)){
                    if(get_class($v) == 'ItemsReview\Api\Representation\ContractsRepresentation'){
                        $val = $v->id();
                    }else{
                        if(!empty($v->valueAnnotation()->value($prop)->value())){
                            $val = $v->valueAnnotation()->value($prop)->value();
                            echo $val.'<br>';
                        }
                    }
                    echo $k.' | '.$val.' - '.$needs.'<br>';
                    if(is_array($needs)){
                        if(in_array($val, $needs)){
                            $result[$val] = $k;
                        }
                    }else{
                        if($val == $needs){
                            $result = $k;
                        }
                    }
                }
            }
        }
        return $result;

    }

    private function getResourceTemplate($id)
    {

        return $this->getServiceLocator()
            ->get('Omeka\ApiAdapterManager')
            ->get('resource_templates')
            ->findEntity($id);

    }
    
    private function prepProperty($data, $term, $value)
    {

        if(empty($data[$term][0]['@value'])){
            $data[$term][0] = $this->prepPropertyTemplate($data['o:resource_template']['o:id'], $term, $value);
        }else{
            $data[$term][] = $this->prepPropertyTemplate($data['o:resource_template']['o:id'], $term, $value);
        }
        return $data;

    }

    private $cacheTplCont;

    private function prepPropertyTemplate($templateID, $propertieTerm, $value)
    {

        if(!empty($this->cacheTplCont[$templateID])){
            $tplCont = $this->cacheTplCont[$templateID];
        }else{
            $tpl = $this->getResourceTemplate($templateID);
            $this->cacheTplCont[$templateID] = $tplCont = $tpl->getResourceTemplateProperties()->toArray();
        }
        $curTpl = [];
        foreach($tplCont as $k => $v){
            $term = $v->getProperty()->getVocabulary()->getPrefix().':'.$v->getProperty()->getLocalName();
            if($propertieTerm == $term){
                $curTpl = $v;
            }
        }

        if(!empty($curTpl)){
            return [
                'property_id' => $curTpl->getProperty()->getId(),
                'type' => $curTpl->getDataType() ? join(',', $curTpl->getDataType()) : 'literal',
                'is_public' => $curTpl->getIsPrivate() ? '0' : '1',
                '@annotation' => '',
                '@language' => $curTpl->getDefaultLang(),
                '@value' => $value,
                // 'property_term' => $curprop
            ];
        }else{
            return Null;
        }

    }

    private function setItemValue($itemID, $propertieTerm, $value)
    {

        if(!empty($propertieTerm)){
            $item = $this->getApiAdapterManager('items')->findEntity($itemID);
            $tplCont = $item->getResourceTemplate()->getResourceTemplateProperties()->toArray();
            $curTpl = [];
            foreach($tplCont as $k => $v){
                $term = $v->getProperty()->getVocabulary()->getPrefix().':'.$v->getProperty()->getLocalName();
                if($propertieTerm == $term){
                    $curTpl = $v;
                }
            }
            $entity = new Value();
            $entity->setResource($item);
            $entity->setProperty($curTpl->getProperty());
            $entity->setType($curTpl->getDataType() ? join(',', $curTpl->getDataType()) : 'literal');
            $entity->setIsPublic($curTpl->getIsPrivate() ? False : True);
            $entity->setLang($curTpl->getDefaultLang());
            $entity->setValue($value);
            $this->getEntityManager()->persist($entity);
            $this->getEntityManager()->flush();
            // $this->getEntityManager()->refresh($entity);
            return new Response($entity);
        }
        return ;

    }

    public function getContractValues($resource)
    {

        $values = $resource->values();
        $prop = $this->getSets('items_review_property_of_common');
        $result = False;

        if(!empty($values[$prop])){
            $result = json_decode(json_encode($values[$prop]), True)['values'];
        }

        return $result;

    }

    public function getSavedData($values, $id, $returnJSON = False)
    {

        // $values = $resource->values();
        // $prop = $this->getSets('items_review_property_of_common');
        $propVal = $this->getSets('items_review_property_of_contract_data');
        $result = '';

        // if(!empty($values[$prop])){
            // $contrdata = json_decode(json_encode($values[$prop]), True);
            if(!empty($keys = $this->getIndPropContr($values, [$id]))){
                if(!empty($values[$keys[$id]]['@annotation'][$propVal][0]['@value'])){
                    if($returnJSON){
                        $result = $values[$keys[$id]]['@annotation'][$propVal][0]['@value'];
                    }else{
                        $result = json_decode($values[$keys[$id]]['@annotation'][$propVal][0]['@value'], True);
                    }
                }
            }
        // }

        return $result;

    }

    public function getAllowedItemSets()
    {

        $RolesManager = $this->getServiceLocator()->has('RolesManager');
        if($RolesManager){
            return $RolesManager->getCurrentRoleOps('o:allowed_item_sets');
        }
        return False;

    }

    private function getTemplateForPropContract($data)
    {

        $prop = $this->getSets('items_review_property_of_common');
        if(!empty($data['o:resource_template']['o:id'])){
            $tpl = $this->getResourceTemplate($data['o:resource_template']['o:id']);
            $rc = $tpl->getResourceTemplateProperties()->toArray();

            foreach($rc as $v){
                $curprop = $v->getProperty()->getVocabulary()->getPrefix().':'.$v->getProperty()->getLocalName();
                if($curprop == $prop){
                    return $v;
                }
                // $curval = $this->getValContractByProp($curprop, $cid, $data['contract'][$cid]);
                // if(isset($data[$prop][$ind]['@annotation'][$curprop][0])){
                    // $data[$prop][$ind]['@annotation'][$curprop][0]['@value'] = $curval;
                // }
            }
            // if(!empty($rc[$prop][0])){
                // return $rc[$prop][0];
            // }
        }
        return False;

    }

    public function getValInContractByProp($values, $propAlias, $id, $resultIs = True)
    {

        $prop = $this->getSets($propAlias);
        $result = False;
        // print_r($values[0]['@annotation'][$prop][0]['@value']);
        // echo $id;
        $key = $this->getIndPropContr($values, $id);
        if($key !== False){
            if(is_array($key)){
                $result = [];
                foreach($key as $k){
                    if(!empty($values[$k]['@annotation'][$prop][0]['@value'])){
                        if($resultIs === 'JSON'){
                            $result[$k] = json_decode($values[$k]['@annotation'][$prop][0]['@value'], True);
                        }else{
                            $result[$k] = $values[$k]['@annotation'][$prop][0]['@value'];
                        }
                    }
                }
            }else{
                if(!empty($values[$key]['@annotation'][$prop][0]['@value'])){
                    if($resultIs === 'JSON'){
                        $result = json_decode($values[$key]['@annotation'][$prop][0]['@value'], True);
                    }else{
                        $result = $values[$key]['@annotation'][$prop][0]['@value'];
                    }

                }
            }
        }
        return $result;

    }

    private function getTemplateForProp($item, $prop)
    {

        $properties = $item->resourceTemplate()->resourceTemplateProperties();
        foreach($properties as $p){
            if($p->property()->term() == $prop){
                return $p;
            }
            $rc[] = $p->property()->term();
        }
        return Null;

    }

    private function getValContractByProp($item, $need, $signdtfrom = Null)
    {

        $result = [];
        $rc = [];
        $values = $item->values();
        foreach($values as $key => $value){
            $rc[$key] = [];
            
            foreach($value['values'] as $ind => $v){
                if(!empty($v)){
                    // $result[$key][] = get_class_methods($v);
                    $rc[$key][] = $v->value();
                }
                $curkey = '%'.strtoupper($key.'_'.$ind).'%';
                $curkeys = '%'.strtoupper($key).'S%';
                if(in_array($curkey, $need) || in_array($curkeys, $need)){
                    $result[$curkey] = $v->value();
                }
            }
            if(in_array($curkeys, $need) && !empty($rc[$key])){
                $result[$curkeys] = join(', ', $rc[$key]);
            }
        }
        if(in_array('%ITEMSETS%', $need)){
            foreach($item->itemSets() as $itemSet){
                $itemSets[] = $itemSet->title();
            }
            $result['%ITEMSETS%'] = join(', ', $itemSets);
        }
        if(in_array('%SITES%', $need)){
            foreach($item->sites() as $site){
                $sites[] = $site->title();
            }
            $result['%SITES%'] = join(', ', $sites);
        }

        $result['%TIMESTAMP%'] = date('U');
        $result['%DATE%'] = date('Y-m-d');
        $result['%TIME%'] = date('H:i:s');
        if(!empty($signdtfrom) && !empty($values[$signdtfrom])){
            $rcdt = end($values[$signdtfrom]['values']);
            if(!empty($rcdt)){
                $dt = $rcdt->value();
                $result['%TIMESTAMP%'] = strtotime($dt);
                $result['%DATE%'] = date('Y-m-d', strtotime($dt));
                $result['%TIME%'] = date('H:i:s', strtotime($dt));
            }
        }
            
        return $result;

    }

    private function checkMetadataExists($need, $metadata)
    {

        $result = [];
        foreach($need as $k => $v){
            if(!empty($metadata[$v])){
                $result['exists'][] = $v;
            }else{
                $result['noexists'][] = $v;
            }
        }
        return $result;

    }

    private function signingContracts($data, $item, $contracts)
    {

        if(!empty($contracts)){

            $prop = $this->getSets('items_review_property_of_common');
            // $owner = $item->owner();

            if($item->resourceTemplate()){
                $updata['o:resource_template']['o:id'] = $item->resourceTemplate()->id();
            }elseif($data['actionifmdnexist'] != 'ignore'){
                return 'metadataerror';
            }
            $resTpl = $this->getResourceTemplate($item->resourceTemplate()->id());

            if($resTpl && $resTpl->getResourceClass()){
                $updata['o:resource_class']['o:id'] = $resTpl->getResourceClass()->getId();
            }elseif($item->resourceClass()){
                $updata['o:resource_class']['o:id'] = $item->resourceClass()->id();
            }elseif($data['actionifmdnexist'] != 'ignore'){
                return 'metadataerror';
            }else{
                if($this->getConf('developing')){
                    return get_class_methods($this->getResourceTemplate($item->resourceTemplate()->id()));
                    // return ($this->getResourceTemplate($item->resourceTemplate()->id())->getResourceClass()->getId());
                }
            }
            // $updata['o:thumbnail']['o:id'] = ($item->thumbnail());
            $item_medias = $item->media();
            foreach($item_medias as $item_media){
                $updata['o:media'][]['o:id'] = $item_media->id();
            }
            // $updata['o:primary_media'] = ($item->primaryMedia());
            $updata['o:item_set'] = array_keys($item->itemSets());
            $updata['o:site'] = array_keys($item->sites());
            if(!empty($data['itemsbepublic'])){
                $updata['o:is_public'] = '1';
            }else{
                $updata['o:is_public'] = $item->isPublic();
            }

            $values = $item->values();
            foreach($values as $k => $v){
                // $a = 0;
                if($k != $prop){
                    foreach($v['values'] as $ind => $val){
                        // $updata[$k][$a] = get_class_methods($val);
                        $updata[$k][$ind] = [
                            '@language' => $val->lang(),
                            '@value' => $val->value(),
                            'is_public' => $val->isPublic() ? '1' : '0',
                            'type' => $val->type(),
                            'property_id' => $val->property()->id(),
                            '@annotation' => '',
                            // 'property_term' => $curprop
                        ];
                        $valueAnnotation = $val->valueAnnotation();
                        if(!empty($valueAnnotation)){
                            $updata[$k][$ind]['@annotation'] = [];
                            // $updata[$k][$a]['@annotation'] = get_class_methods($valueAnnotation);
                            foreach($valueAnnotation->values() as $ka => $va){
                                foreach($va['values'] as $aind => $aval){
                                    // $updata[$k][$a] = get_class_methods($val);
                                    $updata[$k][$ind]['@annotation'][$ka][$aind] = [
                                        '@language' => $aval->lang(),
                                        '@value' => $aval->value(),
                                        'is_public' => $aval->isPublic() ? '1' : '0',
                                        'type' => $aval->type(),
                                        'property_id' => $aval->property()->id(),
                                        '@annotation' => '',
                                        // 'property_term' => $curprop
                                    ];
                                }
                            }
                        }
                    }
                }
            }

            if(!empty($data['signasowner'])){
                $signer = $item->owner();
            }else{
                // $signer = $this->getCurrentUserID();
                $signer = $this->getUserEntry($this->getCurrentUserID());
            }

            $tplId = $this->getSets('items_review_template_annotations_contracts');
            $tpl = $this->getResourceTemplate($tplId);
            $tplCont = $tpl->getResourceTemplateProperties()->toArray();
            
            $i = 0;
            foreach($contracts as $k => $v){

                $cdata = $v->data();
                $need = array_keys($cdata['required_inputs']);

                $metadata = $this->getValContractByProp($item, $need, $data['signdtfrom']);
                $metadataexists = $this->checkMetadataExists($need, $metadata);

                $updata[$prop][$i]['metadata'] = $metadata;
                $updata[$prop][$i]['state_metadata'] = $metadataexists;

                foreach($tplCont as $tplVal){
                    $curprop = $tplVal->getProperty()->getVocabulary()->getPrefix().':'.$tplVal->getProperty()->getLocalName();
                    $curval = Null;
                    if(($key = $this->getKeyPropByVal($curprop)) !== False){
                        if($key == 'conforms'){
                            $curval = $v->id();
                        }elseif($key == 'signed'){
                            $curval = $signer->id();
                        }elseif($key == 'timestamp'){
                            $timestamp = date('U');
                            $dt = date("Y-m-d H:i:s");
                            if(!empty($data['signdtfrom']) && !empty($values[$data['signdtfrom']])){
                                $rcdt = end($values[$data['signdtfrom']]['values']);
                                if(!empty($rcdt)){
                                    $dt = $rcdt->value();
                                    $timestamp = strtotime($dt);
                                }
                            }
                            $curval = $timestamp;
                        }elseif($key == 'content'){
                            $curval = strtr($v->content(), $metadata);
                            if(!empty($metadataexists['noexists']) && $data['actionifmdnexist'] == 'ignore'){
                                foreach($metadataexists['noexists'] as $term){
                                    $clearcontent[$term] = '';
                                }
                                $curval = strtr($curval, $clearcontent);
                            }
                        }elseif($key == 'required'){
                            $curval = $v->required();
                        }elseif($key == 'reconciliation'){
                            $curval = 'agree';
                        }elseif($key == 'need'){
                            $curval = json_encode($cdata['required_inputs'], JSON_UNESCAPED_UNICODE);
                        }elseif($key == 'data'){
                            $curval = json_encode($metadata, JSON_UNESCAPED_UNICODE);
                        }elseif($key == 'name'){
                            $curval = $v->name();
                        }elseif($key == 'conforms'){
                            $curval = $v->id();
                        }
                    }
                    $updata[$prop][$i]['@annotation'][$curprop][0] = [
                        '@language' => $tplVal->getDefaultLang(),
                        '@value' => $curval,
                        'is_public' => $tplVal->getIsPrivate() ? '0' : '1',
                        'type' => $tplVal->getDataType() ? join(',', $tplVal->getDataType()) : 'literal',
                        'property_id' => $tplVal->getProperty()->getId(),
                        // 'property_term' => $curprop
                    ];
                }
                
                $tplProp = $this->getTemplateForProp($item, $this->getSets('items_review_property_of_common'));
                if($tplProp){
                    $updata[$prop][$i]['@language'] = $tplProp->defaultLang();
                    $updata[$prop][$i]['@value'] = $this->getStrConf('tpl_str_msg_contract', [$v->name(), $this->translate('agree'), $signer->name(), $dt]);
                    $updata[$prop][$i]['is_public'] = $tplProp->isPrivate() ? '0' : '1';
                    $updata[$prop][$i]['type'] = $tplProp->dataTypes() ? join(',', $tplProp->dataTypes()) : 'literal';
                    $updata[$prop][$i]['property_id'] = $tplProp->property()->id();
                }else{
                    return 'tplproperror';
                }
                $i++;
            }

            if($this->getConf('developing')){
                return $updata;
            }
            if((!empty($metadataexists['noexists']) && $data['actionifmdnexist'] == 'ignore') || empty($metadataexists['noexists'])){
                $response = $this->getApiManager()->update('items', $item->id(), $updata);
                if($response){
                    return 'succes';
                }else{
                    return 'fail';
                }
            }else{
                return 'metadataerror';
            }
        }
        return 'noupdate';

    }
    
    private function doSignContracts($data)
    {

        $result = [];
        $needsign = [];
        $nccontract = [];
        $ncreconciliation = [];
        $nctpl = [];
        $ncsigner = [];
        $ncother = [];

        foreach ($data['resource_ids'] as $Id) {
            $item = $this->getApiManager()->read('items', $Id)->getContent();
            if(!empty($data['signcontractsassigned'])){
                // $cont = $this->getContracts($item);
                if(!empty($data['signasowner'])){
                    $contracts = $this->getListContracts($item, True, True);
                }else{
                    $contracts = $this->getListContracts($item);
                }
            }else{
                $contracts = $this->getListContracts($data['selected_contracts']);
            }

            $values = $item->values();
            $owner = $item->owner();

            if(!empty($values[$data['items_review_property_of_common']])){
                foreach($values[$data['items_review_property_of_common']]['values'] as $v){
                    $a = $v->valueAnnotation();
                    if(!empty($a)){
                        $avalues = $a->values();
                        
                        if(!empty($avalues[$data['items_review_property_of_contract_conforms']]['values'][0])){
                            $conforms = $avalues[$data['items_review_property_of_contract_conforms']]['values'][0]->value();
                            // $result['conforms'][$Id][] = $conforms;

                            // $key = $this->getIndPropContr($contracts, $conforms);

                            // if(!empty($key)){
                                // $result['keys'][] = $key;
                            // }

                            if(!empty($contracts[$conforms])){

                            
                            // $cdata = $contracts[$conforms];
                            // $metadata = $this->getValContractByProp($item, array_keys($cdata['required_inputs']));
                            // $result['metadata'][] = $metadata;

                                if(!empty($avalues[$data['items_review_property_of_contracts']])){
                                }else{
                                    $nccontract[] = $Id;
                                    $needsign[] = $Id;
                                }

                                if(!empty($avalues[$data['items_review_property_of_contract_timestamp']])){
                                }else{
                                    $result['items_review_property_of_contract_timestamp'][] = $Id;
                                    $needsign[] = $Id;
                                }

                                if(!empty($avalues[$data['items_review_property_of_contract_reconciliation']])){
                                }else{
                                    $ncreconciliation[] = $Id;
                                    $needsign[] = $Id;
                                }

                                if(!empty($avalues[$data['items_review_property_of_contract_required']])){
                                }else{
                                    $ncother[] = $Id;
                                    $needsign[] = $Id;
                                }

                                if(!empty($avalues[$data['items_review_property_of_contract_data']])){
                                }else{
                                    $ncother[] = $Id;
                                    $needsign[] = $Id;
                                }
                                if(!empty($avalues[$data['items_review_property_of_contract_need']])){
                                }else{
                                    $ncother[] = $Id;
                                    $needsign[] = $Id;
                                }
                                if(!empty($avalues[$data['items_review_property_of_contract_name']])){
                                }else{
                                    $ncother[] = $Id;
                                    $needsign[] = $Id;
                                    // echo $avalues[$data['items_review_property_of_contract_name']]['values'][0].' | ';
                                }

                                if(!empty($avalues[$data['items_review_property_of_contract_signed']])){

                                    if(!empty($data['signasowner'])){
                                        // echo $owner->name().' | ';
                                        $signer = $owner->id();
                                    }else{
                                        $signer = $this->getUserEntry($this->getCurrentUserID());
                                        // echo $signer->getName().' | ';
                                    }

                                }else{
                                    $ncsigner[] = $Id;
                                    $needsign[] = $Id;
                                }

                            }else{
                                $nctpl[] = $Id;
                                $needsign[] = $Id;    
                            }
                        }else{
                            $nctpl[] = $Id;
                            $needsign[] = $Id;
                        }
                    }else{
                        $needsign[] = $Id;
                    }
                }
            }else{
                $needsign[] = $Id;
            }

            $signed = Null;
            if($data['actionsign'] == 'all'){
                $signed = $this->signingContracts($data, $item, $contracts);
            }
            if($data['actionsign'] == 'only'){
                if(in_array($Id, $needsign)){
                    $signed = $this->signingContracts($data, $item, $contracts);
                }
            }
            if(!empty($signed)){
                if(is_string($signed)){
                    $result['signing'][$signed][] = $Id;
                }else{
                    $result['signing'][$Id] = $signed;
                }            
            }
        }

        $result['nocontracts'] = array_unique($nctpl);
        $result['contracts'] = array_unique($nccontract);
        $result['contreconciliation'] = array_unique($ncreconciliation);
        $result['contsigned'] = array_unique($ncsigner);
        $result['otherpropertyofcont'] = array_unique($ncother);
        $result['needsign'] = array_unique($needsign);
        return $result;

    }

}
