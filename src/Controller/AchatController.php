<?php

namespace App\Controller;

use App\Entity\Achat;
use App\Form\AchatType;
use App\Repository\AchatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Contrôleur de la fonctionnalité "Achats".
 *
 * Cas d'utilisation principaux :
 *  - Ajouter un achat (nom du produit, prix positif, date d'achat)
 *    afin de conserver l'historique des dépenses familiales.
 *  - Lister l'historique des achats triés du plus récent au plus ancien.
 *  - Afficher le "Top Produit" (produit le plus acheté en nombre
 *    d'occurrences sur une période donnée, et non en montant).
 *  - Afficher le bilan financier (total des dépenses) sur la liste
 *    actuellement affichée.
 */
#[Route('/achats')]
class AchatController extends AbstractController
{
    #[Route('/', name: 'achats_index', methods: ['GET'])]
    public function index(Request $request, AchatRepository $repo): Response
    {
        $start = $request->query->get('start');
        $end = $request->query->get('end');

        $startDate = $start ? new \DateTime($start) : null;
        $endDate = $end ? new \DateTime($end) : null;

        // Récupère l'historique des achats pour la période demandée,
        // trié du plus récent au plus ancien.
        $achats = $repo->findBetweenDates($startDate, $endDate);

        // Calcule le total des dépenses sur la même période (bilan financier).
        $total = $repo->sumTotalBetween($startDate, $endDate);

        // Détermine le produit le plus acheté en NOMBRE D'OCCURRENCES
        // sur la période (et non le produit le plus cher).
        $top = $repo->findTopProductBetween($startDate, $endDate);

        // Liste complète des produits classés du plus acheté au moins acheté
        $topList = $repo->findAllTopProductsBetween($startDate, $endDate);

        return $this->render('achat/index.html.twig', [
            'achats'    => $achats,
            'total'     => $total,
            'top'       => $top,
            'top_list'  => $topList,
            'start'     => $start,
            'end'       => $end,
        ]);
    }

    /**
     * Affiche et traite le formulaire d'ajout d'un nouvel achat.
     *
     * Le formulaire contient :
     *  - nom du produit,
     *  - prix (doit être strictement positif),
     *  - date d'achat.
     */
    #[Route('/new', name: 'achats_new', methods: ['GET','POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $achat = new Achat();
        $achat->setDateAchat(new \DateTime());

        $form = $this->createForm(AchatType::class, $achat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($achat);
            $em->flush();

            $this->addFlash('success', 'Achat ajouté.');
            return $this->redirectToRoute('achats_index');
        }

        return $this->render('achat/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}