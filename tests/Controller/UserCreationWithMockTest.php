<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCreationWithMockTest extends TestCase
{
    /** @var MockObject&UserPasswordHasherInterface */
    private $passwordHasher;
    
    /** @var MockObject&EntityManagerInterface */
    private $entityManager;

    protected function setUp(): void
    {
        // Créer des mocks des dépendances
        $this->passwordHasher = $this->createMock(UserPasswordHasherInterface::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
    }

    /**
     * Test la création d'un utilisateur avec mock du PasswordHasher
     */
    public function testCreateUserWithHashedPassword(): void
    {
        // Configurer le mock pour retourner un mot de passe hashé
        $this->passwordHasher
            ->expects($this->once())
            ->method('hashPassword')
            ->with($this->isInstanceOf(User::class), 'password123')
            ->willReturn('$2y$13$hashed_password_value');

        // Créer l'utilisateur
        $user = new User();
        $user->setEmail('john@example.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setRoles(['ROLE_USER']);

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'password123');
        $user->setPassword($hashedPassword);

        // Assertions
        $this->assertEquals('john@example.com', $user->getEmail());
        $this->assertEquals('$2y$13$hashed_password_value', $user->getPassword());
        $this->assertContains('ROLE_USER', $user->getRoles());
    }

    /**
     * Test la création d'un admin avec mock du PasswordHasher
     */
    public function testCreateAdminUserWithHashedPassword(): void
    {
        $this->passwordHasher
            ->expects($this->once())
            ->method('hashPassword')
            ->with($this->isInstanceOf(User::class), 'admin_password')
            ->willReturn('$2y$13$admin_hashed_password');

        $user = new User();
        $user->setEmail('admin@example.com');
        $user->setFirstName('Admin');
        $user->setLastName('User');
        $user->setRoles(['ROLE_ADMIN']);

        $hashedPassword = $this->passwordHasher->hashPassword($user, 'admin_password');
        $user->setPassword($hashedPassword);

        $this->assertContains('ROLE_ADMIN', $user->getRoles());
        $this->assertEquals('$2y$13$admin_hashed_password', $user->getPassword());
    }

    /**
     * Test la persistance d'un utilisateur avec mock de l'EntityManager
     */
    public function testPersistUserWithMockedEntityManager(): void
    {
        // Configurer les mocks
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(User::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer et persister l'utilisateur
        $user = new User();
        $user->setEmail('persist@example.com');
        $user->setFirstName('Test');
        $user->setLastName('Persist');
        $user->setPassword('hashed_password');
        $user->setRoles(['ROLE_USER']);

        // Appeler les mocks
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $this->assertNotNull($user->getEmail());
    }

    /**
     * Test la création d'un utilisateur complet avec tous les mocks
     */
    public function testCompleteUserCreationFlow(): void
    {
        // Configurer les mocks
        $this->passwordHasher
            ->expects($this->once())
            ->method('hashPassword')
            ->with($this->isInstanceOf(User::class), 'secure_password')
            ->willReturn('$2y$13$complete_flow_hashed');

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(User::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer l'utilisateur
        $user = new User();
        $user->setEmail('complete@example.com');
        $user->setFirstName('Complete');
        $user->setLastName('Flow');
        $user->setRoles(['ROLE_MANAGER']);

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'secure_password');
        $user->setPassword($hashedPassword);

        // Persister
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        // Vérifications finales
        $this->assertEquals('complete@example.com', $user->getEmail());
        $this->assertEquals('Complete', $user->getFirstName());
        $this->assertEquals('Flow', $user->getLastName());
        $this->assertContains('ROLE_MANAGER', $user->getRoles());
    }
}
