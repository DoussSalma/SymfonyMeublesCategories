<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Category;
use App\Entity\Meubles;
use App\Form\MeubleType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;      
use Symfony\Component\Form\Extension\Core\Type\SubmitType;    

class MeublesController extends AbstractController
{
    // PAGE D'ACCUEIL
#[Route('/', name: 'home')]
public function home(Request $request, EntityManagerInterface $entityManager): Response
{
    // Création du formulaire de recherche
    $form = $this->createFormBuilder()
        ->add('critere', TextType::class, ['required' => false])
        ->add('Valider', SubmitType::class)
        ->getForm();

    $form->handleRequest($request);

    $repo = $entityManager->getRepository(Meubles::class);
    $lesMeubles = $repo->findAll();

    // Si recherche soumise
    if ($form->isSubmitted()) {
        $data = $form->getData();
        if (!empty($data['critere'])) {
            $lesMeubles = $repo->recherche($data['critere']);  // ← STYLE PROF !
        }
    }

    $lesCategories = $entityManager->getRepository(Category::class)->findAll();

    return $this->render('meuble/home.html.twig', [
        'lesMeubles' => $lesMeubles,
        'lesCategories' => $lesCategories,
        'form' => $form->createView()
    ]);
}

    // AJOUTER UN MEUBLE
    #[Route('/meuble/ajouter', name: 'add_meuble')]
    public function ajouterMeuble(Request $request, EntityManagerInterface $entityManager): Response
    {
        $meuble = new Meubles();
        $meuble->setSince(new \DateTime());

        $form = $this->createForm(MeubleType::class, $meuble);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            // Gérer l'upload de l'image
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/uploads/images',
                    $newFilename
                );
                $meuble->setImage('/uploads/images/'.$newFilename);
            }

            $entityManager->persist($meuble);
            $entityManager->flush();
            return $this->redirectToRoute('home');
        }

        return $this->render('meuble/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter un meuble'
        ]);
    }

    // VOIR UN MEUBLE
    #[Route('/meuble/voir/{id}', name: 'voir_meuble')]
    public function voirMeuble($id, EntityManagerInterface $entityManager): Response
    {
        $meuble = $entityManager->getRepository(Meubles::class)->find($id);

        if (!$meuble) {
            throw $this->createNotFoundException('Meuble introuvable');
        }

        return $this->render('meuble/voir.html.twig', [
            'meuble' => $meuble
        ]);
    }

    // MODIFIER UN MEUBLE
    #[Route('/meuble/edit/{id}', name: 'edit_meuble')]
    public function modifierMeuble(Request $request, $id, EntityManagerInterface $entityManager): Response
    {
        $meuble = $entityManager->getRepository(Meubles::class)->find($id);

        if (!$meuble) {
            throw $this->createNotFoundException('Meuble introuvable');
        }

        $form = $this->createForm(MeubleType::class, $meuble);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            // Gérer l'upload de la nouvelle image
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/uploads/images',
                    $newFilename
                );
                $meuble->setImage('/uploads/images/'.$newFilename);
            }

            $entityManager->flush();
            return $this->redirectToRoute('home');
        }

        return $this->render('meuble/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier le meuble'
        ]);
    }

    // SUPPRIMER UN MEUBLE
    #[Route('/meuble/supp/{id}', name: 'delete_meuble')]
    public function supprimerMeuble($id, EntityManagerInterface $entityManager): Response
    {
        $meuble = $entityManager->getRepository(Meubles::class)->find($id);

        if (!$meuble) {
            throw $this->createNotFoundException('Meuble introuvable');
        }

        $entityManager->remove($meuble);
        $entityManager->flush();

        return $this->redirectToRoute('home');
    }
}