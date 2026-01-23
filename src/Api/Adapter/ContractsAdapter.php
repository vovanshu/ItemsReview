<?php declare(strict_types=1);

namespace ItemsReview\Api\Adapter;

use Doctrine\ORM\QueryBuilder;
use Zend\Expressive\Router\RouteResult;
use Omeka\Api\Adapter\AbstractEntityAdapter;
use Omeka\Api\Request;
use Omeka\Entity\EntityInterface;
use Omeka\Entity\Resource;
use Omeka\Stdlib\ErrorStore;
use Omeka\Stdlib\Message;
use ItemsReview\Api\Representation\ContractsRepresentation;
use ItemsReview\Entity\Contracts;

class ContractsAdapter extends AbstractEntityAdapter
{
    // use QueryBuilderTrait;

    protected $sortFields = [
        'id' => 'id',
        'name' => 'name',
    ];

    protected $scalarFields = [
        'id' => 'id',
        'created' => 'created',
        'updated' => 'updated',
        'owner_id' => 'owner_id',
        'audience' => 'audience',
        'active' => 'active',
        'required' => 'required',
        'name' => 'name',
        'data' => 'name',
        'content' => 'content'
    ];

    public function getResourceName()
    {
        return 'contracts';
    }

    public function getRepresentationClass()
    {
        return ContractsRepresentation::class;
    }

    public function getEntityClass()
    {
        return Contracts::class;
    }

    public function buildQuery(QueryBuilder $qb, array $query): void
    {

        if (isset($query['active'])) {
            if(is_bool($query['active'])){
                if(!$query['active']){
                    $active = '0';
                }else{
                    $active = '1';
                }
            }elseif(is_numeric($query['active'])){
                if($query['active'] == 0){
                    $active = '0';
                }else{
                    $active = '1';
                }
            }elseif(is_string($query['active'])){
                if($query['active'] == '0'){
                    $active = '0';
                }else{
                    $active = '1';
                }
            }

        }

        if (isset($query['id'])) {
            // if(isset($active)){
            //     $qb->andWhere($qb->expr()->eq(
            //         'omeka_root.active',
            //         $this->createNamedParameter($qb, $active)
            //     ));
            // }
        //     $this->buildQueryValuesItself($qb, $query['id'], 'id');
        }

        // if (isset($query['name'])) {
        //     $this->buildQueryValuesItself($qb, $query['name'], 'name');
        // }

        if (isset($query['name'])) {
            // if(isset($active)){
            //     $qb->orWhere($qb->expr()->like(
            //         'omeka_root.name',
            //         $this->createNamedParameter($qb, $query['name'])
            //     ));
            //     $qb->andWhere($qb->expr()->eq(
            //         'omeka_root.active',
            //         $this->createNamedParameter($qb, $active)
            //     ));
            // }else{
                $qb->orWhere($qb->expr()->like(
                    'omeka_root.name',
                    $this->createNamedParameter($qb, $query['name'])
                ));
            // }
        }

        if (isset($query['audience'])) {
            // if(isset($active)){
            //     $qb->orWhere($qb->expr()->like(
            //         'omeka_root.audience',
            //         $this->createNamedParameter($qb, $query['audience'])
            //     ));
            //     $qb->andWhere($qb->expr()->eq(
            //         'omeka_root.active',
            //         $this->createNamedParameter($qb, $active)
            //     ));
            // }else{
            
                $qb->orWhere($qb->expr()->like(
                    'omeka_root.audience',
                    $this->createNamedParameter($qb, $query['audience'])
                ));
            // }
        }

        if(isset($active)){
            $qb->andWhere($qb->expr()->eq(
                'omeka_root.active',
                $this->createNamedParameter($qb, $active)
            ));
        }

        // print_r(get_class_methods($qb->getQuery()));
        // echo $qb->getQuery()->getSQL().'<br>';
        // print_r($qb->getQuery()->getParameters());

    }

    public function sortQuery(QueryBuilder $qb, array $query): void
    {
        parent::sortQuery($qb, $query);
    }

    public function hydrate(Request $request, EntityInterface $entity, ErrorStore $errorStore): void
    {

        $created = False;
        if(empty($entity->getCreated())){
            $entity->setCreated(date('Y-m-d H:i:s'));
            $created = True;
        }

        if (!$created){
            $entity->setUpdated(date('Y-m-d H:i:s'));
        }

        if(empty($entity->getOwnerId())){
            $entity->setOwnerId(1);
        }

        if ($this->shouldHydrate($request, 'audience')) {
            $audience = $request->getValue('audience');
            $entity->setAudience($audience);
        }

        if ($this->shouldHydrate($request, 'active')) {
            $active = (bool) $request->getValue('active', $entity->getActive());
            $entity->setActive($active);
        }

        if ($this->shouldHydrate($request, 'required')) {
            $required = $request->getValue('required');
            $entity->setRequired($required);
        }

        if ($this->shouldHydrate($request, 'name')) {
            $name = $request->getValue('name');
            if (!empty($name)) {
                $name = trim($name);
                $entity->setName($name);
            }
        }

        if ($this->shouldHydrate($request, 'data')) {
            $data = $request->getValue('data');
            if (!empty($data)) {
                $entity->setData($data);
            }
        }

        if ($this->shouldHydrate($request, 'content')) {
            $content = $request->getValue('content');
            if (!empty($content)) {
                $content = trim($content);
                $entity->setContent($content);
            }
        }

    }

    // public function validateRequest(Request $request, ErrorStore $errorStore): void
    // {
    //     $data = $request->getContent();
    //     if (array_key_exists('o:name', $data)) {
    //         $this->validateName($data['o:name'], $errorStore);
    //     }
    // }
    //
    public function validateEntity(EntityInterface $entity, ErrorStore $errorStore): void
    {
        $name = $entity->getName();
        // $this->validateName($name, $errorStore);
        if (!$this->isUnique($entity, ['name' => $name])) {
            $errorStore->addError('name', new Message(
                'The name "%s" is already taken.', // @translate
                $name
            ));
        }
    }

    /**
     * Validate a name.
     *
     * @param string $name
     * @param ErrorStore $errorStore
     * @return bool
     */
    // protected function validateName($name, ErrorStore $errorStore): bool
    // {
    //
    //     $result = true;
    //     $sanitized = $this->sanitizeLightString($name);
    //     if (is_string($name) && $sanitized !== '') {
    //         $name = $sanitized;
    //         $sanitized = $this->sanitizeString($sanitized);
    //         if ($name !== $sanitized) {
    //             $errorStore->addError('o:name', new Message(
    //                 'The name "%s" contains forbidden characters.', // @translate
    //                 $name
    //             ));
    //             $result = false;
    //         }
    //         if (preg_match('~^[\d]+$~', $name)) {
    //             $errorStore->addError('o:name', 'A name can’t contain only numbers.'); // @translate
    //             $result = false;
    //         }
    //         $reserved = [
    //             'id', 'name', 'comment',
    //             'show', 'browse', 'add', 'edit', 'delete', 'delete-confirm', 'batch-edit', 'batch-edit-all',
    //         ];
    //         if (in_array(strtolower($name), $reserved)) {
    //             $errorStore->addError('o:name', 'A name cannot be a reserved word.'); // @translate
    //             $result = false;
    //         }
    //     } else {
    //         $errorStore->addError('o:name', 'A role must have a name.'); // @translate
    //         $result = false;
    //     }
    //     return $result;
    // }

    /**
     * Returns a sanitized string.
     *
     * @param string $string The string to sanitize.
     * @return string The sanitized string.
     */
    // protected function sanitizeString($string): string
    // {
    //     // Quote is allowed.
    //     $string = strip_tags((string) $string);
    //     // The first character is a space and "a0" is a no-break space.
    //     $string = trim($string, " /\\?<>:*%|\"`&;\u{a0}\t\n\r");
    //     $string = preg_replace('/[\(\{]/', '[', $string);
    //     $string = preg_replace('/[\)\}]/', ']', $string);
    //     $string = preg_replace('/[[:cntrl:]\/\\\?<>\*\%\|\"`\&\;#+\^\$\s]/', ' ', $string);
    //     return trim(preg_replace('/\s+/', ' ', $string));
    // }

    /**
     * Returns a light sanitized string.
     *
     * @param string $string The string to sanitize.
     * @return string The sanitized string.
     */
    // protected function sanitizeLightString($string): string
    // {
    //     return trim(preg_replace('/\s+/', ' ', (string) $string));
    // }
}
