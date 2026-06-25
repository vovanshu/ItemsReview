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
                'label' => 'Signing timestamp', // @translate
                'info' => 'Select property for timestamp of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                // 'multiple' => true,
                'id' => 'signdtfrom',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_save_date_submitted'),
            ],
        ]);

        $this->add([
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
                'id' => 'tplcontrannot',
                'class' => 'chosen-select setting',
                'required' => true,
                // 'data-setting-key' => 'value_annotations_template',
                'value' => $this->getSets('items_review_template_annotations_contracts'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_common',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save general info of contracts', // @translate
                'info' => 'Select property for save general info of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_common',
                'class' => 'chosen-select',
                'required' => true,
                'value' => $this->getSets('items_review_property_of_common'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contracts',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contracts', // @translate
                'info' => 'Select property for save of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contracts',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contracts'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_timestamp',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save timestamp of contracts', // @translate
                'info' => 'Select property for save timestamp of contracts.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_timestamp',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_timestamp'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_reconciliation',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract reconciliation', // @translate
                'info' => 'Select property for save of contract reconciliation.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_reconciliation',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_reconciliation'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_required',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract required', // @translate
                'info' => 'Select property for save of contract required.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_required',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_required'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_data',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract data', // @translate
                'info' => 'Select property for save of contract data.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_data',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_data')
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_need',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract need', // @translate
                'info' => 'Select property for save of contract need.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_need',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_need'),
            ],
        ]);


        $this->add([
            'name' => 'items_review_property_of_contract_name',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract name', // @translate
                'info' => 'Select property for save of contract name.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_name',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_name'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_signed',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract signer', // @translate
                'info' => 'Select property for save of contract signer.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_signed',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_signed'),
            ],
        ]);

        $this->add([
            'name' => 'items_review_property_of_contract_conforms',
            'type' => PropertySelect::class,
            'options' => [
                'label' => 'Property for save of contract conforms', // @translate
                'info' => 'Select property for save of contract conforms.', // @translate
                'empty_option' => '[None]', // @translate
                'term_as_value' => true,
            ],
            'attributes' => [
                'id' => 'items_review_property_of_contract_conforms',
                'class' => 'chosen-select',
                'value' => $this->getSets('items_review_property_of_contract_conforms'),
            ],
        ]);

        // $this->add([
        //     'name' => 'items_review_property_of_contract_timestamp',
        //     'type' => PropertySelect::class,
        //     'options' => [
        //         'label' => 'Property for save timestamp of contracts', // @translate
        //         'info' => 'Select property for save timestamp of contracts.', // @translate
        //         'empty_option' => '[None]', // @translate
        //         'term_as_value' => true,
        //     ],
        //     'attributes' => [
        //         'id' => 'items_review_property_of_contract_timestamp',
        //         'class' => 'chosen-select',
        //         'value' => $this->getSets('items_review_property_of_contract_timestamp'),
        //     ],
        // ]);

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
