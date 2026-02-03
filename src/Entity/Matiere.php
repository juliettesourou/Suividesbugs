<?php

namespace App\Entity;

use App\Repository\MatiereRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MatiereRepository::class)]
class Matiere
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom de la matière est obligatoire.")]
    #[Assert\Length(
        min: 2,
        max: 255,
    )]
    private ?string $nom = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le coefficient est obligatoire.")]
    #[Assert\Positive(message: "Le coefficient doit être un nombre positif.")]
    #[Assert\LessThanOrEqual(value: 20, message: "Le coefficient ne peut pas dépasser 20.")]
    private ?int $coefficient = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $moyenneEcue = null;

    /**
     * @var Collection<int, Ue>
     */
    #[ORM\ManyToMany(targetEntity: Ue::class)]
    private Collection $ues;

    public function __construct()
    {
        $this->ues = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getCoefficient(): ?int
    {
        return $this->coefficient;
    }

    public function setCoefficient(int $coefficient): static
    {
        $this->coefficient = $coefficient;

        return $this;
    }

    /**
     * @return Collection<int, Ue>
     */
    public function getUes(): Collection
    {
        return $this->ues;
    }

    public function addUe(Ue $ue): static
    {
        if (!$this->ues->contains($ue)) {
            $this->ues->add($ue);
        }

        return $this;
    }

    public function removeUe(Ue $ue): static
    {
        $this->ues->removeElement($ue);

        return $this;
    }


public function getMoyenneEcue(): ?float
{
    return $this->moyenneEcue;
}

public function setMoyenneEcue(?float $moyenneEcue): static
{
    $this->moyenneEcue = $moyenneEcue;
    return $this;
}
}
