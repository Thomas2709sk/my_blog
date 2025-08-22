<?php

namespace App\Controller;

use App\Repository\PostsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class HomeController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(PostsRepository $postsRepository): Response
    {
        $lastPost = $postsRepository->findOneBy([], ['id' => 'desc']);

        $posts = $postsRepository->findBy([], ['id' =>'desc'], 8);

        return $this->render('home/index.html.twig', [
            'lastPost' => $lastPost,
            'posts' => $posts
        ]);
    }
}
