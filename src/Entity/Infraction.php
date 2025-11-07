<?php

namespace App\Entity;

use App\Repository\InfractionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InfractionRepository::class)]
class Infraction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nomCourse = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTime $dateInfraction = null;

    #[ORM\Column(nullable: true)]
    private ?int $penalite = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $amende = null;

    #[ORM\ManyToOne(inversedBy: 'infractions')]
    private ?Pilote $pilote = null;

    #[ORM\ManyToOne(inversedBy: 'infractions')]
    private ?ecurie $ecurie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomCourse(): ?string
    {
        return $this->nomCourse;
    }

    public function setNomCourse(string $nomCourse): static
    {
        $this->nomCourse = $nomCourse;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDateInfraction(): ?\DateTime
    {
        return $this->dateInfraction;
    }

    public function setDateInfraction(\DateTime $dateInfraction): static
    {
        $this->dateInfraction = $dateInfraction;

        return $this;
    }

    public function getPenalite(): ?int
    {
        return $this->penalite;
    }

    public function setPenalite(?int $penalite): static
    {
        $this->penalite = $penalite;

        return $this;
    }

    public function getAmende(): ?string
    {
        return $this->amende;
    }

    public function setAmende(?string $amende): static
    {
        $this->amende = $amende;

        return $this;
    }

    public function getPilote(): ?Pilote
    {
        return $this->pilote;
    }

    public function setPilote(?Pilote $pilote): static
    {
        $this->pilote = $pilote;

        return $this;
    }

    public function getEcurie(): ?ecurie
    {
        return $this->ecurie;
    }

    public function setEcurie(?ecurie $ecurie): static
    {
        $this->ecurie = $ecurie;

        return $this;
    }
}
