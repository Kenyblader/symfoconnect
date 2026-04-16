<?php

namespace App\Controller;

use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PostRepository $postRepository, Request $request): Response
    {

        $sort = $request->query->get('sort', 'date');
        if ($sort === 'author') {
            $posts = $postRepository->findBy([], ['author' => 'ASC', 'createdAt' => 'DESC'], 10);
        } else {
            $posts = $postRepository->findBy([], ['createdAt' => 'DESC'], 10);
        }

        return $this->render('home/index.html.twig', [
            'posts' => $posts,
            'sort' => $sort,
        ]);
    }
}
