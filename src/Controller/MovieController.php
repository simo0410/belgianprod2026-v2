<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Form\MovieType;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/movie')]
final class MovieController extends AbstractController
{
    #[Route(name: 'app_movie_index', methods: ['GET'])]
    public function index(MovieRepository $movieRepository): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $movieRepository->findAll(),
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $movie = new Movie();
        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var \App\Entity\User $user */
            $user = $this->getUser();
            $movie->setOwner($user);

            $entityManager->persist($movie);
            $entityManager->flush();

            $this->addFlash('success', 'Film ajouté !');

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/new.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    //Méthode show
    #[Route('/{id}', name: 'app_movie_show', methods: ['GET'])]
    public function show(Movie $movie): Response
    {
        if(! $movie) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
    
    //Méthode edit
    #[Route('/{id}/edit', name: 'app_movie_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        //Si le client n'est pas propiétaire il ne peut pas modifier
        if(!$this->isGranted('ROLE_ADMIN') && $movie->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Ce film ne vous appartient pas !'); 
        }

        $form = $this->createForm(MovieType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Film modifié !');

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/edit.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    //méthode delete
    #[Route('/{id}', name: 'app_movie_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        //Si le client n'est pas propiétaire il ne peut pas supprimer
        if(!$this->isGranted('ROLE_ADMIN') && $movie->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Ce film ne vous appartient pas !');
        }

        if ($this->isCsrfTokenValid('delete'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($movie);
            $entityManager->flush();

            $this->addFlash('success', 'Film supprimé !');
        }

        return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
    }
}
