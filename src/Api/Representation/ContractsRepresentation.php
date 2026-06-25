<?php declare(strict_types=1);

namespace ItemsReview\Api\Representation;

use Omeka\Api\Representation\AbstractEntityRepresentation;
use Omeka\Api\Representation\AbstractResourceEntityRepresentation;
use Omeka\Api\Representation\UserRepresentation;
use Omeka\Entity\AbstractEntity;

/**
 * Contract representation.
 */
class ContractsRepresentation extends AbstractEntityRepresentation
{
    /**
     * Cache for the counts of resources.
     *
     * @var array
     */
    protected $cacheCounts = [];

    public function getControllerName()
    {
        return 'contracts';
    }

    public function getJsonLdType()
    {
        return 'o-module-items-review:Contract';
    }

    public function getJsonLd()
    {
        return [
            'id' => $this->id(),
            'created' => $this->created(),
            'updated' => $this->updated(),
            'owner_id' => $this->owner_id(),
            'owner' => $this->owner(),
            'audience' => $this->audience(),
            'active' => $this->active(),
            'required' => $this->required(),
            'name' => $this->name(),
            'data' => $this->data(),
            'content' => $this->content(),
        ];
    }

    public function getReference()
    {
        return new ContractsReference($this->resource, $this->getAdapter());
    }

    public function buildQuery(QueryBuilder $qb, array $query)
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
            $qb->andWhere($qb->expr()->in(
                'omeka_root.active',
                $this->createNamedParameter($qb, $active)
            ));
        }

    }

    public function id(): int
    {
        return $this->resource->getId();
    }

    public function created(): ?string
    {
        return $this->resource->getCreated();
    }

    public function updated(): ?string
    {
        return $this->resource->getUpdated();
    }

    public function owner_id(): ?int
    {
        return $this->resource->getOwnerId();
    }

    public function owner()
    {

        $owner = $this->getServiceLocator()->get('Omeka\EntityManager')->getRepository('Omeka\Entity\User')->findOneBy(['id' => $this->owner_id()]);
        return $this->getAdapter('users')->getRepresentation($owner);

    }

    public function audience(): ?array
    {
        return $this->resource->getAudience();
    }

    public function listAudience()
    {

        $r = [];
        $ra = $this->resource->getAudience();
        $acl = $this->getServiceLocator()->get('Omeka\Acl');
        $roles = $acl->getRoleLabels();
        if(!empty($ra)){
            foreach($ra as $role){
                $r[$role] = $roles[$role];
            }
        }
        return $r;

    }

    public function active(): bool
    {
        return $this->resource->getActive();
    }

    public function required(): int
    {
        return $this->resource->getRequired();
    }

    public function setRequired($val)
    {
        return $this->resource->setRequired($val);
    }

    public function name(): string
    {
        return $this->resource->getName();
    }

    public function data($key = Null): ?array
    {

        $rc = $this->resource->getData();
        if(!empty($key)){
            if(!empty($rc[$key])){
                return $rc[$key];
            }else{
                return Null;
            }
        }
        return $rc;
        
    }

    public function content(): ?string
    {
        return $this->resource->getContent();
    }

    public function getEntity()
    {
        return $this->resource;
    }


    /**
     * Get this role's specific resource count.
     *
     * @param string $resourceType
     * @return int
     */
    public function count($resourceType = 'resources'): int
    {
        if (!isset($this->cacheCounts[$resourceType])) {
            $response = $this->getServiceLocator()->get('Omeka\ApiManager')
                ->search('contrats', [
                    'id' => $this->id(),
                    'resource_type' => $resourceType,
                    'limit' => 0,
                ]);
            $this->cacheCounts[$resourceType] = $response->getTotalResults();
        }
        return $this->cacheCounts[$resourceType];
    }

    public function adminUrl($action = null, $canonical = false)
    {
        $url = $this->getViewHelper('Url');
        return $url(
            'admin/item-review/id',
            [
                'controller' => $this->getControllerName(),
                'action' => $action ?: 'show',
                'id' => $this->id(),
            ],
            ['force_canonical' => $canonical]
        );
    }

}
