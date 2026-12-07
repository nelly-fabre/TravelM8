<?php

namespace App\Entity;

use App\Repository\StepRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: StepRepository::class)]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false)]
class Step
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $stepTitle = null;

    #[ORM\Column]
    private ?\DateTime $stepStartDate = null;

    #[ORM\Column]
    private ?\DateTime $stepEndDate = null;

    #[ORM\ManyToOne(inversedBy: 'steps')]
    private ?Trip $trip = null;

    #[ORM\ManyToOne]
    private ?Location $location = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStepTitle(): ?string
    {
        return $this->stepTitle;
    }

    public function setStepTitle(string $stepTitle): static
    {
        $this->stepTitle = $stepTitle;

        return $this;
    }

    public function getStepStartDate(): ?\DateTime
    {
        return $this->stepStartDate;
    }

    public function setStepStartDate(\DateTime $stepStartDate): static
    {
        $this->stepStartDate = $stepStartDate;

        return $this;
    }

    public function getStepEndDate(): ?\DateTime
    {
        return $this->stepEndDate;
    }

    public function setStepEndDate(\DateTime $stepEndDate): static
    {
        $this->stepEndDate = $stepEndDate;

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

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;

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

    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context): void
    {
        if ($this->stepStartDate === null || $this->stepEndDate === null) {
            return;
        }

        if ($this->stepEndDate < $this->stepStartDate) {
            $context->buildViolation('La date de fin de l\'étape ne peut pas être antérieure à la date de début.')
                ->atPath('stepEndDate')
                ->addViolation();
        }
    }
}
