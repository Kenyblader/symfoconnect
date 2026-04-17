<?php

namespace App\Repository;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Message>
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    public function findConversations(User $user): array
    {
        return $this->createQueryBuilder('m')
            ->select('m')
            ->where('m.sender = :user OR m.recipient = :user')
            ->setParameter('user', $user)
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findConversation(User $user, User $other): array
    {
        return $this->createQueryBuilder('m')
            ->where('(m.sender = :user AND m.recipient = :other) OR (m.sender = :other AND m.recipient = :user)')
            ->setParameter('user', $user)
            ->setParameter('other', $other)
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function markAsRead(User $user, User $sender, EntityManagerInterface $em): void
    {
        $messages = $this->createQueryBuilder('m')
            ->where('m.sender = :sender AND m.recipient = :user AND m.isRead = false')
            ->setParameter('sender', $sender)
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();

        foreach ($messages as $message) {
            $message->setIsRead(true);
        }

        $em->flush();
    }

    public function countUnreadMessages($user): int
    {
        return $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.recipient = :user')
            ->andWhere('m.isRead = false')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

}
