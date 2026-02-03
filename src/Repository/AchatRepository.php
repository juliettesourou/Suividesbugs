<?php

namespace App\Repository;

use App\Entity\Achat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository de l'entité Achat.
 *
 * Cette classe fournit des méthodes utilitaires pour :
 *  - récupérer l'historique des achats sur une période,
 *  - calculer le total des dépenses sur la liste affichée,
 *  - déterminer le "Top Produit" (produit le plus acheté en nombre d'occurrences).
 */
class AchatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Achat::class);
    }

    /**
     * Retourne la liste des achats entre deux dates triés par date décroissante.
     * Si $start ou $end est null, la borne correspondante est ignorée.
     *
     * @return Achat[]
     */
    public function findBetweenDates(?\DateTimeInterface $start, ?\DateTimeInterface $end): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.dateAchat', 'DESC');

        if ($start) {
            $qb->andWhere('a.dateAchat >= :start')->setParameter('start', $start->format('Y-m-d 00:00:00'));
        }
        if ($end) {
            $qb->andWhere('a.dateAchat <= :end')->setParameter('end', $end->format('Y-m-d 23:59:59'));
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Calcule le total des prix pour les achats d'une période.
     * Utilisé pour le "bilan financier" sur la liste affichée.
     */
    public function sumTotalBetween(?\DateTimeInterface $start, ?\DateTimeInterface $end): float
    {
        $qb = $this->createQueryBuilder('a')
            ->select('SUM(a.prix) as total');

        if ($start) {
            $qb->andWhere('a.dateAchat >= :start')->setParameter('start', $start->format('Y-m-d 00:00:00'));
        }
        if ($end) {
            $qb->andWhere('a.dateAchat <= :end')->setParameter('end', $end->format('Y-m-d 23:59:59'));
        }

        $res = $qb->getQuery()->getSingleScalarResult();

        return $res !== null ? (float) $res : 0.0;
    }

    /**
     * Retourne le produit le plus acheté (par occurrences) sur la période donnée.
     * Il ne s'agit PAS du produit avec le plus gros montant, mais bien
     * du produit apparaissant le plus souvent dans l'historique.
     *
     * @return array|null ['produit' => string, 'count' => int] ou null si aucun achat.
     */
    public function findTopProductBetween(?\DateTimeInterface $start, ?\DateTimeInterface $end): ?array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.produit as produit, COUNT(a.id) as cnt')
            ->groupBy('a.produit')
            ->orderBy('cnt', 'DESC')
            ->setMaxResults(1);

        if ($start) {
            $qb->andWhere('a.dateAchat >= :start')->setParameter('start', $start->format('Y-m-d 00:00:00'));
        }
        if ($end) {
            $qb->andWhere('a.dateAchat <= :end')->setParameter('end', $end->format('Y-m-d 23:59:59'));
        }

        $res = $qb->getQuery()->getOneOrNullResult();

        if (!$res) {
            return null;
        }

        return ['produit' => $res['produit'], 'count' => (int) $res['cnt']];
    }

    /**
     * Retourne la liste des produits classés du plus acheté au moins acheté
     * sur la période donnée.
     *
     * Chaque élément du tableau retourné est de la forme :
     *  ['produit' => string, 'count' => int]
     */
    public function findAllTopProductsBetween(?\DateTimeInterface $start, ?\DateTimeInterface $end): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.produit AS produit, COUNT(a.id) AS cnt')
            ->groupBy('a.produit')
            ->orderBy('cnt', 'DESC');

        if ($start) {
            $qb->andWhere('a.dateAchat >= :start')
               ->setParameter('start', $start->format('Y-m-d 00:00:00'));
        }

        if ($end) {
            $qb->andWhere('a.dateAchat <= :end')
               ->setParameter('end', $end->format('Y-m-d 23:59:59'));
        }

        $rows = $qb->getQuery()->getResult();

        return array_map(static function (array $row): array {
            return [
                'produit' => $row['produit'],
                'count'   => (int) $row['cnt'],
            ];
        }, $rows);
    }
}
