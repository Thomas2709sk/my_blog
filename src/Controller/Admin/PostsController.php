<?php

namespace App\Controller\Admin;

use App\Entity\Posts;
use App\Form\AddPostsFormType;
use App\Repository\UserRepository;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/posts', name: 'app_admin_posts_')]
class PostsController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/categories/index.html.twig', [
            'controller_name' => 'CategoriesController',
        ]);
    }

    #[Route('/add', name: 'add')]
    public function add(Request $request, UserRepository $userRepository, PictureService $pictureService, SluggerInterface $slugger, EntityManagerInterface $em): Response
    {
        $post = new Posts();

        $form = $this->createForm(AddPostsFormType::class, $post);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $post->setSlug(strtolower($slugger->slug($post->getTitle())));

            $post->setUsers($this->getUser());

            $featuredImage = $form->get('featuredImage')->getData();

            $image = $pictureService->square($featuredImage, 'articles', 300);

            $post->setFeaturedImage($image);

            $post->setCreatedAt(new \DateTime());

            $em->persist($post);
            $em->flush();

            $this->addFlash('success', 'L\'article a été créée');

            return $this->redirectToRoute('app_admin_posts_index');
        }

        return $this->render('admin/posts/add.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
