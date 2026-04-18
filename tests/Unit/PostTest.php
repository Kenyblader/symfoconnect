<?php

namespace App\Tests\Unit;

use App\Entity\Post;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

class PostTest extends TestCase
{
    public function testPostContentIsSet(): void
    {
        $post = new Post();
        $post->setContent('Mon contenu de test');

        $this->assertEquals('Mon contenu de test', $post->getContent());
    }

    public function testPostAuthorIsSet(): void
    {
        $user = new User();
        $user->setEmail('test@test.com');

        $post = new Post();
        $post->setAuthor($user);

        $this->assertSame($user, $post->getAuthor());
    }

    public function testPostCreatedAtIsSet(): void
    {
        $post = new Post();
        $date = new \DateTimeImmutable();
        $post->setCreatedAt($date);

        $this->assertSame($date, $post->getCreatedAt());
    }
}