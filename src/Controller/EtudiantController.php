<?php

namespace App\Controller;
use App\Entity\Student;
use App\Form\StudentType;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;

final class EtudiantController extends AbstractController
{
    #[Route('/gasa',name: 'gasa', methods: ['GET' , 'POST'])]
    public function index(
        StudentRepository $Repository,
        PaginatorInterface $paginator,
        Request $request,
    ): Response
    {
        $students = $paginator->paginate(
            $Repository->findAll(),
            $request->query->getInt('page', 1),
            2
        );
        return $this->render('etudiant/index.html.twig', 
        ['students' => $students,
        ]);
    }

    #[Route('/nouveau', name: 'etudiant.new', methods: ['GET' , 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $manger
    ):Response {
        $student = new Student;
        $form = $this->createForm(StudentType::class, $student);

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

    #[Route('/nouveau/edition/{id}', name: 'student.edit', methods:['GET' , 'POST'])]
    public function edit(
        int $id,
        StudentRepository $repository,
        Request $request,
        EntityManagerInterface $manager
    ):Response {
        $student = $repository->find($id);

        $form = $this->createForm(StudentType::class, $student);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $manager->flush();
            
            $this->addFlash('success', 'Etudiant modifier avec succès !');

            return $this->redirectToRoute('gasa');
        }


        return $this->render('etudiant/edit.html.twig', [
            'form' => $form->createView()
        ]);

    }
    #[Route('/student/suppresion/{id}' , name: 'student.delete' , methods: ['GET' , 'POST'])]
    public function delete(
        int $id,
        StudentRepository $repository,
        EntityManagerInterface $manager
    ) :Response{
        $student = $repository->find($id);

        $manager->remove($student);
        $manager->flush();

        $this->addFlash('danger' , 'Etudiant supprime');

        return $this->redirectToRoute('gasa');
    }


}
