<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Category;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;

class CategoryController extends AbstractController
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // LISTE DES CATÉGORIES
    #[Route('/categories', name: 'liste_categories')]
    public function listeCategories(): Response
    {
        $lesCategories = $this->em->getRepository(Category::class)->findAll();

        return $this->render('category/categories.html.twig', [
            'lesCategories' => $lesCategories
        ]);
    }

    // AJOUTER UNE CATÉGORIE
    #[Route('/categorie/ajouter', name: 'add_category')]
    public function ajouterCategorie(Request $request): Response
    {
        $category = new Category();

        $form = $this->createFormBuilder($category)
            ->add('nomCategory', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('valider', SubmitType::class, ['label' => 'Ajouter'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($category);
            $this->em->flush();
            return $this->redirectToRoute('liste_categories');
        }

        return $this->render('category/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter une catégorie'
        ]);
    }

    // MODIFIER UNE CATÉGORIE
    #[Route('/categorie/edit/{id}', name: 'edit_category')]
    public function modifierCategorie(Request $request, int $id): Response
    {
        $category = $this->em->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable avec l\'id ' . $id);
        }

        $form = $this->createFormBuilder($category)
            ->add('nomCategory', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('Valider', SubmitType::class, ['label' => 'Modifier'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            return $this->redirectToRoute('liste_categories');
        }

        return $this->render('category/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier la catégorie'
        ]);
    }

    // SUPPRIMER UNE CATÉGORIE
    #[Route('/categorie/supp/{id}', name: 'delete_category')]
    public function supprimerCategorie(int $id): Response
    {
        $category = $this->em->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable avec l\'id ' . $id);
        }

        $this->em->remove($category);
        $this->em->flush();

        return $this->redirectToRoute('liste_categories');
    }

    // AFFICHER MEUBLES PAR CATÉGORIE
    #[Route('/categorie/{id}/meubles', name: 'meubles_par_categorie')]
    public function meublesByCategorie(int $id): Response
    {
        $category = $this->em->getRepository(Category::class)->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable avec l\'id ' . $id);
        }

        $lesMeubles = $category->getMeubles();

        return $this->render('category/meubles.html.twig', [
            'category' => $category,
            'lesMeubles' => $lesMeubles
        ]);
    }
}