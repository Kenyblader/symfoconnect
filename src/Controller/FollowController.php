<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class FollowController extends AbstractController
{
    #[Route('/follow/{username}', name: 'app_follow')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(string $username, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        $userToFollow = $userRepository->findOneBy(['username' => $username]);

        if (!$userToFollow || $userToFollow === $user) {
            return $this->redirectToRoute('app_profile', ['username' => $username]);
        }

        if ($user) {
            $user->addFollowing($userToFollow);
            $em->persist($user);

            $notification = new Notification();
            $notification->setRecipient($userToFollow);
            $notification->setType('follow');
            $notification->setContent($user->getUsername().' vous a suivi');
            $notification->setCreatedAt(new \DateTimeImmutable());
            $em->persist($notification);

            $em->flush();
        }


        return $this->redirectToRoute('app_profile', ['username' => $username]);
    }

    #[Route('/unfollow/{username}', name: 'app_unfollow')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function unfollow(string $username, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        $targetUser = $userRepository->findOneBy(['username' => $username]);

        if ($targetUser && $targetUser !== $user) {
            $user->removeFollowing($targetUser);
            $em->flush();
        }

        return $this->redirectToRoute('app_profile', ['username' => $username]);
    }
}
