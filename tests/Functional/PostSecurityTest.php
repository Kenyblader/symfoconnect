<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PostSecurityTest extends WebTestCase
{
    public function testNewPostRedirectsToLoginIfNotConnected(): void
    {
        $client = static::createClient();
        $client->request('GET', '/post/nouveau');

        $this->assertResponseRedirects('/login');
    }
}