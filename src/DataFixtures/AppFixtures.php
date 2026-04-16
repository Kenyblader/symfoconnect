<?php

namespace App\DataFixtures;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
       
    }
    public function load(ObjectManager $manager): void
    {
         $usersData = [
            [
                'email'    => 'admin@exoconnect.local',
                'username' => 'admin',
                'bio'      => 'Administrateur de la plateforme ExoConnect.',
                'avatar'   => 'https://imgs.search.brave.com/Lu2jXau_AeRQZWwriOGKl22eMoFhuvV4HwhGFRumRhI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWcu/ZnJlZXBpay5jb20v/cGhvdG9zLWdyYXR1/aXRlL2F2YXRhci1h/bmRyb2d5bmUtcGVy/c29ubmUtcXVlZXIt/bm9uLWJpbmFpcmVf/MjMtMjE1MTEwMDIw/NS5qcGc_c2VtdD1h/aXNfaW5jb21pbmcm/dz03NDAmcT04MA',
                'roles'    => ['ROLE_ADMIN'],
            ],
            [
                'email'    => 'alice@exoconnect.local',
                'username' => 'alice',
                'bio'      => 'Passionnée de développement web et de café ☕',
                'avatar'   => 'https://imgs.search.brave.com/t61wsI6Nf4uOQVBij5FNGzMXjOAsT91m29-TJy5QIzE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5nZXR0eWltYWdl/cy5jb20vaWQvMTQ4/MzQ4NzAzNC9mci9w/aG90by9wb3J0cmFp/dC1kdW4tbWlnbm9u/LWF2YXRhci1mJUMz/JUE5bWluaW4tZGUt/amV1LXZpZCVDMyVB/OW8uanBnP3M9NjEy/eDYxMiZ3PTAmaz0y/MCZjPXdIbmJpUkNI/M05CQ0doVlY2NmVr/akQzZ3ZZUlMxV3RG/dVg0bnRVYlA3Y1k9',
                'roles'    => [],
            ],
            [
                'email'    => 'bob@exoconnect.local',
                'username' => 'bob',
                'bio'      => 'Fan de Symfony et de randonnée 🏔️',
                'avatar'   => 'https://imgs.search.brave.com/Y20_Qf09jZ8KyraFayP-Bh7mXPopmU4Pc6JBLcB4CBY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wMjcv/OTUxLzEzMC9zbWFs/bC9hZnJpY2EtZ3V5/LTNkLWF2YXRhci1j/aGFyYWN0ZXItaWxs/dXN0cmF0aW9ucy1w/bmcucG5n',
                'roles'    => [],
            ],
        ];

        $users = [];

        foreach ($usersData as $userData) {
            $user = new User();
            $user->setEmail($userData['email']);
            $user->setUsername($userData['username']);
            $user->setBio($userData['bio']);
            $user->setRoles($userData['roles']);
            $user->setAvatarUrl($userData['avatar']);
            $user->setCreatedAt(new \DateTimeImmutable('-' . rand(1, 365) . ' days'));
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password')
            );

            $manager->persist($user);
            $users[$userData['username']] = $user;
        }

        // Création des 25 posts
        $postsData = [
            ['author' => 'admin',  'content' => 'Bienvenue sur ExoConnect ! La plateforme est officiellement lancée. 🚀'],
            ['author' => 'admin',  'content' => 'Pensez à compléter votre profil pour une meilleure expérience sur la plateforme.'],
            ['author' => 'admin',  'content' => 'Nouvelle mise à jour disponible ! Nous avons amélioré les performances globales.'],
            ['author' => 'alice',  'content' => 'Première journée sur ExoConnect, hâte de découvrir la communauté ! 😊'],
            ['author' => 'alice',  'content' => 'Je viens de terminer un projet Symfony, quelle satisfaction ! 💪'],
            ['author' => 'alice',  'content' => 'Astuce du jour : utilisez les fixtures Doctrine pour peupler votre BDD rapidement.'],
            ['author' => 'alice',  'content' => 'Le café du matin + du code Symfony = la combinaison parfaite ☕💻'],
            ['author' => 'alice',  'content' => 'Quelqu\'un a des recommandations de librairies Symfony pour gérer les notifications ?'],
            ['author' => 'bob',    'content' => 'Après des heures de debug, j\'ai enfin trouvé le bug. Un point-virgule manquant 😅'],
            ['author' => 'bob',    'content' => 'Salut tout le monde ! Bob est arrivé sur ExoConnect 🏔️'],
            ['author' => 'bob',    'content' => 'Retour de randonnée, ressourcé et prêt à coder ! 💻'],
            ['author' => 'bob',    'content' => 'Symfony 7 apporte tellement de nouvelles fonctionnalités, j\'explore encore !'],
            ['author' => 'bob',    'content' => 'Question : vous préférez travailler avec des API REST ou du rendu serveur Twig ?'],
            ['author' => 'bob',    'content' => 'Docker + Symfony = environnement de dev parfait et reproductible. 🐳'],
            ['author' => 'alice',  'content' => 'Twig est vraiment un moteur de template très puissant une fois qu\'on le maîtrise.'],
            ['author' => 'alice',  'content' => 'Je travaille sur un nouveau projet de réseau social avec Symfony 7. Exciting ! 🎉'],
            ['author' => 'admin',  'content' => 'Rappel : respectez les règles de la communauté. Soyons bienveillants ! 🤝'],
            ['author' => 'admin',  'content' => 'Des nouvelles fonctionnalités arrivent bientôt, restez connectés ! 👀'],
            ['author' => 'alice',  'content' => 'Doctrine ORM simplifie tellement la gestion de base de données, je l\'adore !'],
            ['author' => 'alice',  'content' => 'Bootstrap 5 + Symfony = des interfaces propres en un temps record. 🎨'],
            ['author' => 'alice',  'content' => 'N\'oubliez pas de versionner votre code avec Git ! Commit souvent, commit tôt.'],
            ['author' => 'bob',    'content' => 'J\'ai enfin compris les services Symfony et l\'injection de dépendances. Game changer !'],
            ['author' => 'bob',    'content' => 'Petit rappel : pensez à optimiser vos requêtes Doctrine avec des jointures. 🔍'],
            ['author' => 'bob',    'content' => 'Le système de formulaires Symfony est vraiment bien pensé une fois qu\'on le comprend.'],
            ['author' => 'bob',    'content' => 'Bonne nuit la communauté ! À demain pour de nouvelles aventures en Symfony 🌙'],
        ];

        foreach ($postsData as $index => $postData) {
            $post = new Post();
            $post->setContent($postData['content']);
            $post->setCreatedAt(new \DateTimeImmutable('-' . (25 - $index) . ' hours'));
            $post->setAuthor($users[$postData['author']]);

            $manager->persist($post);
        }

        $manager->flush();
    }
}
