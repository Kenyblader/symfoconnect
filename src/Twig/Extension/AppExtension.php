<?php

namespace App\Twig\Extension;

use App\Repository\MessageRepository;
use App\Twig\Runtime\AppExtensionRuntime;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Config\SecurityConfig;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private $security;
    private $messageRepository;

        public function __construct(Security $security, MessageRepository $messageRepository)
        {
            $this->security = $security;
            $this->messageRepository = $messageRepository;
        }

    public function getFilters(): array
    {
        return [
            // If your filter generates SAFE HTML, you should add a third
            // parameter: ['is_safe' => ['html']]
            // Reference: https://twig.symfony.com/doc/3.x/advanced.html#automatic-escaping
            new TwigFilter('filter_name', [AppExtensionRuntime::class, 'doSomething']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('unreadMessagesCount', [$this, 'getUnreadMessagesCount']),
        ];
    }

     public function getUnreadMessagesCount(): int
    {
        $user = $this->security->getUser();

        if (!$user) {
            return 0;
        }

        return $this->messageRepository->countUnreadMessages($user);
    }
}
