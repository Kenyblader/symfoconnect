<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ApiPostTest extends WebTestCase
{
    public function testGetApiPostsReturnsValidJson(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/posts', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertNotNull($data);
        $this->assertIsArray($data);
    }
}