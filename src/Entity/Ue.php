<?php


namespace App\Entity;

use App\Repository\UeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use App\Entity\Matiere;

#[ORM\Entity(repositoryClass: UeRepository::class)]
#[UniqueEntity(fields: ["code"], message: "Ce code existe déjà")]
class Ue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom est obligatoire")]
    #[Assert\Length(min: 3, max: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: "Le code est obligatoire")]
    #[Assert\Length(min: 3, max: 50)]
    private ?string $code = null;

    #[ORM\Column]
    #[Assert\NotNull(message: "Le coefficient est obligatoire")]
    #[Assert\Positive(message: "Le coefficient doit être un nombre positif")]
    private ?int $coefficient = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le semestre est obligatoire")]
    #[Assert\Length(min: 2, max: 20)]
    #[Assert\Regex(
        pattern: "/^S[1-9]$/",
        message: "Le semestre doit être au format S1, S2, etc."
    )]
    private ?string $semestre = null;

    #[ORM\Column(nullable: true)]
    private ?float $moyenneUE = null;

    #[ORM\ManyToMany(mappedBy: 'ues', targetEntity: Matiere::class)]
    private Collection $matieres;

    public function __construct()
    {
        $this->matieres = new ArrayCollection();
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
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

    public function getSemestre(): ?string
    {
        return $this->semestre;
    }

    public function setSemestre(string $semestre): static
    {
        $this->semestre = $semestre;
        return $this;
    }

    /**
     * @return Collection<int, Matiere>
     */
    public function getMatieres(): Collection
    {
        return $this->matieres;
    }

    public function addMatiere(Matiere $matiere): static
    {
        if (!$this->matieres->contains($matiere)) {
            $this->matieres->add($matiere);
            $matiere->addUe($this); // synchronisation
        }

        return $this;
    }

    public function removeMatiere(Matiere $matiere): static
    {
        if ($this->matieres->removeElement($matiere)) {
            $matiere->removeUe($this); // synchronisation
        }

        return $this;
    }

    public function getTotalCoefficient(): int
    {
        $total = 0;
        foreach ($this->matieres as $matiere) {
            $total += $matiere->getCoefficient(); // attention au nom du getter
        }
        return $total;
    }

    //entite ue


    public function getMoyenneUE(): ?float
    {
        return $this->moyenneUE;
    }

    public function setMoyenneUE(float $moyenneUE): static
    {
        $this->moyenneUE = $moyenneUE;
        return $this;
    }

    
}
