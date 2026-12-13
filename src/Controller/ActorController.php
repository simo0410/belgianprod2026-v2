<?php

namespace App\Controller;

use App\Entity\Actor;
use App\Form\ActorType;
use App\Repository\ActorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/actor')]
final class ActorController extends AbstractController
{
    #[Route(name: 'app_actor_index', methods: ['GET'])]
    public function index(ActorRepository $actorRepository): Response
    {
        return $this->render('actor/index.html.twig', [
            'actors' => $actorRepository->findAll(),
        ]);
    }

    //Méthode create
    #[Route('/new', name: 'app_actor_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $actor = new Actor();
        $form = $this->createForm(ActorType::class, $actor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var \App\Entity\User $user */
            $user = $this->getUser();
            $actor->setOwner($user);

            $entityManager->persist($actor);
            $entityManager->flush();

            $this->addFlash('success', 'Acteur ajouté !');

            return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('actor/new.html.twig', [
            'actor' => $actor,
            'form' => $form,
        ]);
    }

    //Méthode show
    #[Route('/{id}', name: 'app_actor_show', methods: ['GET'])]
    public function show(Actor $actor): Response
    {
        return $this->render('actor/show.html.twig', [
            'actor' => $actor,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_actor_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Actor $actor, EntityManagerInterface $entityManager): Response
    {
        if(!$this->isGranted('ROLE_ADMIN') && $actor->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Cet acteur ne vous appartient pas !');
        }
        $form = $this->createForm(ActorType::class, $actor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Modification réussie.');

            return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('actor/edit.html.twig', [
            'actor' => $actor,
            'form' => $form,
        ]);
    }

    //Méthode delete
    #[Route('/{id}', name: 'app_actor_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Actor $actor, EntityManagerInterface $entityManager): Response
    {
        if(!$this->isGranted('ROLE_ADMIN') && $actor->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Cet acteur ne vous appartient pas !');
        }

        if ($this->isCsrfTokenValid('delete'.$actor->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($actor);
            $entityManager->flush();

            $this->addFlash('success', 'Acteur supprimé !');
        }

        return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
    }
}
