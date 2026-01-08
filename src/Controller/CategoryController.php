<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Category;
use App\Form\CategoryType;
use Symfony\Component\HttpFoundation\Request;

class CategoryController extends AbstractController
{
    // LISTE DES CATÉGORIES
    #[Route('/categories', name: 'liste_categories')]
    public function listeCategories(EntityManagerInterface $entityManager): Response
    {
        $repo = $entityManager->getRepository(Category::class);
        $lesCategories = $repo->findAll();

        return $this->render('category/categories.html.twig', [
            'lesCategories' => $lesCategories
        ]);
    }

    // AJOUTER UNE CATÉGORIE
    #[Route('/categorie/ajouter', name: 'add_category')]
    public function ajouterCategorie(Request $request, EntityManagerInterface $entityManager): Response
    {
        $category = new Category();

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $entityManager->persist($category);
            $entityManager->flush();
            return $this->redirectToRoute('liste_categories');
        }

        return $this->render('category/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter une catégorie'
        ]);
    }

    // MODIFIER UNE CATÉGORIE
    #[Route('/categorie/edit/{id}', name: 'edit_category')]
    public function modifierCategorie(Request $request, $id, EntityManagerInterface $entityManager): Response
    {
        $category = $entityManager->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $entityManager->flush();
            return $this->redirectToRoute('liste_categories');
        }

        return $this->render('category/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier la catégorie'
        ]);
    }

    // SUPPRIMER UNE CATÉGORIE
    #[Route('/categorie/supp/{id}', name: 'delete_category')]
    public function supprimerCategorie($id, EntityManagerInterface $entityManager): Response
    {
        $category = $entityManager->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }

        $entityManager->remove($category);
        $entityManager->flush();

        return $this->redirectToRoute('liste_categories');
    }

    // AFFICHER MEUBLES PAR CATÉGORIE
    #[Route('/categorie/{id}/meubles', name: 'meubles_par_categorie')]
    public function meublesByCategorie($id, EntityManagerInterface $entityManager): Response
    {
        $category = $entityManager->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }

        $lesMeubles = $category->getMeubles();

        return $this->render('category/meubles.html.twig', [
            'category' => $category,
            'lesMeubles' => $lesMeubles
        ]);
    }
}