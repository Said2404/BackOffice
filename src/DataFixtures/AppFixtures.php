<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Admin user
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'password123'));
        $manager->persist($admin);

        // Manager user
        $managerUser = new User();
        $managerUser->setEmail('manager@example.com');
        $managerUser->setFirstName('Manager');
        $managerUser->setLastName('User');
        $managerUser->setRoles(['ROLE_MANAGER']);
        $managerUser->setPassword($this->passwordHasher->hashPassword($managerUser, 'password123'));
        $manager->persist($managerUser);

        // Regular user
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setFirstName('Regular');
        $user->setLastName('User');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
        $manager->persist($user);

        // Créer des clients de test
        $clients = [
            ['Dupont', 'Jean', 'jean.dupont@example.com', '+33612345678', '123 Rue de Paris, 75000 Paris'],
            ['Martin', 'Marie', 'marie.martin@example.com', '+33623456789', '456 Avenue Lyon, 69000 Lyon'],
            ['Bernard', 'Pierre', 'pierre.bernard@example.com', '+33634567890', '789 Boulevard Marseille, 13000 Marseille'],
            ['Thomas', 'Sophie', 'sophie.thomas@example.com', null, '321 Rue Toulouse, 31000 Toulouse'],
            ['Robert', 'Luc', 'luc.robert@example.com', '+33645678901', '654 Chemin Nice, 06000 Nice'],
            ['Richard', 'Anne', 'anne.richard@example.com', '+33656789012', null],
            ['Petit', 'Paul', 'paul.petit@example.com', '+33667890123', '987 Rue Nantes, 44000 Nantes'],
            ['Durand', 'Isabelle', 'isabelle.durand@example.com', '+33678901234', '147 Boulevard Strasbourg, 67000 Strasbourg'],
        ];

        foreach ($clients as [$lastname, $firstname, $email, $phone, $address]) {
            $client = new Client();
            $client->setFirstname($firstname);
            $client->setLastname($lastname);
            $client->setEmail($email);
            $client->setPhoneNumber($phone);
            $client->setAddress($address);
            $client->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($client);
        }

        $manager->flush();
    }
}
