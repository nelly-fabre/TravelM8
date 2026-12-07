<?php

namespace App\Entity;

use App\Repository\TripRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TripRepository::class)]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false)]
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
    private ?float $tripPlannedBudget = null;

    #[ORM\ManyToOne(inversedBy: 'trips')]
    private ?User $user = null;

    /**
     * @var Collection<int, Step>
     */
    #[ORM\OneToMany(targetEntity: Step::class, mappedBy: 'trip')]
    private Collection $steps;

    /**
     * @var Collection<int, ChecklistItem>
     */
    #[ORM\OneToMany(targetEntity: ChecklistItem::class, mappedBy: 'trip')]
    private Collection $checklistItems;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[Assert\NotNull(message: 'La date de début est obligatoire.')]
    #[ORM\Column]
    private ?\DateTimeImmutable $tripStartDate = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $tripEndDate = null;

    public function __construct()
    {
        $this->steps = new ArrayCollection();
        $this->checklistItems = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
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

    public function getTripPlannedBudget(): ?float
    {
        return $this->tripPlannedBudget;
    }

    public function setTripPlannedBudget(?float $tripPlannedBudget): static
    {
        $this->tripPlannedBudget = $tripPlannedBudget;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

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
            if ($checklistItem->getTrip() === $this) {
                $checklistItem->setTrip(null);
            }
        }

        return $this;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getTripStartDate(): ?\DateTimeImmutable
    {
        return $this->tripStartDate;
    }

    public function setTripStartDate(\DateTimeImmutable $tripStartDate): static
    {
        $this->tripStartDate = $tripStartDate;

        return $this;
    }

    public function getTripEndDate(): ?\DateTimeImmutable
    {
        return $this->tripEndDate;
    }

    public function setTripEndDate(?\DateTimeImmutable $tripEndDate): static
    {
        $this->tripEndDate = $tripEndDate;

        return $this;
    }

    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context): void
    {
        // end date can be null, but if it's not, it must be after the start date
        if ($this->tripStartDate === null || $this->tripEndDate === null) {
            return;
        }

        if ($this->tripEndDate < $this->tripStartDate) {
            $context->buildViolation('La date de fin ne peut pas être antérieure à la date de début.')
                ->atPath('tripEndDate')
                ->addViolation();
        }
    }
}
