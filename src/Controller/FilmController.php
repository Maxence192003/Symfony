<?php

namespace App\Controller;

use App\Entity\Film;
use App\Form\FilmType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FilmController extends AbstractController
{
    #[Route('/film/ajouter', name: 'film_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $film = new Film();

        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($film);
            $em->flush();

            $this->addFlash('success', 'Film ajouté avec succès !');
            return $this->redirectToRoute('film_ajouter');
        }

        return $this->render('film/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
