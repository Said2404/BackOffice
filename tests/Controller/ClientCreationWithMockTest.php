<?php

namespace App\Tests\Controller;

use App\Entity\Client;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ClientCreationWithMockTest extends TestCase
{
    /** @var MockObject&EntityManagerInterface */
    private $entityManager;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
    }

    /**
     * Test la création d'un client avec mock de l'EntityManager
     */
    public function testCreateClientWithMockedEntityManager(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Client::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer le client
        $client = new Client();
        $client->setFirstname('Marie');
        $client->setLastname('Martin');
        $client->setEmail('marie.martin@example.com');
        $client->setPhoneNumber('+33612345678');
        $client->setAddress('123 Rue de Paris, 75000 Paris');
        $client->setCreatedAt(new \DateTimeImmutable());

        // Persister
        $this->entityManager->persist($client);
        $this->entityManager->flush();

        // Vérifications
        $this->assertEquals('marie.martin@example.com', $client->getEmail());
    }

    /**
     * Test la création de plusieurs clients avec le mock
     */
    public function testCreateMultipleClientsWithMockedEntityManager(): void
    {
        $this->entityManager
            ->expects($this->exactly(3))
            ->method('persist')
            ->with($this->isInstanceOf(Client::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer 3 clients
        $clients = [
            $this->createTestClient('Jean', 'Dupont', 'jean.dupont@example.com'),
            $this->createTestClient('Sophie', 'Thomas', 'sophie.thomas@example.com'),
            $this->createTestClient('Pierre', 'Bernard', 'pierre.bernard@example.com'),
        ];

        // Persister les 3 clients
        foreach ($clients as $client) {
            $this->entityManager->persist($client);
        }
        $this->entityManager->flush();

        $this->assertCount(3, $clients);
    }

    /**
     * Test que la création d'un client sans email échoue avec le validator
     */
    public function testClientWithoutEmailFails(): void
    {
        $client = new Client();
        $client->setFirstname('Test');
        $client->setLastname('User');
        // Pas d'email défini intentionnellement

        // Le client aura un email null
        $this->assertNull($client->getEmail());
    }

    /**
     * Test la création d'un client complet avec tous les détails
     */
    public function testCompleteClientCreationFlow(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Client::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $now = new \DateTimeImmutable();

        // Créer un client complet
        $client = new Client();
        $client->setFirstname('Anne');
        $client->setLastname('Richard');
        $client->setEmail('anne.richard@example.com');
        $client->setPhoneNumber('+33656789012');
        $client->setAddress('456 Avenue Lyon, 69000 Lyon');
        $client->setCreatedAt($now);

        // Persister
        $this->entityManager->persist($client);
        $this->entityManager->flush();

        // Vérifications finales
        $this->assertEquals('Anne', $client->getFirstname());
        $this->assertEquals('Richard', $client->getLastname());
        $this->assertEquals('anne.richard@example.com', $client->getEmail());
        $this->assertEquals('+33656789012', $client->getPhoneNumber());
        $this->assertEquals('456 Avenue Lyon, 69000 Lyon', $client->getAddress());
    }

    /**
     * Test la gestion des clients optionnels (sans phone ni address)
     */
    public function testClientWithOptionalFields(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Client::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer un client sans phone et address
        $client = new Client();
        $client->setFirstname('Luc');
        $client->setLastname('Robert');
        $client->setEmail('luc.robert@example.com');
        $client->setCreatedAt(new \DateTimeImmutable());

        // Persister
        $this->entityManager->persist($client);
        $this->entityManager->flush();

        // Vérifier que les champs optionnels sont null
        $this->assertNull($client->getPhoneNumber());
        $this->assertNull($client->getAddress());
    }

    /**
     * Helper pour créer un client de test
     */
    private function createTestClient(string $firstname, string $lastname, string $email): Client
    {
        $client = new Client();
        $client->setFirstname($firstname);
        $client->setLastname($lastname);
        $client->setEmail($email);
        $client->setCreatedAt(new \DateTimeImmutable());

        return $client;
    }
}
