<?php

namespace App\Controller;

use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class FeedController extends AbstractController
{
    #[Route('/feed', name: 'app_feed')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(PostRepository $postRepository, CacheInterface $cache): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        $following = $user->getFollowing();

        $posts = $cache->get('feed_user_' . $user->getId(), function(ItemInterface $item) use ($postRepository, $following) {
                $item->expiresAfter(300); // Cache for 5 minutes
            return $postRepository->findFeedPosts($following);
        }); 

        return $this->render('feed/index.html.twig', [
            'controller_name' => 'FeedController',
            'posts' => $posts,
        ]);
    }
}
