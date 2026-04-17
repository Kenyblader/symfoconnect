<?php

namespace App\MessageHandler;

use App\Message\SendMessageEmail;
use App\Repository\MessageRepository;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Mime\Email;

#[AsMessageHandler]
final class SendMessageEmailHandler
{
    public function __construct(
        private  MessageRepository $messageRepository,
        private  MailerInterface $mailer,
    )
    {}
    public function __invoke(SendMessageEmail $message): void
    {
        $msg = $this->messageRepository->find($message->getMessageId());
        if (!$msg) {
            return;
        }

        $email = (new Email())
            ->from('noreply@symfoconnect.com')
            ->to($msg->getRecipient()->getEmail())
            ->subject('Vous avez recu un nouveau message de ' . $msg->getSender()->getUserName())
            ->text($msg->getContent());

        $this->mailer->send($email);
    }
}
