<?php

namespace App\DataFixtures;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class TestFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }
    public function load(ObjectManager $manager): void
    {
    //     $user = new User();
    //     $user->setUsername('testuser');
    //     $user->setEmail('testuser@example.com');
    //     $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
    //     $user->setBio('Ceci est un utilisateur de test.');
    //     $user->setAvatarUrl('https://imgs.search.brave.com/-BGHf6CITVFyEfHyOLNhL5_4kmR2hs-TMMxG8YmBXSE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWcu/ZnJlZXBpay5jb20v/cHNkLXByZW1pdW0v/YXZhdGFyLTNkLWVs/ZWdhbnRfOTc1MTYz/LTgwMy5qcGc_c2Vt/dD1haXNfaHlicmlk/Jnc9NzQwJnE9ODA');
    //     $user->setCreatedAt(new \DateTimeImmutable());
    //     $manager->persist($user);
        
    //    $data = [
    //         [
    //             'content' => "Aujourd’hui j’ai commencé mon projet Symfony 🚀",
    //             'date' => '-2 hours'
    //         ],
    //         [
    //             'content' => "Franchement Symfony devient de plus en plus clair 🔥",
    //             'date' => '-1 hour'
    //         ],
    //         [
    //             'content' => "Objectif : finir SymfoConnect avant la fin de la semaine 💪",
    //             'date' => 'now'
    //         ]
    //     ];

    //     foreach ($data as $item) {
    //         $post = new Post();
    //         $post->setContent($item['content']);
    //         $post->setCreatedAt(new \DateTimeImmutable($item['date']));
    //         $post->setAuthor($user);
    //         $manager->persist($post);
    //     }


        $manager->flush();
    }
}
