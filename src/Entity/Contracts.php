<?php declare(strict_types=1);

namespace ItemsReview\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Omeka\Entity\AbstractEntity;

/**
 * A table with the name `roles` may create an issue in Doctrine 2, so "roles"
 * is used to avoid quoting all queries.
 * @link https://stackoverflow.com/questions/14080720/doctrine2-does-not-escape-table-name-on-scheme-update
 * @link https://github.com/doctrine/doctrine2/issues/4247
 * @link https://github.com/doctrine/doctrine2/issues/5874
 *
 * @Entity
 * @Table(
 *     name="`items_review_contracts`"
 * )
 */
class Contracts extends AbstractEntity
{
    /**
     * @var int
     *
     * @Id
     * @Column(
     *     type="integer"
     * )
     * @GeneratedValue
     */
    protected $id;

    /**
     * @Created
     * @Column(
     * )
     */
    protected $created;

    /**
     * @Updated
     * @Column(
     * )
     */
    protected $updated;

    /**
     * @Owner
     * @Column(
     * )
     */
    protected $owner_id;

    /**
     * @var array
     *
     * @Audience
     * @Column(
     * )
     */
    protected $audience;

    /**
     * @var int
     *
     * @Active
     * @Column(
     *     type="integer"
     * )
     */
    protected $active;

    /**
     * @var int
     *
     * @Required
     * @Column(
     *     type="integer"
     * )
     */
    protected $required;

    /**
     * @var string
     *
     * @Name
     * @Column(
     *     length=190,
     *     unique=true
     * )
     */
    protected $name;

    /**
     * @var string
     *
     * @Data
     * @Column(
     * )
     */
    protected $data;

    /**
     * @var string
     *
     * @Content
     * @Column(
     * )
     */
    protected $content;


    public function __construct()
    {
    }

    public function getId()
    {
        return $this->id;
    }

    public function setCreated($created): self
    {
        $this->created = $created;
        return $this;
    }

    public function getCreated(): ?string
    {
        return $this->created;
    }

    public function setUpdated($updated): self
    {
        $this->updated = $updated;
        return $this;
    }

    public function getUpdated(): ?string
    {
        return $this->updated;
    }

    public function setOwnerId($owner_id): self
    {
        $this->owner_id = $owner_id;
        return $this;
    }

    public function getOwnerId(): ?int
    {
        return $this->owner_id;
    }

    public function setAudience($audience): self
    {
        if(!empty($audience)){
            $this->audience = json_encode($audience);
        }else{
            $this->audience = Null;
        }
        return $this;
    }

    public function getAudience(): ?array
    {
        if(!empty($rc = $this->audience)){
            return json_decode($rc, True);
        }
        return [];
    }

    public function setActive($active): self
    {
        $this->active = (bool) $active;
        return $this;
    }

    public function getActive(): bool
    {
        return (bool) $this->active;
    }

    public function setRequired($required): self
    {
        $this->required = (int) $required;
        return $this;
    }

    public function getRequired(): int
    {
        return (int) $this->required;
    }

    public function setName($name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setData($data): self
    {
        if(!empty($data)){
            $this->data = json_encode($data, JSON_UNESCAPED_UNICODE);
        }else{
            $this->data = Null;
        }
        return $this;
    }

    public function getData(): array
    {
        if(!empty($rc = $this->data)){
            return json_decode($rc, True);
        }
        return [];
    }

    public function setContent($content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

}
