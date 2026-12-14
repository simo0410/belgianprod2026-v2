<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category', methods:['GET','HEAD'])]
    public function index(EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(Category::class);
        $categories = $repository->findAll();

        //dump($repository);     
        //dd($categories);

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }
    //Méthode show
    #[Route('/category/{id}', name: 'app_category_show', methods:['GET','HEAD'], requirements:['id'=>'\d+'])]
    public function show(Category $category): Response
    {
        return $this->render('category/show.html.twig', [
            'category' => $category,
        ]);
    }

    //Méthode delete
    #[Route('/category/{id}', name: 'app_category_delete', methods:['DELETE'], requirements:['id'=>'\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(EntityManagerInterface $em, Category $category): Response
    {
        if($category->getMovies()->count() > 0) {
            $this->addFlash('error', 'Impossible de supprimer : cette categorie contient ' . $category->getMovies()->count() . 'film(s).');

            return $this->redirectToRoute('app_category_show', ['id'=> $category->getId()]);
        }
        //Supprimer la catégorie
        $em->remove($category);
        $em->flush();

        $this->addFlash('success', 'Categorie suupprimée !');

        return $this->redirectToRoute('app_category');
    }

    //Méthode edit
    #[Route('/category/{id}', name: 'app_category_edit', methods:['POST','PUT','PATCH'], requirements:['id'=>'\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(EntityManagerInterface $em, Category $category, Request $request): Response
    {
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            //Modification
            $category = $form->getData();
            $em->flush();

            $this->addFlash('success', 'Catégorie modifiée !');

            //Affichage de la page
            return $this->render('category/show.html.twig', [
                'category' => $category,
            ]);
        }

        return $this->render('category/edit.html.twig', [
            'category' => $category,
            'form' => $form,
        ]);
    }

    //Méthode new
    #[Route('/category/new', name: 'app_category_new', methods:['GET','POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(EntityManagerInterface $em, Request $request): Response
    {
        //
        $form = $this->createForm(CategoryType::class);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            //Récupérer les données du formulaire
            $category = $form->getData();   //dd($category);

            //Insérer dans la base de données
            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Catégorie ajoutée !');

            //Redirection vers l'index
            return $this->redirectToRoute('app_category');
        }

        //Affichage du formulaire
        return $this->render('category/new.html.twig', [
            'form' => $form,
        ]);
    }
}
