<?php
/*
namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Image;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;

class ImageController extends AbstractController
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // LISTE DES IMAGES
    #[Route('/image/liste', name: 'liste_images')]
    public function listeImages(): Response
    {
        $lesImages = $this->em->getRepository(Image::class)->findAll();

        return $this->render('image/liste.html.twig', [
            'lesImages' => $lesImages
        ]);
    }

    // AJOUTER UNE IMAGE
    #[Route('/image/add', name: 'add_image')]
    public function ajouterImage(Request $request): Response
    {
        $image = new Image();

        $form = $this->createFormBuilder($image)
            ->add('nomCategorie', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('url', TextType::class, ['label' => 'Chemin de l\'image'])
            ->add('valider', SubmitType::class, ['label' => 'Ajouter'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($image);
            $this->em->flush();
            return $this->redirectToRoute('liste_images');
        }

        return $this->render('image/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter une image'
        ]);
    }

    // MODIFIER UNE IMAGE
    #[Route('/image/edit/{id}', name: 'edit_image')]
    public function modifierImage(Request $request, int $id): Response
    {
        $image = $this->em->getRepository(Image::class)->find($id);

        if (!$image) {
            throw $this->createNotFoundException('Image introuvable avec l\'id ' . $id);
        }

        $form = $this->createFormBuilder($image)
            ->add('nomCategorie', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('url', TextType::class, ['label' => 'Chemin de l\'image'])
            ->add('Valider', SubmitType::class, ['label' => 'Modifier'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            return $this->redirectToRoute('liste_images');
        }

        return $this->render('image/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier l\'image'
        ]);
    }

    // SUPPRIMER UNE IMAGE
    #[Route('/image/supp/{id}', name: 'delete_image')]
    public function supprimerImage(int $id): Response
    {
        $image = $this->em->getRepository(Image::class)->find($id);

        if (!$image) {
            throw $this->createNotFoundException('Image introuvable avec l\'id ' . $id);
        }

        $this->em->remove($image);
        $this->em->flush();

        return $this->redirectToRoute('liste_images');
    }
}

*/


namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Image;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class ImageController extends AbstractController
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // LISTE DES IMAGES
    #[Route('/image/liste', name: 'liste_images')]
    public function listeImages(): Response
    {
        $lesImages = $this->em->getRepository(Image::class)->findAll();

        return $this->render('image/liste.html.twig', [
            'lesImages' => $lesImages
        ]);
    }

    // AJOUTER UNE IMAGE
    #[Route('/image/add', name: 'add_image')]
    public function ajouterImage(Request $request): Response
    {
        $image = new Image();

        $form = $this->createFormBuilder($image)
            ->add('nomCategorie', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('imageFile', FileType::class, [
                'label' => 'Sélectionner une image',
                'mapped' => false,
                'required' => true
            ])
            ->add('valider', SubmitType::class, ['label' => 'Ajouter'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer le fichier uploadé
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
                // Générer un nom unique pour le fichier
                $newFilename = uniqid().'.'.$imageFile->guessExtension();

                // Déplacer le fichier vers le dossier public/uploads/images
                try {
                    $imageFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/images',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Gérer l'erreur si le fichier ne peut pas être déplacé
                }

                // Enregistrer le chemin dans la base de données
                $image->setUrl('/uploads/images/'.$newFilename);
            }

            $this->em->persist($image);
            $this->em->flush();
            return $this->redirectToRoute('liste_images');
        }

        return $this->render('image/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Ajouter une image'
        ]);
    }

    // MODIFIER UNE IMAGE
    #[Route('/image/edit/{id}', name: 'edit_image')]
    public function modifierImage(Request $request, int $id): Response
    {
        $image = $this->em->getRepository(Image::class)->find($id);

        if (!$image) {
            throw $this->createNotFoundException('Image introuvable avec l\'id ' . $id);
        }

        $form = $this->createFormBuilder($image)
            ->add('nomCategorie', TextType::class, ['label' => 'Nom de la catégorie'])
            ->add('imageFile', FileType::class, [
                'label' => 'Changer l\'image (optionnel)',
                'mapped' => false,
                'required' => false
            ])
            ->add('Valider', SubmitType::class, ['label' => 'Modifier'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer le nouveau fichier s'il existe
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/images',
                        $newFilename
                    );
                    $image->setUrl('/uploads/images/'.$newFilename);
                } catch (FileException $e) {
                    // Gérer l'erreur
                }
            }

            $this->em->flush();
            return $this->redirectToRoute('liste_images');
        }

        return $this->render('image/ajouter.html.twig', [
            'f' => $form->createView(),
            'titre' => 'Modifier l\'image'
        ]);
    }

    // SUPPRIMER UNE IMAGE
    #[Route('/image/supp/{id}', name: 'delete_image')]
    public function supprimerImage(int $id): Response
    {
        $image = $this->em->getRepository(Image::class)->find($id);

        if (!$image) {
            throw $this->createNotFoundException('Image introuvable avec l\'id ' . $id);
        }

        $this->em->remove($image);
        $this->em->flush();

        return $this->redirectToRoute('liste_images');
    }
}