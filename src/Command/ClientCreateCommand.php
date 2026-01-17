<?php

namespace App\Command;

use App\Entity\Client;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(
    name: 'app:client:create',
    description: 'Créer un client via la ligne de commande',
)]
class ClientCreateCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var QuestionHelper $helper */
        $helper = $this->getHelper('question');

        $output->writeln('<info>📝 Création d\'un nouveau client</info>');
        $output->writeln('');

        // Prénom
        $firstNameQuestion = new Question('<question>Prénom:</question> ');
        $firstName = $helper->ask($input, $output, $firstNameQuestion);

        // Nom
        $lastNameQuestion = new Question('<question>Nom:</question> ');
        $lastName = $helper->ask($input, $output, $lastNameQuestion);

        // Email
        $emailQuestion = new Question('<question>Email:</question> ');
        $email = $helper->ask($input, $output, $emailQuestion);

        // Téléphone
        $phoneQuestion = new Question('<question>Numéro de téléphone (optionnel):</question> ');
        $phoneQuestion->setNormalizer(function ($value) {
            return $value ?: null;
        });
        $phone = $helper->ask($input, $output, $phoneQuestion);

        // Adresse
        $addressQuestion = new Question('<question>Adresse (optionnel):</question> ');
        $addressQuestion->setNormalizer(function ($value) {
            return $value ?: null;
        });
        $address = $helper->ask($input, $output, $addressQuestion);

        // Créer le client
        $client = new Client();
        $client->setFirstname($firstName);
        $client->setLastname($lastName);
        $client->setEmail($email);
        $client->setPhoneNumber($phone);
        $client->setAddress($address);
        $client->setCreatedAt(new \DateTimeImmutable());

        // Valider
        $errors = $this->validator->validate($client);

        if (count($errors) > 0) {
            $output->writeln('<error>❌ Erreurs de validation:</error>');
            foreach ($errors as $error) {
                $output->writeln('<error>- ' . $error->getMessage() . '</error>');
            }
            return Command::FAILURE;
        }

        // Persister
        $this->em->persist($client);
        
        try {
            $this->em->flush();
            $output->writeln('<info>✓ Client créé avec succès (ID: ' . $client->getId() . ')</info>');
            return Command::SUCCESS;
        } catch (UniqueConstraintViolationException $e) {
            $output->writeln('<error>❌ Erreur: Cet email existe déjà!</error>');
            return Command::FAILURE;
        }
    }
}
