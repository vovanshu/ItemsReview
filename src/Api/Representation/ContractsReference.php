<?php declare(strict_types=1);

namespace ItemsReview\Api\Representation;

use Omeka\Api\Adapter\AdapterInterface;
use Omeka\Api\Representation\ResourceReference;
use Omeka\Api\ResourceInterface;

class ContractsReference extends ResourceReference
{
    /**
     * @var string
     */
    protected $name;

    public function __construct(ResourceInterface $resource, AdapterInterface $adapter)
    {
        $this->name = $resource->getName();
        parent::__construct($resource, $adapter);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function jsonSerialize(): array
    {
        return [
            '@id' => $this->apiUrl(),
            'id' => $this->id(),
            'created' => $this->created(),
            'updated' => $this->updated(),
            'owner_id' => $this->owner_id(),
            'audience' => $this->audience(),
            'active' => $this->active(),
            'required' => $this->required(),
            'name' => $this->name(),
            'data' => $this->data(),
            'content' => $this->content(),
        ];
    }
}
