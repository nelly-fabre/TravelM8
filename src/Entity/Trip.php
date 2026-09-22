<?php

namespace App\Entity;

use App\Repository\TripRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TripRepository::class)]
class Trip
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $tripName = null;

    #[ORM\Column]
    private ?int $tripPeopleCount = null;

    #[ORM\Column(nullable: true)]
    private ?float $tripPlannerBudget = null;

    #[ORM\ManyToOne(inversedBy: 'trips')]
    private ?User $User = null;

    /**
     * @var Collection<int, Step>
     */
    #[ORM\OneToMany(targetEntity: Step::class, mappedBy: 'Trip')]
    private Collection $steps;

    /**
     * @var Collection<int, ChecklistItem>
     */
    #[ORM\OneToMany(targetEntity: ChecklistItem::class, mappedBy: 'trip')]
    private Collection $checklistItems;

    public function __construct()
    {
        $this->steps = new ArrayCollection();
        $this->checklistItems = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTripName(): ?string
    {
        return $this->tripName;
    }

    public function setTripName(string $tripName): static
    {
        $this->tripName = $tripName;

        return $this;
    }

    public function getTripPeopleCount(): ?int
    {
        return $this->tripPeopleCount;
    }

    public function setTripPeopleCount(int $tripPeopleCount): static
    {
        $this->tripPeopleCount = $tripPeopleCount;

        return $this;
    }

    public function getTripPlannerBudget(): ?float
    {
        return $this->tripPlannerBudget;
    }

    public function setTripPlannerBudget(?float $tripPlannerBudget): static
    {
        $this->tripPlannerBudget = $tripPlannerBudget;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->User;
    }

    public function setUser(?User $User): static
    {
        $this->User = $User;

        return $this;
    }

    /**
     * @return Collection<int, Step>
     */
    public function getSteps(): Collection
    {
        return $this->steps;
    }

    public function addStep(Step $step): static
    {
        if (!$this->steps->contains($step)) {
            $this->steps->add($step);
            $step->setTrip($this);
        }

        return $this;
    }

    public function removeStep(Step $step): static
    {
        if ($this->steps->removeElement($step)) {
            // set the owning side to null (unless already changed)
            if ($step->getTrip() === $this) {
                $step->setTrip(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ChecklistItem>
     */
    public function getChecklistItems(): Collection
    {
        return $this->checklistItems;
    }

    public function addChecklistItem(ChecklistItem $checklistItem): static
    {
        if (!$this->checklistItems->contains($checklistItem)) {
            $this->checklistItems->add($checklistItem);
            $checklistItem->setTrip($this);
        }

        return $this;
    }

    public function removeChecklistItem(ChecklistItem $checklistItem): static
    {
        if ($this->checklistItems->removeElement($checklistItem)) {
            // set the owning side to null (unless already changed)
            if ($checklistItem->getTrip() === $this) {
                $checklistItem->setTrip(null);
            }
        }

        return $this;
    }
}
