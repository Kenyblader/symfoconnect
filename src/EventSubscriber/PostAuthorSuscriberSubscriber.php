<?php

namespace App\EventSubscriber;

use ApiPlatform\Symfony\EventListener\EventPriorities;
use App\Entity\Post;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class PostAuthorSuscriberSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly Security $security)
    {}
    
    public function onViewEvent(ViewEvent $event): void
    {
       $post = $event->getControllerResult();

        if (!$post instanceof Post) {
            return;
        }

        $user = $this->security->getUser();

        if ($post->getAuthor() === null) {
            $post->setAuthor($user);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::VIEW => ['onViewEvent', EventPriorities::PRE_WRITE],
        ];
    }
}
