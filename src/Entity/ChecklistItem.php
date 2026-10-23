<?php

namespace App\Entity;

use App\Repository\ChecklistItemRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChecklistItemRepository::class)]
class ChecklistItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $checklistItemLabel = null;

    #[ORM\Column]
    private bool $checklistItemDone = false;

    #[ORM\ManyToOne(inversedBy: 'checklistItems')]
    private ?Trip $trip = null;

    #[ORM\ManyToOne(inversedBy: 'checklistItems')]
    private ?User $assignee = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChecklistItemLabel(): ?string
    {
        return $this->checklistItemLabel;
    }

    public function setChecklistItemLabel(string $checklistItemLabel): static
    {
        $this->checklistItemLabel = $checklistItemLabel;

        return $this;
    }

    public function isChecklistItemDone(): bool
    {
        return $this->checklistItemDone;
    }

    public function setChecklistItemDone(bool $checklistItemDone): static
    {
        $this->checklistItemDone = $checklistItemDone;

        return $this;
    }

    public function getTrip(): ?Trip
    {
        return $this->trip;
    }

    public function setTrip(?Trip $trip): static
    {
        $this->trip = $trip;

        return $this;
    }

    public function getAssignee(): ?User
    {
        return $this->assignee;
    }

    public function setAssignee(?User $assignee): static
    {
        $this->assignee = $assignee;

        return $this;
    }
}
