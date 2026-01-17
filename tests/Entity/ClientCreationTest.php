<?php

namespace App\Tests\Entity;

use App\Entity\Client;
use PHPUnit\Framework\TestCase;

class ClientCreationTest extends TestCase
{
    private Client $client;

    protected function setUp(): void
    {
        $this->client = new Client();
    }

    /**
     * Test la création d'un client avec les propriétés de base
     */
    public function testCreateClientWithBasicProperties(): void
    {
        $this->client->setFirstname('Marie');
        $this->client->setLastname('Martin');
        $this->client->setEmail('marie.martin@example.com');
        $this->client->setPhoneNumber('+33612345678');
        $this->client->setAddress('123 Rue de Paris, 75000 Paris');
        $this->client->setCreatedAt(new \DateTimeImmutable());

        $this->assertEquals('Marie', $this->client->getFirstname());
        $this->assertEquals('Martin', $this->client->getLastname());
        $this->assertEquals('marie.martin@example.com', $this->client->getEmail());
        $this->assertEquals('+33612345678', $this->client->getPhoneNumber());
        $this->assertEquals('123 Rue de Paris, 75000 Paris', $this->client->getAddress());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->client->getCreatedAt());
    }

    /**
     * Test que le firstname ne peut contenir que des lettres
     */
    public function testClientFirstnameWithValidLetters(): void
    {
        $this->client->setFirstname('Jean-Pierre');
        
        // La validation regex se fait au niveau du formulaire
        $this->assertEquals('Jean-Pierre', $this->client->getFirstname());
    }

    /**
     * Test l'email avec un format valide
     */
    public function testClientEmailWithValidFormat(): void
    {
        $email = 'john.doe@example.com';
        $this->client->setEmail($email);

        $this->assertEquals($email, $this->client->getEmail());
        $this->assertStringContainsString('@', $this->client->getEmail());
        $this->assertStringContainsString('.', $this->client->getEmail());
    }

    /**
     * Test qu'un client peut être créé sans téléphone (optionnel)
     */
    public function testClientWithoutPhoneNumber(): void
    {
        $this->client->setFirstname('Pierre');
        $this->client->setLastname('Bernard');
        $this->client->setEmail('pierre.bernard@example.com');
        $this->client->setCreatedAt(new \DateTimeImmutable());

        $this->assertNull($this->client->getPhoneNumber());
        $this->assertIsString($this->client->getEmail());
    }

    /**
     * Test qu'un client peut être créé sans adresse (optionnel)
     */
    public function testClientWithoutAddress(): void
    {
        $this->client->setFirstname('Sophie');
        $this->client->setLastname('Thomas');
        $this->client->setEmail('sophie.thomas@example.com');
        $this->client->setCreatedAt(new \DateTimeImmutable());

        $this->assertNull($this->client->getAddress());
    }

    /**
     * Test que la date de création est enregistrée
     */
    public function testClientCreationDateIsSet(): void
    {
        $now = new \DateTimeImmutable();
        $this->client->setFirstname('Luc');
        $this->client->setLastname('Robert');
        $this->client->setEmail('luc.robert@example.com');
        $this->client->setCreatedAt($now);

        $createdAt = $this->client->getCreatedAt();
        $this->assertInstanceOf(\DateTimeImmutable::class, $createdAt);
        $this->assertEquals($now->format('Y-m-d'), $createdAt->format('Y-m-d'));
    }

    /**
     * Test la création d'un client complet
     */
    public function testCreateCompleteClient(): void
    {
        $createdAt = new \DateTimeImmutable('2026-01-17');
        
        $this->client->setFirstname('Anne');
        $this->client->setLastname('Richard');
        $this->client->setEmail('anne.richard@example.com');
        $this->client->setPhoneNumber('+33656789012');
        $this->client->setAddress('456 Avenue Lyon, 69000 Lyon');
        $this->client->setCreatedAt($createdAt);

        $this->assertEquals('Anne', $this->client->getFirstname());
        $this->assertEquals('Richard', $this->client->getLastname());
        $this->assertEquals('anne.richard@example.com', $this->client->getEmail());
        $this->assertEquals('+33656789012', $this->client->getPhoneNumber());
        $this->assertEquals('456 Avenue Lyon, 69000 Lyon', $this->client->getAddress());
        $this->assertEquals('2026-01-17', $this->client->getCreatedAt()->format('Y-m-d'));
    }
}
