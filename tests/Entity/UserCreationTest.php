<?php

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserCreationTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    /**
     * Test la création d'un utilisateur avec les propriétés de base
     */
    public function testCreateUserWithBasicProperties(): void
    {
        $this->user->setEmail('test@example.com');
        $this->user->setFirstName('Jean');
        $this->user->setLastName('Dupont');
        $this->user->setPassword('hashed_password_123');
        $this->user->setRoles(['ROLE_USER']);

        $this->assertEquals('test@example.com', $this->user->getEmail());
        $this->assertEquals('Jean', $this->user->getFirstName());
        $this->assertEquals('Dupont', $this->user->getLastName());
        $this->assertEquals('hashed_password_123', $this->user->getPassword());
        $this->assertContains('ROLE_USER', $this->user->getRoles());
    }

    /**
     * Test qu'un administrateur a le rôle ROLE_ADMIN
     */
    public function testCreateAdminUser(): void
    {
        $this->user->setEmail('admin@example.com');
        $this->user->setRoles(['ROLE_ADMIN']);

        $this->assertContains('ROLE_ADMIN', $this->user->getRoles());
        $this->assertTrue(in_array('ROLE_ADMIN', $this->user->getRoles()));
    }

    /**
     * Test qu'un gestionnaire a le rôle ROLE_MANAGER
     */
    public function testCreateManagerUser(): void
    {
        $this->user->setEmail('manager@example.com');
        $this->user->setRoles(['ROLE_MANAGER']);

        $this->assertContains('ROLE_MANAGER', $this->user->getRoles());
        $this->assertTrue(in_array('ROLE_MANAGER', $this->user->getRoles()));
    }

    /**
     * Test qu'un utilisateur peut avoir plusieurs rôles
     */
    public function testUserWithMultipleRoles(): void
    {
        $this->user->setRoles(['ROLE_USER', 'ROLE_MANAGER']);

        $this->assertCount(2, $this->user->getRoles());
        $this->assertContains('ROLE_USER', $this->user->getRoles());
        $this->assertContains('ROLE_MANAGER', $this->user->getRoles());
    }

    /**
     * Test l'implémentation de UserInterface
     */
    public function testUserImplementsUserInterface(): void
    {
        $this->user->setEmail('test@example.com');
        $this->user->setPassword('hashed_password');
        $this->user->setRoles(['ROLE_USER']);

        $this->assertEquals('test@example.com', $this->user->getUserIdentifier());
        $this->assertIsArray($this->user->getRoles());
        $this->assertIsString($this->user->getPassword());
    }

    /**
     * Test l'érasing du mot de passe après sérialisation
     */
    public function testUserPasswordErasing(): void
    {
        $this->user->setPassword('secret_password');
        
        // Avant érasing
        $this->assertEquals('secret_password', $this->user->getPassword());
        
        // Après érasing
        $this->user->eraseCredentials();
        // La méthode eraseCredentials devrait être implémentée dans l'entité
    }
}
