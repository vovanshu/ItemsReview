<?php declare(strict_types=1);
namespace ItemsReview\Controller\Admin;

// use RolesManager\Form\RoleAddForm;
// use RolesManager\Form\RoleModForm;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\JsonModel;
use Laminas\View\Model\ViewModel;
use Omeka\Form\ConfirmForm;
use Omeka\Form\Element\PropertySelect;
// use Omeka\Form\VocabularyForm;
use Omeka\Stdlib\Message;
use Omeka\Mvc\Exception;
use Omeka\Module\Exception\ModuleCannotInstallException;
use Laminas\Form\Form;
use Laminas\Form\Element;
use Common\Form\Element as CommonElement;
use ItemsReview\TraitGeneral;

// use Omeka\Form\ModuleStateChangeForm;

// use Omeka\Module\Manager as OmekaModuleManager;
// use Laminas\ModuleManager\ModuleManager;


// use Laminas\View\Renderer\PhpRenderer;
// use Omeka\Stdlib\RdfImporter;

class SettingsController extends AbstractActionController
{

    use TraitGeneral;

    public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function updoctrineAction()
    {

        if ($this->isAppDevMode() && $this->userIsAllowed('ItemsReview\Controller\Admin\SettingsController', 'updoctrine')){
            $params = [
                'process' => 'UpdateDoctrine',
            ];
            $this->jobDispatcher()->dispatch(\ItemsReview\Job\UpdateDoctrine::class, $params);
            $message = new Message(
                'Update Doctrine Module add to Jobs.' // @translate
            );
            $this->messenger()->addSuccess($message);
        }else{
            $message = new Message(
                'Update Doctrine Module not allowed.' // @translate
            );
            $this->messenger()->addError($message);
        }
        return $this->redirect()->toRoute('admin/item-review-settings', ['action' => 'edit']);

    }


    public function uplocaletplAction()
    {

        if ($this->isAppDevMode() && $this->userIsAllowed('ItemsReview\Controller\Admin\SettingsController', 'uplocaletpl')){
            $params = [
                'process' => 'UpdateLocaleTemplate',
            ];
            $this->jobDispatcher()->dispatch(\ItemsReview\Job\UpdateLocaleTemplate::class, $params);
            $message = new Message(
                'Update Locale template add to Jobs.' // @translate
            );
            $this->messenger()->addSuccess($message);
        }else{
            $message = new Message(
                'Update Locale template not allowed.' // @translate
            );
            $this->messenger()->addError($message);
        }
        return $this->redirect()->toRoute('admin/item-review-settings', ['action' => 'edit']);

    }

    public function editAction()
    {

        $form = $this->getForm(Form::class);
        $roles = $this->getAcl()->getRoleLabels();

        $form
            ->add([
                'name' => 'items_review_roles_reviewers',
                'type' => 'select',
                'options' => [
                    'label' => 'Reviewers', // @translate
                    'value_options' => $roles,
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_roles_reviewers',
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select roles…', // @translate
                    'value' => $this->getSets('items_review_roles_reviewers')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_list_contributors_is',
                'type' => 'radio',
                'options' => [
                    'label' => 'List contributors is', // @translate
                    'value_options' => [
                        'list' => 'Specify below', // @translate
                        'exclude' => 'Apply for other but set exclude (reviewers always excluded)', // @translate
                        // '' // ''
                    ],
                ],
                'attributes' => [
                    'id' => 'items_review_list_contributors_is',
                    'value' => $this->getSets('items_review_list_contributors_is')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_roles_contributors',
                'type' => 'select',
                'options' => [
                    'label' => 'List contributors (excludes)', // @translate
                    'value_options' => $roles,
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_roles_contributors',
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select roles…', // @translate
                    'value' => $this->getSets('items_review_roles_contributors')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_sending_notification',
                'type' => 'checkbox',
                'options' => [
                    'label' => 'Sending mail notification', // @translate
                    'checked_value' => 'true',
                    'unchecked_value' => 'false',
                ],
                'attributes' => [
                    'id' => 'items_review_sending_notification',
                    'value' => $this->getSets('items_review_sending_notification')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_deny_edit_for_contributors',
                'type' => 'radio',
                'options' => [
                    'label' => 'Deny items edit for contributors', // @translate
                    'value_options' => $this->getConf('ops_denyedit'),
                ],
                'attributes' => [
                    'id' => 'items_review_deny_edit_for_contributors',
                    'value' => $this->getSets('items_review_deny_edit_for_contributors')
                ],
            ]);


        $form->add([
            'name' => 'items_review_save_date_created',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date created Item', // @translate
                'info' => 'Select property for save date Item when was created.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_save_date_created',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_created'),
            ],
        ]);
        $form->add([
            'name' => 'items_review_save_date_updated',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date updated Item', // @translate
                'info' => 'Select property for save date Item when was updated.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_save_date_updated',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_updated'),
            ],
        ]);
        $form->add([
            'name' => 'items_review_save_date_available',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date available Item', // @translate
                'info' => 'Select property for save date Item when was available.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_save_date_available',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_available'),
            ],
        ]);
        $form->add([
            'name' => 'items_review_save_date_submitted',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date submitted Item', // @translate
                'info' => 'Select property for save date Item when was submitted.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_save_date_submitted',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_submitted'),
            ],
        ]);
        $form->add([
            'name' => 'items_review_save_date_accepted',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date accepted Item', // @translate
                'info' => 'Select property for save date Item when was accepted.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_save_date_accepted',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_accepted'),
            ],
        ]);

        $form
            ->add([
                'name' => 'items_review_show_contracts',
                'type' => 'radio',
                'options' => [
                    'label' => 'Show contracts', // @translate
                    'value_options' => $this->getConf('ops_showcontracts'),
                ],
                'attributes' => [
                    'id' => 'items_review_show_contracts',
                    'value' => $this->getSets('items_review_show_contracts')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_require_contracts_from_reviewers',
                'type' => 'radio',
                'options' => [
                    'label' => 'Required contracts from reviewers', // @translate
                    'value_options' => $this->getConf('ops_contracts'),
                ],
                'attributes' => [
                    'id' => 'items_review_require_contracts_from_reviewers',
                    'required' => false,
                    'value' => $this->getSets('items_review_require_contracts_from_reviewers')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_defaults_contracts_for_reviewers',
                'type' => 'select',
                'options' => [
                    'label' => 'Defaults contracts for reviewers', // @translate
                    'value_options' => $this->getContractsOps(),
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_defaults_contracts_for_reviewers',
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select contracts…', // @translate
                    'value' => $this->getSets('items_review_defaults_contracts_for_reviewers')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_require_contracts_from_contributors',
                'type' => 'radio',
                'options' => [
                    'label' => 'Required contracts from contributors', // @translate
                    'value_options' => $this->getConf('ops_contracts'),
                ],
                'attributes' => [
                    'id' => 'items_review_require_contracts_from_contributors',
                    'required' => false,
                    'value' => $this->getSets('items_review_require_contracts_from_contributors')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_defaults_contracts_for_contributors',
                'type' => 'select',
                'options' => [
                    'label' => 'Defaults contracts for contributors', // @translate
                    'value_options' => $this->getContractsOps(),
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_defaults_contracts_for_contributors',
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select contracts…', // @translate
                    'value' => $this->getSets('items_review_defaults_contracts_for_contributors')
                ],
            ]);
        $form
            ->add([
                'name' => 'items_review_use_defaults_contracts',
                'type' => 'radio',
                'options' => [
                    'label' => 'Use default contracts', // @translate
                    'value_options' => $this->getConf('ops_usedefscontracts'),
                ],
                'attributes' => [
                    'id' => 'items_review_use_defaults_contracts',
                    'required' => false,
                    'value' => $this->getSets('items_review_use_defaults_contracts')
                ],
            ]);


        $form->add([
                'name' => 'items_review_template_annotations_contracts',
                'type' => CommonElement\OptionalResourceSelect::class,
                'options' => [
                    'label' => 'Template for contract annotations', // @translate
                    'disable_group_by_owner' => true,
                    'prepend_value_options' => [
                        '' => '[None]', // @translate
                    ],
                    'resource_value_options' => [
                        'resource' => 'resource_templates',
                        'query' => ['resource' => 'value_annotations'],
                        'option_text_callback' => fn ($resourceTemplate) => $resourceTemplate->label(),
                    ],
                ],
                'attributes' => [
                    'id' => 'items_review_template_annotations_contracts',
                    'class' => 'chosen-select setting',
                    // 'data-setting-key' => 'value_annotations_template',
                    'value' => $this->getSets('items_review_template_annotations_contracts'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_common',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save general info of contracts', // @translate
                    'info' => 'Select property for save general info of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_common',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_common'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contracts',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contracts', // @translate
                    'info' => 'Select property for save of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contracts',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contracts'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_timestamp',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save timestamp of contracts', // @translate
                    'info' => 'Select property for save timestamp of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_timestamp',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_timestamp'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_reconciliation',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract reconciliation', // @translate
                    'info' => 'Select property for save of contract reconciliation.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_reconciliation',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_reconciliation'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_required',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract required', // @translate
                    'info' => 'Select property for save of contract required.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_required',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_required'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_data',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract data', // @translate
                    'info' => 'Select property for save of contract data.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_data',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_data'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_need',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract need', // @translate
                    'info' => 'Select property for save of contract need.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_need',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_need'),
                ],
            ]);


        $form->add([
                'name' => 'items_review_property_of_contract_name',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract name', // @translate
                    'info' => 'Select property for save of contract name.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_name',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_name'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_signed',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract signer', // @translate
                    'info' => 'Select property for save of contract signer.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_signed',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_signed'),
                ],
            ]);

        $form->add([
                'name' => 'items_review_property_of_contract_conforms',
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract conforms', // @translate
                    'info' => 'Select property for save of contract conforms.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => 'items_review_property_of_contract_conforms',
                    'class' => 'chosen-select',
                    'value' => $this->getSets('items_review_property_of_contract_conforms'),
                ],
            ]);

        $request = $this->getRequest();
        if ($request->isPost()) {
            $post = $request->getPost()->toArray();
            foreach($this->getConf('settings') as $key => $defval){
                if(isset($post[$key])){
                    $this->setSets($key, $post[$key]);
                }
            }
            $message = new Message(
                'Settings save successfully.' // @translate
            );
            $message->setEscapeHtml(false);
            $this->messenger()->addSuccess($message);
            return $this->redirect()->refresh();
        }

        $view = new ViewModel;
        $view->setVariable('form', $form);
        return $view;

    }

    
    public function backupsAction()
    {

        $path = $this->getConf('backups');
        $list = glob($path.'*.sql');
        $view = new ViewModel;
        $view->setVariable('list', $list);
        return $view;

    }

    public function backupingAction()
    {

        $settings = $this->getConf('settings');
        $tables = ['items_review_contracts', 'items_review_queries', 'items_review_status'];
        $path = $this->getConf('backups');
        $r = $this->backuping_data($settings, $tables, $path);
        $view = new ViewModel;
        $view->setVariable('result', $r);
        return $view;

    }
    
    public function restoreAction()
    {

        $name = $this->params('name');
        $path = $this->getConf('backups');
        if(file_exists($path.$name)){
            $sql = "SET FOREIGN_KEY_CHECKS=0;";
            $sql .= file_get_contents($path.$name);
            $sql .= "SET FOREIGN_KEY_CHECKS=1;";
            try{
                $result = $this->getConnection()->executeStatement($sql);
                $this->messenger()->addSuccess('Restore successfully.'); // @translate
            }catch(\Exception $e){
                $this->getLogger()->err((string) $e);
                $this->messenger()->addError('Restore failed!'); // @translate
            }
        }else{
            $this->messenger()->addError('Restore failed - file no found!'); // @translate
        }
        return $this->redirect()->toRoute('admin/item-review-settings', ['action' => 'backups']);
    }

    public function restoreConfirmAction()
    {

        $name = $this->params('name');
        $path = $this->getConf('backups');
        $info = $this->infoAboutBackup($path.$name);
        $form = $this->getForm(ConfirmForm::class);
        $form = $this->getForm(ConfirmForm::class);
        $form->setAttribute('action', $this->url()->fromRoute('admin/item-review-settings', ['action' => 'restore', 'name' => $name]));
        $view = new ViewModel();
        $view->setVariable('form', $form);
        $view->setVariable('file', $name);
        $view->setVariable('info', $info);
        $view->setTemplate('items-review/admin/settings/restore-confirm');
        return $view->setTerminal(true);

    }

    public function deleteAction()
    {

        if ($this->getRequest()->isPost()) {
            $form = $this->getForm(ConfirmForm::class);
            $form->setData($this->getRequest()->getPost());
            if ($form->isValid()) {
                $name = $this->params('name');
                $path = $this->getConf('backups');
                if (unlink($path.$name)) {
                    $this->messenger()->addSuccess('File backup successfully deleted.'); // @translate
                }
            } else {
                $this->messenger()->addFormErrors($form);
            }
        }
        return $this->redirect()->toRoute('admin/item-review-settings', ['action' => 'backups']);

    }

    public function deleteConfirmAction()
    {

        $name = $this->params('name');
        $path = $this->getConf('backups');
        $info = $this->infoAboutBackup($path.$name);
        $form = $this->getForm(ConfirmForm::class);
        $form->setAttribute('action', $this->url()->fromRoute('admin/item-review-settings', ['action' => 'delete', 'name' => $name]));
        $view = new ViewModel();
        $view->setVariable('form', $form);
        $view->setVariable('file', $name);
        $view->setVariable('info', $info);
        $view->setTemplate('items-review/admin/settings/delete-confirm');
        return $view->setTerminal(true);

    }

    public function detailsAction()
    {

        $name = $this->params('name');
        $path = $this->getConf('backups');
        $info = $this->infoAboutBackup($path.$name);
        $view = new ViewModel();
        $view->setVariable('file', $name);
        $view->setVariable('info', $info);
        return $view->setTerminal(true);

    }

    private function infoAboutBackup($file)
    {

        $content = file_get_contents($file);
        if(stripos($content, 'Begin backup DB') !== False){
            $rc = explode("--\n--  Begin backup DB\n\n\n", $content);
            $r = strtr($rc[0], ["\n" => '<br>', '--' => '']);
        }else{
            $r = 'Information about backup no foud!';
        }
        return $r;

    }

    private function backuping_data($settings, $tables, $path) 
    {

        $time_zone = $this->getSets('time_zone');
        date_default_timezone_set($time_zone);
        $r['timestamp'] = $timestamp = date('Y-m-d H:i:s');
        $dest = $path.date('Y-m-d-H-i-s').'.sql';

        $reader = new \Laminas\Config\Reader\Ini;
        $db = $reader->fromFile(OMEKA_PATH . '/config/database.ini');

        $link = mysqli_connect($db['host'],$db['user'],$db['password'], $db['dbname']);
        mysqli_query($link, "SET NAMES 'utf8'");

        $result = '';
        $result .= "--\n-- Backup Settings\n--\n\n";

        $oi = 1;
        foreach($settings as $name => $defval){
            $value = $this->getSets($name);
            if(!empty($value)){
                if(is_array($value)){
                    $value = json_encode($value);
                }elseif(is_string($value)){
                    $value = strtr($value, ["\r"=> '\r', "\n"=> '\n']);
                    $value = '"'.$value.'"';
                }
                $value = addslashes($value);
                $result .= "DELETE FROM `setting` WHERE `id` = '$name';\n";
                $result .= "INSERT INTO setting VALUES('$name', '$value');\n";
                $totalCount['Settings'] = $oi;
                $oi++;
            }
        }
        $result.="\n\n\n";
        
        foreach($tables as $table)
        {

            $rc = mysqli_query($link, "SELECT * FROM `$table`;");
            $num_fields = mysqli_num_fields($rc);
            $num_rows = mysqli_num_rows($rc);

            $result.= "--\n-- Backup table $table\n--\n\n";
            $result.= 'DROP TABLE IF EXISTS '.$table.';';

            $createTable = mysqli_fetch_row(mysqli_query($link, "SHOW CREATE TABLE `$table`;"));
            $result.= "\n\n".$createTable[1].";\n\n";
            $counter = 1;

            //Over tables
            for ($i = 0; $i < $num_fields; $i++){
            //Over rows
                while($row = mysqli_fetch_row($rc)){   
                    if($counter == 1){
                        $result.= 'INSERT INTO '.$table.' VALUES(';
                    } else{
                        $result.= '(';
                    }

                    //Over fields
                    for($j=0; $j<$num_fields; $j++) 
                    {
                        if(is_string($row[$j])){
                            $row[$j] = addslashes($row[$j]);
                            $row[$j] = str_replace("\n","\\n",$row[$j]);
                        }
                        if(isset($row[$j])) {
                            $result.= '"'.$row[$j].'"' ;
                        }else{
                            $result.= '""';
                        }
                        if($j<($num_fields-1)){
                            $result.= ',';
                        }
                    }

                    if($num_rows == $counter){
                        $result.= ");\n";
                    } else{
                        $result.= "),\n";
                    }
                    $counter++;
                }
                $totalCount[$table] = $counter-1;
            }
            $result.="\n\n\n";
        }

        $head = "--    Info about Backup\n--\n--   Timestampe = $timestamp\n\n--   Total count\n";
        foreach($totalCount as $k => $v){
            $r[$k] = $v;
            $head .= "--   $k = $v\n";
        }
        $head .= "--\n--  Begin backup DB\n\n\n";

        $result = $head.$result;
        if(!file_exists($path)){
            mkdir($path, 0755, True);
        }
        if(!file_exists(dirname($path).'/.htaccess')){
            file_put_contents(dirname($path).'/.htaccess', "
<IfModule mod_authz_core.c>
    Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
    Order Allow,Deny
    Deny from all
</IfModule>
");
        }
        file_put_contents($dest, $result);
        return $r;

    }

}
