<?php declare(strict_types=1);

namespace ItemsReview\Api\Representation;

use Omeka\Api\Adapter\AdapterInterface;
use Omeka\Api\Representation\ResourceReference;
use Omeka\Api\ResourceInterface;

class QueriesReference extends ResourceReference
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
            'timestamp' => $this->timestamp(),
            'user_id' => $this->user_id(),
            'item_id' => $this->item_id(),
            'status' => $this->status(),
            'message' => $this->message()
        ];
    }
}
