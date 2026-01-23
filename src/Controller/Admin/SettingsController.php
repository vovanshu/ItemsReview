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
use Common\Form\Element as CommonElement;
use ItemsReview\Common;

// use Omeka\Form\ModuleStateChangeForm;
use Omeka\Module\Exception\ModuleCannotInstallException;
// use Omeka\Module\Manager as OmekaModuleManager;
// use Laminas\ModuleManager\ModuleManager;
use Omeka\Mvc\Exception;
use Laminas\Form\Form;
use Laminas\Form\Element;

// use Common\Form\Element as CommonElement;

// use Laminas\View\Renderer\PhpRenderer;
// use Omeka\Stdlib\RdfImporter;

class SettingsController extends AbstractActionController
{

    use Common;

    public function __construct($serviceLocator = Null, $requestedName = Null, $options = Null)
    {
        $this->setServiceLocator($serviceLocator);
    }

    public function updoctrineAction()
    {

        if($this->getConf('developing')){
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

    public function editAction()
    {

        $form = $this->getForm(Form::class);
        $roles = $this->getAcl()->getRoleLabels();
        // $common = $this->getPluginManager()->get('ItemsReviewCommon');

        // $this->connection = $this->services->get('Omeka\Connection');
        // $this->apiManager = $this->services->get('Omeka\ApiManager');
        // $this->acl = $this->services->get('Omeka\Acl');
        // $this->settings = $this->services->get('Omeka\Settings');
        // $this->config = $this->services->get('Config');
        // $configs = $this->config['ItemsReview']['config'];
        // $options = $configs['options'];

        $form
            ->add([
                'name' => $this->getOps('reviewers'),
                'type' => 'select',
                'options' => [
                    'label' => 'Reviewers', // @translate
                    'value_options' => $roles,
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('reviewers'),
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select roles…', // @translate
                    'value' => $this->getSets('reviewers')
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('listcontributorsis'),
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
                    'id' => $this->getOps('listcontributorsis'),
                    'value' => $this->getSets('listcontributorsis') ? $this->getSets('listcontributorsis') : 'list'
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('contributors'),
                'type' => 'select',
                'options' => [
                    'label' => 'List contributors (excludes)', // @translate
                    'value_options' => $roles,
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('contributors'),
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select roles…', // @translate
                    'value' => $this->getSets('contributors')
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('sendingnotification'),
                'type' => 'checkbox',
                'options' => [
                    'label' => 'Sending mail notification', // @translate
                    '' // ''
                ],
                'attributes' => [
                    'id' => $this->getOps('sendingnotification'),
                    'value' => $this->getSets('sendingnotification')
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('denyeditforcontributors'),
                'type' => 'radio',
                'options' => [
                    'label' => 'Deny items edit for contributors', // @translate
                    'value_options' => $this->getConf('ops_denyedit'),
                ],
                'attributes' => [
                    'id' => $this->getOps('denyeditforcontributors'),
                    'value' => $this->getSets('denyeditforcontributors') ? $this->getSets('denyeditforcontributors') : 'never'
                ],
            ]);


        $form->add([
            'name' => $this->getOps('savedatecreated'),
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date created Item', // @translate
                'info' => 'Select property for save date Item when was created.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => $this->getOps('savedatecreated'),
                'class' => 'chosen-select',
                'value' => $this->getSets('savedatecreated'),
            ],
        ]);
        $form->add([
            'name' => $this->getOps('savedateupdated'),
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date updated Item', // @translate
                'info' => 'Select property for save date Item when was updated.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => $this->getOps('savedateupdated'),
                'class' => 'chosen-select',
                'value' => $this->getSets('savedateupdated'),
            ],
        ]);
        $form->add([
            'name' => $this->getOps('savedateavailable'),
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date available Item', // @translate
                'info' => 'Select property for save date Item when was available.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => $this->getOps('savedateavailable'),
                'class' => 'chosen-select',
                'value' => $this->getSets('savedateavailable'),
            ],
        ]);
        $form->add([
            'name' => $this->getOps('savedatesubmitted'),
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date submitted Item', // @translate
                'info' => 'Select property for save date Item when was submitted.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => $this->getOps('savedatesubmitted'),
                'class' => 'chosen-select',
                'value' => $this->getSets('savedatesubmitted'),
            ],
        ]);
        $form->add([
            'name' => $this->getOps('savedateaccepted'),
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Save date accepted Item', // @translate
                'info' => 'Select property for save date Item when was accepted.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => $this->getOps('savedateaccepted'),
                'class' => 'chosen-select',
                'value' => $this->getSets('savedateaccepted'),
            ],
        ]);

        $form
            ->add([
                'name' => $this->getOps('showcontracts'),
                'type' => 'radio',
                'options' => [
                    'label' => 'Show contracts', // @translate
                    'value_options' => $this->getConf('ops_showcontracts'),
                ],
                'attributes' => [
                    'id' => $this->getOps('showcontracts'),
                    'value' => $this->getSets('showcontracts') ? $this->getSets('showcontracts') : 'everywhere'
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('requirecfr'),
                'type' => 'radio',
                'options' => [
                    'label' => 'Required contracts from reviewers', // @translate
                    'value_options' => $this->getConf('ops_contracts'),
                ],
                'attributes' => [
                    'id' => $this->getOps('requirecfr'),
                    'required' => false,
                    'value' => $this->getSets('requirecfr') ? $this->getSets('requirecfr') : '0'
                ],
            ]);
        $form
            ->add([
                'name' =>$this->getOps('defscontractsforreviewers'),
                'type' => 'select',
                'options' => [
                    'label' => 'Defaults contracts for reviewers', // @translate
                    'value_options' => $this->getContractsOps(),
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('defscontractsforreviewers'),
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select contracts…', // @translate
                    'value' => $this->getSets('defscontractsforreviewers')
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('requirecfc'),
                'type' => 'radio',
                'options' => [
                    'label' => 'Required contracts from contributors', // @translate
                    'value_options' => $this->getConf('ops_contracts'),
                ],
                'attributes' => [
                    'id' => $this->getOps('requirecfc'),
                    'required' => false,
                    'value' => $this->getSets('requirecfc') ? $this->getSets('requirecfc') : '0'
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('defscontractsforcontributors'),
                'type' => 'select',
                'options' => [
                    'label' => 'Defaults contracts for contributors', // @translate
                    'value_options' => $this->getContractsOps(),
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('defscontractsforcontributors'),
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select contracts…', // @translate
                    'value' => $this->getSets('defscontractsforcontributors')
                ],
            ]);
        $form
            ->add([
                'name' => $this->getOps('usedefscontracts'),
                'type' => 'radio',
                'options' => [
                    'label' => 'Use default contracts', // @translate
                    'value_options' => $this->getConf('ops_usedefscontracts'),
                ],
                'attributes' => [
                    'id' => $this->getOps('usedefscontracts'),
                    'required' => false,
                    'value' => $this->getSets('usedefscontracts') ? $this->getSets('usedefscontracts') : 'ifnotset'
                ],
            ]);


        $form->add([
                'name' => $this->getOps('tplcontrannot'),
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
                    'id' => $this->getOps('tplcontrannot'),
                    'class' => 'chosen-select setting',
                    // 'data-setting-key' => 'value_annotations_template',
                    'value' => $this->getSets('tplcontrannot'),
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcommon'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save general info of contracts', // @translate
                    'info' => 'Select property for save general info of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcommon'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcommon') ? $this->getSets('propertyofcommon') : 'dcterms:rights',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontracts'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contracts', // @translate
                    'info' => 'Select property for save of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontracts'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontracts') ? $this->getSets('propertyofcontracts') : 'dcterms:license',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontdt'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save timestamp of contracts', // @translate
                    'info' => 'Select property for save timestamp of contracts.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontdt'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontdt') ? $this->getSets('propertyofcontdt') : 'dcterms:dateCopyrighted',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontreconciliation'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract reconciliation', // @translate
                    'info' => 'Select property for save of contract reconciliation.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontreconciliation'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontreconciliation') ? $this->getSets('propertyofcontreconciliation') : 'dcterms:relation',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontrequired'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract required', // @translate
                    'info' => 'Select property for save of contract required.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontrequired'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontrequired') ? $this->getSets('propertyofcontrequired') : 'dcterms:requires',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontdata'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract data', // @translate
                    'info' => 'Select property for save of contract data.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontdata'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontdata') ? $this->getSets('propertyofcontdata') : 'dcterms:tableOfContents',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontneed'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract need', // @translate
                    'info' => 'Select property for save of contract need.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontneed'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontneed') ? $this->getSets('propertyofcontneed') : 'dcterms:isRequiredBy',
                ],
            ]);


        $form->add([
                'name' => $this->getOps('propertyofcontname'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract name', // @translate
                    'info' => 'Select property for save of contract name.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontname'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontname') ? $this->getSets('propertyofcontname') : 'dcterms:title',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontsigned'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract signer', // @translate
                    'info' => 'Select property for save of contract signer.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontsigned'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontsigned') ? $this->getSets('propertyofcontsigned') : 'dcterms:rightsHolder',
                ],
            ]);

        $form->add([
                'name' => $this->getOps('propertyofcontconforms'),
                'type' => PropertySelect::class,
                'options' => [
                    'label' => 'Property for save of contract conforms', // @translate
                    'info' => 'Select property for save of contract conforms.', // @translate
                    'term_as_value' => true,
                ],
                'attributes' => [
                    'id' => $this->getOps('propertyofcontconforms'),
                    'class' => 'chosen-select',
                    'value' => $this->getSets('propertyofcontconforms') ? $this->getSets('propertyofcontconforms') : 'dcterms:conformsTo',
                ],
            ]);

        $request = $this->getRequest();
        if ($request->isPost()) {
            $post = $request->getPost()->toArray();
            foreach($this->getConf('options') as $key){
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

        $options = $this->getConf('options');
        $tables = ['items_review_contracts', 'items_review_queries', 'items_review_status'];
        $path = $this->getConf('backups');
        $r = $this->backuping_data($options, $tables, $path);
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

    private function backuping_data($options, $tables, $path) 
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
        foreach($options as $key => $name){
            $value = $this->getSets($key);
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
