<?php

namespace App\Entity;

use App\Repository\AchatRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité Achat
 *
 * Représente un achat réalisé par un membre de la famille.
 * Chaque enregistrement correspond à UN achat (une ligne d'historique).
 *
 * Cette entité permet de :
 *  - conserver l'historique des dépenses familiales,
 *  - calculer le "Top Produit" en comptant le nombre d'occurrences
 *    d'un même nom de produit sur une période,
 *  - calculer le total des dépenses sur une période.
 */
#[ORM\Entity(repositoryClass: AchatRepository::class)]
class Achat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Nom du produit acheté (ex: "Riz", "Lait").
     * Utilisé pour le calcul du Top Produit : plus un même nom apparaît
     * souvent dans l'historique, plus le produit est considéré comme
     * fréquemment acheté.
     */
    #[ORM\Column(length: 255)]
    private ?string $produit = null;

    /**
     * Prix de l'achat, stocké en décimal (2 décimales).
     * Doit être strictement positif (validé au niveau du formulaire).
     * Utilisé pour calculer le total des dépenses.
     */
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $prix = null;

    /**
     * Date et heure de l'achat.
     * Permet de trier l'historique (du plus récent au plus ancien)
     * et de filtrer par période.
     */
    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateAchat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduit(): ?string
    {
        return $this->produit;
    }

    public function setProduit(string $produit): self
    {
        $this->produit = $produit;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix($prix): self
    {
        // stocke en string decimal compatible Doctrine
        $this->prix = (string) $prix;

        return $this;
    }

    public function getDateAchat(): ?\DateTimeInterface
    {
        return $this->dateAchat;
    }

    public function setDateAchat(\DateTimeInterface $dateAchat): self
    {
        $this->dateAchat = $dateAchat;

        return $this;
    }
}
