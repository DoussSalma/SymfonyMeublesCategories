<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Category;
use App\Entity\Meubles;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class MeubleController extends AbstractController
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // PAGE D'ACCUEIL - Affichage des catégories et meubles
    #[Route('/', name: 'home')]
    public function home(Request $request): Response
    {
        // Création du formulaire de recherche
        $form = $this->createFormBuilder()
            ->add('critere', TextType::class, [
                'label' => 'Rechercher un meuble',
                'required' => false
            ])
            ->add('Valider', SubmitType::class)
            ->getForm();

        $form->handleRequest($request);

        $repo = $this->em->getRepository(Meubles::class);
        $lesMeubles = $repo->findAll();

        // Si recherche soumise
        if ($form->isSubmitted()) {
            $data = $form->getData();
            if (!empty($data['critere'])) {
                $lesMeubles = $repo->createQueryBuilder('m')
                    ->where('m.nom LIKE :critere')
                    ->orWhere('m.description LIKE :critere')
                    ->setParameter('critere', '%'.$data['critere'].'%')
                    ->getQuery()
                    ->getResult();
            }
        }

        // Récupérer toutes les catégories
        $lesCategories = $this->em->getRepository(Category::class)->findAll();

        return $this->render('meuble/home.html.twig', [
            'lesMeubles' => $lesMeubles,
            'lesCategories' => $lesCategories,
            'form' => $form->createView()
        ]);
    }

    // AJOUTER UN MEUBLE
    #[Route('/meuble/ajouter', name: 'add_meuble')]
    public function ajouterMeuble(Request $request): Response
    {
        $meuble = new Meubles();
        $meuble->setSince(new \DateTime());

        $form = $this->createFormBuilder($meuble)
            ->add('nom', TextType::class, ['label' => 'Nom du meuble'])
            ->add('prix', NumberType::class, ['label' => 'Prix (€)'])
            ->add('description', TextareaType::class, ['label' => 'Description'])
            ->add('imageFile', FileType::class, [
                'label' => 'Sélectionner une image',
                'mapped' => false,
                'required' => false
            ])
            ->add('since', DateTimeType::class, ['label' => 'Date d\'ajout'])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nomCategory',
                'label' => 'Catégorie'
            ])
            ->add('valider', SubmitType::class, ['label' => 'Ajouter'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gérer l'upload de l'image
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/images',
                        $newFilename
                    );
                    $meuble->setImage('/uploads/images/'.$newFilename);
                } catch (FileException $e) {
                    // Gérer l'erreur
                }
            }

            $this->em->persist($meuble);
            $this->em->flush();
            return $this->redirectToRoute('home');
        }

        return $this->render('meuble/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter un meuble'
        ]);
    }

    // MODIFIER UN MEUBLE
    #[Route('/meuble/edit/{id}', name: 'edit_meuble')]
    public function modifierMeuble(Request $request, int $id): Response
    {
        $meuble = $this->em->getRepository(Meubles::class)->find($id);

        if (!$meuble) {
            throw $this->createNotFoundException('Meuble introuvable avec l\'id ' . $id);
        }

        $form = $this->createFormBuilder($meuble)
            ->add('nom', TextType::class, ['label' => 'Nom du meuble'])
            ->add('prix', NumberType::class, ['label' => 'Prix (€)'])
            ->add('description', TextareaType::class, ['label' => 'Description'])
            ->add('imageFile', FileType::class, [
                'label' => 'Changer l\'image (optionnel)',
                'mapped' => false,
                'required' => false
            ])
            ->add('since', DateTimeType::class, ['label' => 'Date d\'ajout'])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nomCategory',
                'label' => 'Catégorie'
            ])
            ->add('Valider', SubmitType::class, ['label' => 'Modifier'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gérer l'upload de la nouvelle image
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/images',
                        $newFilename
                    );
                    $meuble->setImage('/uploads/images/'.$newFilename);
                } catch (FileException $e) {
                    // Gérer l'erreur
                }
            }

            $this->em->flush();
            return $this->redirectToRoute('home');
        }

        return $this->render('meuble/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier le meuble'
        ]);
    }

    // SUPPRIMER UN MEUBLE
    #[Route('/meuble/supp/{id}', name: 'delete_meuble')]
    public function supprimerMeuble(int $id): Response
    {
        $meuble = $this->em->getRepository(Meubles::class)->find($id);

        if (!$meuble) {
            throw $this->createNotFoundException('Meuble introuvable avec l\'id ' . $id);
        }

        $this->em->remove($meuble);
        $this->em->flush();

        return $this->redirectToRoute('home');
    }
}