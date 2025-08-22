<?php

namespace App\Controller\Admin;

use App\Entity\Keywords;
use App\Form\AddKeywordsFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/keywords', name: 'app_admin_keywords_')]
class KeywordsController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/keywords/index.html.twig', [
            'controller_name' => 'KeywordsController',
        ]);
    }

    #[Route('/add', name: 'add')]
    public function add(Request $request, SluggerInterface $slugger, EntityManagerInterface $em): Response
    {
        $keyword = new Keywords();

        $keywordForm = $this->createForm(AddKeywordsFormType::class, $keyword);

        $keywordForm->handleRequest($request);

        if($keywordForm->isSubmitted() && $keywordForm->isValid()){
            $slug = strtolower($slugger->slug($keyword->getName()));

            $keyword->setSlug($slug);

            $em->persist($keyword);
            $em->flush();

            $this->addFlash('success', 'Le mot-clé a été crée');

            return $this->redirectToRoute('app_admin_keywords_index');
        }


        return $this->render('admin/keywords/add.html.twig', [
            'keywordForm' => $keywordForm->createView()
        ]);
    }
}
