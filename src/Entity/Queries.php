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
 *     name="`items_review_queries`"
 * )
 */
class Queries extends AbstractEntity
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
     * @Timestamp
     * @Column(
     * )
     */
    protected $timestamp;

    /**
     * @UserId
     * @Column(
     * )
     */
    protected $user_id;

    /**
     * @ItemId
     * @Column(
     * )
     */
    protected $item_id;

    /**
     * @var string
     *
     * @Status
     * @Column(
     * )
     */
    protected $status;

    /**
     * @var string
     *
     * @Message
     * @Column(
     * )
     */
    protected $message;


    public function __construct()
    {
    }

    public function getId()
    {
        return $this->id;
    }

    public function setTimestamp($timestamp): self
    {
        $this->timestamp = $timestamp;
        return $this;
    }

    public function getTimestamp(): ?string
    {
        return $this->timestamp;
    }

    public function setUserId($user_id): self
    {
        $this->user_id = $user_id;
        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function setItemId($item_id): self
    {
        $this->item_id = $item_id;
        return $this;
    }

    public function getItemId(): ?int
    {
        return $this->item_id;
    }

    public function setStatus($status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setMessage($message): self
    {
        $this->message = $message;
        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

}
