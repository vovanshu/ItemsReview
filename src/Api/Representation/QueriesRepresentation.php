<?php declare(strict_types=1);

namespace ItemsReview\Api\Representation;

use Omeka\Api\Representation\AbstractEntityRepresentation;
use Omeka\Api\Representation\AbstractResourceEntityRepresentation;
use Omeka\Api\Representation\UserRepresentation;
use Omeka\Entity\AbstractEntity;
use ItemsReview\TraitGeneral;

/**
 * Querie representation.
 */
class QueriesRepresentation extends AbstractEntityRepresentation
{

    use TraitGeneral;

    /**
     * Cache for the counts of resources.
     *
     * @var array
     */
    protected $cacheCounts = [];

    public function getControllerName()
    {
        return 'queries';
    }

    public function getJsonLdType()
    {
        return 'o-module-items-review:Querie';
    }

    public function getJsonLd()
    {
        return [
            'id' => $this->id(),
            'timestamp' => $this->timestamp(),
            'user_id' => $this->user_id(),
            'item_id' => $this->item_id(),
            'status' => $this->status(),
            'message' => $this->message()
        ];
    }

    public function getReference()
    {
        return new QueriesReference($this->resource, $this->getAdapter());
    }

    public function id(): int
    {
        return $this->resource->getId();
    }

    public function timestamp(): ?string
    {
        return $this->resource->getTimestamp();
    }

    public function user_id(): ?int
    {
        return $this->resource->getUserId();
    }

    public function item_id(): ?int
    {
        return $this->resource->getItemId();
    }

    public function status(): ?string
    {
        return $this->resource->getStatus();
    }

    public function message(): ?string
    {
        return $this->resource->getMessage();
    }

    public function getItem()
    {

        if($this->isItemReadAllowed($this->item_id())){
            return $this->getApiManager()->read('items', $this->item_id())->getContent();
        }else{
            return;
        }
        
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
                ->search('queries', [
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
