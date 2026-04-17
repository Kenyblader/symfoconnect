<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Cache\CacheInterface;

final class PostController extends AbstractController
{
    #[Route('/post/nouveau', name: 'app_post_new')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function new(Request $request, EntityManagerInterface $em, CacheInterface $cache): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setAuthor($user);
            $post->setCreatedAt(new \DateTimeImmutable());
            $em->persist($post);
            $em->flush();
            $cache->delete('feed_user_' . $user->getId());
            return $this->redirectToRoute('app_home');
        }

        return $this->render('post/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/post/{id}/like', name: 'app_post_like')]
    public function like(int $id, PostRepository $postRepository, EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        $post = $postRepository->find($id);

        if (!$post) {
            throw $this->createNotFoundException();
        }

        $post->addLike($user);

        $em->flush();

        return $this->redirect($request->headers->get('referer'));
    }

    #[Route('/post/{id}/unlike', name: 'app_post_unlike')]
    public function unlike(int $id, PostRepository $postRepository, EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        $post = $postRepository->find($id);

        if ($post) {
            $post->removeLike($user);
            $em->flush();
        }

        return $this->redirect($request->headers->get('referer'));

    }

    #[Route('/post/{id}/delete', name: 'app_post_delete')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function delete(Post $post, EntityManagerInterface $em, Request $request): Response
    {
        $this->denyAccessUnlessGranted('POST_DELETE', $post);

        $em->remove($post);
        $em->flush();

        $this->addFlash('success', 'Post supprimé avec succès');

        return $this->redirect($request->headers->get('referer'));
    }
}
