<?php

namespace App\Entity;

use App\Repository\StepRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StepRepository::class)]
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
    private ?Trip $Trip = null;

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
        return $this->Trip;
    }

    public function setTrip(?Trip $Trip): static
    {
        $this->Trip = $Trip;

        return $this;
    }
}
