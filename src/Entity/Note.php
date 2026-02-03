<?php

namespace App\Entity;

use App\Repository\NoteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NoteRepository::class)]
class Note
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $interro1 = null;

    #[ORM\Column(nullable: true)]
    private ?float $interro2 = null;

    #[ORM\Column(nullable: true)]
    private ?float $interro3 = null;

    #[ORM\Column(nullable: true)]
    private ?float $devoir = null;

    #[ORM\Column(length: 100)]
    private ?string $semestre = null;

    #[ORM\Column(nullable: true)]
    private ?float $moyenneEcue = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etudiant $etudiant = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Matiere $matiere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ue $ue = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInterro1(): ?float
    {
        return $this->interro1;
    }

    public function setInterro1(?float $interro1): self
    {
        $this->interro1 = $interro1;
        return $this;
    }

    public function getInterro2(): ?float
    {
        return $this->interro2;
    }

    public function setInterro2(?float $interro2): self
    {
        $this->interro2 = $interro2;
        return $this;
    }

    public function getInterro3(): ?float
    {
        return $this->interro3;
    }

    public function setInterro3(?float $interro3): self
    {
        $this->interro3 = $interro3;
        return $this;
    }

    public function getDevoir(): ?float
    {
        return $this->devoir;
    }

    public function setDevoir(?float $devoir): self
    {
        $this->devoir = $devoir;
        return $this;
    }

    public function getSemestre(): ?string
    {
        return $this->semestre;
    }

    public function setSemestre(string $semestre): self
    {
        $this->semestre = $semestre;
        return $this;
    }

    public function getMoyenneEcue(): ?float
    {
        return $this->moyenneEcue;
    }

    public function setMoyenneEcue(?float $moyenneEcue): self
    {
        $this->moyenneEcue = $moyenneEcue;
        return $this;
    }

    public function getEtudiant(): ?Etudiant
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Etudiant $etudiant): self
    {
        $this->etudiant = $etudiant;
        return $this;
    }

    public function getMatiere(): ?Matiere
    {
        return $this->matiere;
    }

    public function setMatiere(?Matiere $matiere): self
    {
        $this->matiere = $matiere;
        return $this;
    }

        public function getUe(): ?Ue
    {
        return $this->ue;
    }

    public function setUe(?Ue $ue): self
    {
        $this->ue = $ue;

        return $this;
    }

}
