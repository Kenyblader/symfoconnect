<?php

namespace App\Controller;

use App\Entity\Message;
use App\Form\MessageType;
use App\Message\SendMessageEmail;
use App\Repository\MessageRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Messenger\SendEmailMessage;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MessageController extends AbstractController
{
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/message', name: 'app_messages')]
    public function index( MessageRepository $messageRepository): Response
    {
        $user = $this->getUser();
        $conversations = $messageRepository->findConversations($user);
        return $this->render('message/index.html.twig', [
            'conversations' => $conversations,
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/message/{userId}', name: 'app_message_conversation')]
    public function show(int $userId, 
        MessageRepository $messageRepository,
        UserRepository $userRepository,
        EntityManagerInterface $em,
        Request $request,
        MessageBusInterface $bus
    ): Response {
        $user = $this->getUser();
        $recipient  = $userRepository->find($userId);
        if (!$recipient) {
            throw $this->createNotFoundException('Utilisateur non trouvé.');
        }
        $messageRepository->markAsRead($user, $recipient, $em);
        $messages = $messageRepository->findConversation($user, $recipient);

        $message = new Message();
        $form = $this->createForm(MessageType::class, $message);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $message->setSender($user);
            $message->setRecipient($recipient);
            $message->setCreatedAt(new \DateTimeImmutable());
            $message->setIsRead(false);

            $em->persist($message);
            $em->flush();

            $bus->dispatch(new SendMessageEmail($message->getId()));

            return $this->redirect($request->headers->get('referer'));
        }

        return $this->render('message/show.html.twig', [
            'recipient' => $recipient,
            'messages'  => $messages,
            'form'      => $form->createView(),
        ]);
    }
}
