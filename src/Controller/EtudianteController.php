<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;

final class EtudianteController extends AbstractController
{
    #[Route('/gasa',name: 'gasa', methods: ['GET' , 'POST'])]
    public function index(
        EtudiantRepository $Repository,
        PaginatorInterface $paginator,
        Request $request,
    ): Response
    {
        $students = $paginator->paginate(
            $Repository->findAll(),
            $request->query->getInt('page', 1),
            2
        );
        return $this->render('etudiante/index.html.twig', 
        ['students' => $students,
        ]);
    }

    #[Route('/nouveau', name: 'etudiant.new', methods: ['GET' , 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $manger
    ):Response {
        $student = new Etudiant;
        $form = $this->createForm(EtudiantType::class, $student);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
           $student = $form->getData();

           $manger->persist($student);
           $manger->flush();


            // Ajouter le message flash
            $this->addFlash('success', 'Étudiant créé avec succès !');


           return $this->redirectToRoute('gasa');
        }

        return $this->render('etudiant/new.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
