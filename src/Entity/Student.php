<?php

namespace App\Entity;

use App\Repository\StudentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[UniqueEntity('matricule')]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "le nom est obligatoire")]
    #[Assert\Length(min: 3, max: 50 )]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "le prenom est obligatoire")]
    #[Assert\Length(min: 3, max: 50 )]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "le sexe est obligatoire")]
    #[Assert\choice(choices: ['homme' , 'femme'])]
    private ?string $sexe = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: "La date de naissance est obligatoire.")]
    #[Assert\Type(
        type: \DateTimeInterface::class,
        message: "La valeur doit être une date valide."
    )]
    private ?\DateTimeInterface $datenais = null;


    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le lieu de naissance est obligatoire.")]
    #[Assert\Length(max: 100)]
    private ?string $lieunais = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le numéro matricule est obligatoire.")]
    #[Assert\Length(min: 4, max: 20)]
    #[Assert\Regex(
    pattern: "/^[A-Za-z0-9]+$/",
    message: "Le matricule doit être alphanumérique."
)]
    private ?string $matricule = null;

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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getDatenais(): ?\DateTimeInterface
    {
        return $this->datenais;
    }

    public function setDatenais(\DateTimeInterface $datenais): static
    {
        $this->datenais = $datenais;

        return $this;
    }

    public function getLieunais(): ?string
    {
        return $this->lieunais;
    }

    public function setLieunais(string $lieunais): static
    {
        $this->lieunais = $lieunais;

        return $this;
    }

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): static
    {
        $this->matricule = $matricule;

        return $this;
    }
}
