<?php declare(strict_types=1);

namespace ItemsReview\Form;

use Laminas\Form\Element;
use Laminas\Form\Form;
// use Omeka\Form\Element;
use Interop\Container\ContainerInterface;
use Laminas\EventManager\EventManagerAwareTrait;
use Laminas\EventManager\Event;
use Omeka\Permissions\Acl;
use ItemsReview\TraitGeneral;

class ContractsForm extends Form
{

    use EventManagerAwareTrait;
    use TraitGeneral;

    /**
     * @var array
     */
    protected $options = [];

    public function __construct($services)
    {

        $this->setServiceLocator($services);
        parent::__construct();

    }

    public function init(): void
    {

        $roles = $this->getAcl()->getRoleLabels();

        $this
            ->setAttribute('id', 'contracts-form');
        $this
            ->add([
                'name' => 'audience',
                'type' => 'select',
                'options' => [
                    'label' => 'Audience', // @translate
                    'value_options' => $roles,
                    'use_hidden_element' => true,
                ],
                'attributes' => [
                    'id' => 'audience',
                    'multiple' => true,
                    'required' => false,
                    'class' => 'chosen-select',
                    'data-placeholder' => 'Select roles…', // @translate
                ],
            ]);
        $this
            ->add([
                'name' => 'name',
                'type' => Element\Text::class,
                'options' => [
                    'label' => 'Name', // @translate
                ],
                'attributes' => [
                    'id' => 'name',
                    'required' => true,
                ],
            ]);
        $this
            ->add([
                'name' => 'active',
                'type' => 'checkbox',
                'options' => [
                    'label' => 'Active', // @translate
                    'info' => 'Select this if you want contract to be active.', // @translate
                ],
                'attributes' => [
                    'id' => 'active',
                ],
            ]);
        $this
            ->add([
                'name' => 'required',
                'type' => 'radio',
                'options' => [
                    'label' => 'Required', // @translate
                    'value_options' => $this->getConf('ops_required'),
                ],
                'attributes' => [
                    'id' => 'required',
                    'required' => false
                ],
            ]);
        $this
            ->add([
                'name' => 'usedautotext',
                'type' => 'hidden'
            ]);
        $this
            ->add([
                'name' => 'contract_content',
                'type' => \Omeka\Form\Element\Ckeditor::class,
                //'type' => 'textarea',
                'options' => [
                    'label' => 'Content', // @translate
                ],
                'attributes' => [
                    'id' => 'contract_content',
                    // 'required' => true
                ],
            ]);
        $this
            ->add([
                'name' => 'required_inputs',
                'type' => 'hidden',
                'options' => [
                    'label' => 'Required inputs', // @translate
                ],
                'attributes' => [
                    'id' => 'required_inputs',
                    'required' => false,
                ],
            ]);


        $addEvent = new Event('form.add_elements', $this);
        $this->getEventManager()->triggerEvent($addEvent);

        $inputFilter = $this->getInputFilter();

        $inputFilter->add([
            'name' => 'active',
            'allow_empty' => true,
        ]);

        $inputFilter->add([
            'name' => 'required',
            'allow_empty' => true,
        ]);

        $inputFilter->add([
            'name' => 'usedautotext',
            'allow_empty' => true,
        ]);

        $filterEvent = new Event('form.add_input_filters', $this, ['inputFilter' => $inputFilter]);
        $this->getEventManager()->triggerEvent($filterEvent);

    }

}
