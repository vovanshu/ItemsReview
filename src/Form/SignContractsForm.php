<?php declare(strict_types=1);

namespace ItemsReview\Form;

use Laminas\Form\Element;
use Laminas\Form\Form;
// use Omeka\Form\Element;
use Interop\Container\ContainerInterface;
use Laminas\EventManager\EventManagerAwareTrait;
use Laminas\EventManager\Event;
use Omeka\Permissions\Acl;
use Omeka\Form\Element\PropertySelect;
use Common\Form\Element as CommonElement;
use ItemsReview\TraitGeneral;

class SignContractsForm extends Form
{

    use EventManagerAwareTrait;
    use TraitGeneral;

    public function __construct($serviceLocator)
    {

        $this->setServiceLocator($serviceLocator);
        parent::__construct();

    }

    public function init(): void
    {

        $this->setAttribute('id', 'sign-contracts-form');

        $this->add([
            'name' => 'actionsign',
            'type' => 'radio',
            'options' => [
                'label' => 'Signing contracts', // @translate
                'value_options' => [
                    'check' => 'Check',
                    'only' => 'Only has not it',
                    'all' => 'All',
                ],
            ],
            'attributes' => [
                'id' => 'actionsign',
                'required' => false,
                'value' => 'check'
            ],
        ]);

        $this->add([
            'name' => 'doinjob',
            'type' => 'radio',
            'options' => [
                'label' => 'Do signing', // @translate
                'value_options' => [
                    'no' => 'Do immediately',
                    'yes' => 'Do in background jobs',
                ],
            ],
            'attributes' => [
                'id' => 'doinjob',
                'required' => false,
                'value' => 'no'
            ],
        ]);

        $this->add([
            'name' => 'itemsbyjob',
            'type' => 'text',
            'options' => [
                'label' => 'Items by job', // @translate
            ],
            'attributes' => [
                'id' => 'itemsbyjob',
                'required' => false,
                'value' => '500'
            ],
        ]);

        $this->add([
            'name' => 'selected_contracts',
            'type' => 'select',
            'options' => [
                'label' => 'Defaults contracts for signing', // @translate
                'value_options' => $this->getContractsOps(),
                'use_hidden_element' => true,
            ],
            'attributes' => [
                'id' => 'selected_contracts',
                'multiple' => true,
                'required' => true,
                'class' => 'chosen-select',
                'data-placeholder' => 'Select contracts…', // @translate
            ],
        ]);

        $this->add([
            'name' => 'signasowner',
            'type' => 'checkbox',
            'options' => [
                'label' => 'Sign as Owner', // @translate
                '' // ''
            ],
            'attributes' => [
                'id' => 'signasowner',
                'value' => 1,
            ],
        ]);

        $this->add([
            'name' => 'signcontractsassigned',
            'type' => 'checkbox',
            'options' => [
                'label' => 'Sign contracts assigned for owners', // @translate
                '' // ''
            ],
            'attributes' => [
                'id' => 'signcontractsassigned',
                'value' => 1,
            ],
        ]);

        $this->add([
            'name' => 'itemsbepublic',
            'type' => 'checkbox',
            'options' => [
                'label' => 'Items will be public', // @translate
                'info' => 'If checked, the items will be publicly accessible, if not, they will not be changed.', // @translate
                '' // ''
            ],
            'attributes' => [
                'id' => 'itemsbepublic',
                'value' => 0,
            ],
        ]);

        $this->add([
            'name' => 'actionifmdnexist',
            'type' => 'radio',
            'options' => [
                'label' => 'Action if metada no exists', // @translate
                'value_options' => [
                    'reaction' => 'Need actions (creating lists)',
                    'ignore' => 'Ignore (leave empty)',
                ],
            ],
            'attributes' => [
                'id' => 'actionifmdnexist',
                'required' => false,
                'value' => 'reaction'
            ],
        ]);
        
        $this->add([
            'name' => 'signdtfrom',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Sining timestamp', // @translate
                'info' => 'Select property for timestamp of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontdt',
                'class' => 'chosen-select',
                'value' => $this->getSets('savedatesubmitted') ? $this->getSets('savedatesubmitted') : 'dcterms:dateSubmitted',
            ],
        ]);

        $this->add([
            'name' => 'tplcontrannot',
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
                'id' => 'tplcontrannot',
                'class' => 'chosen-select setting',
                'required' => true,
                // 'data-setting-key' => 'value_annotations_template',
                'value' => $this->getSets('tplcontrannot'),
            ],
        ]);

        $this->add([
            'name' => 'propertyofcommon',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save general info of contracts', // @translate
                'info' => 'Select property for save general info of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcommon',
                'class' => 'chosen-select',
                'required' => true,
                'value' => $this->getSets('propertyofcommon') ? $this->getSets('propertyofcommon') : 'dcterms:rights',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontracts',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contracts', // @translate
                'info' => 'Select property for save of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontracts',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontracts') ? $this->getSets('propertyofcontracts') : 'dcterms:license',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontdt',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save timestamp of contracts', // @translate
                'info' => 'Select property for save timestamp of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontdt',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontdt') ? $this->getSets('propertyofcontdt') : 'dcterms:dateCopyrighted',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontreconciliation',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract reconciliation', // @translate
                'info' => 'Select property for save of contract reconciliation.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontreconciliation',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontreconciliation') ? $this->getSets('propertyofcontreconciliation') : 'dcterms:relation',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontrequired',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract required', // @translate
                'info' => 'Select property for save of contract required.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontrequired',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontrequired') ? $this->getSets('propertyofcontrequired') : 'dcterms:requires',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontdata',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract data', // @translate
                'info' => 'Select property for save of contract data.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontdata',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontdata') ? $this->getSets('propertyofcontdata') : 'dcterms:tableOfContents',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontneed',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract need', // @translate
                'info' => 'Select property for save of contract need.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontneed',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontneed') ? $this->getSets('propertyofcontneed') : 'dcterms:isRequiredBy',
            ],
        ]);


        $this->add([
            'name' => 'propertyofcontname',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract name', // @translate
                'info' => 'Select property for save of contract name.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontname',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontname') ? $this->getSets('propertyofcontname') : 'dcterms:title',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontsigned',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract signer', // @translate
                'info' => 'Select property for save of contract signer.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontsigned',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontsigned') ? $this->getSets('propertyofcontsigned') : 'dcterms:rightsHolder',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontconforms',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract conforms', // @translate
                'info' => 'Select property for save of contract conforms.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontconforms',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontconforms') ? $this->getSets('propertyofcontconforms') : 'dcterms:conformsTo',
            ],
        ]);

        $this->add([
            'name' => 'propertyofcontconforms',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract conforms', // @translate
                'info' => 'Select property for save of contract conforms.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'propertyofcontconforms',
                'class' => 'chosen-select',
                'value' => $this->getSets('propertyofcontconforms') ? $this->getSets('propertyofcontconforms') : 'dcterms:conformsTo',
            ],
        ]);

        $inputFilter = $this->getInputFilter();

        $inputFilter->add([
            'name' => 'signasowner',
            'allow_empty' => true,
        ]);

        $inputFilter->add([
            'name' => 'signcontractsassigned',
            'allow_empty' => true,
        ]);

    }

}
