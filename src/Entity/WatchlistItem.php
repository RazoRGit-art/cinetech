<?php

namespace App\Entity;

use App\Enum\WatchStatus;
use App\Repository\WatchlistItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WatchlistItemRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_watchlist_owner_movie', fields: ['owner', 'movie'])]
class WatchlistItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: WatchStatus::class)]
    #[Assert\NotNull(message: 'Le statut est obligatoire.')]
    private ?WatchStatus $status = WatchStatus::ToWatch;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 0, max: 5, notInRangeMessage: 'La note doit être comprise entre {{ min }} et {{ max }}.')]
    private ?int $personalRating = null;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private User $owner,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private Movie $movie,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): User
    {
        return $this->owner;
    }

    public function getMovie(): Movie
    {
        return $this->movie;
    }

    public function getStatus(): ?WatchStatus
    {
        return $this->status;
    }

    public function setStatus(?WatchStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPersonalRating(): ?int
    {
        return $this->personalRating;
    }

    public function setPersonalRating(?int $personalRating): static
    {
        $this->personalRating = $personalRating;

        return $this;
    }
}
