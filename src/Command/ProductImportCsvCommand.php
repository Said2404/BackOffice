<?php

namespace App\Command;

use App\Entity\Product;
use App\Enum\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:product:import-csv',
    description: 'Import products from a CSV file',
)]
class ProductImportCsvCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('file', InputArgument::REQUIRED, 'Path to the CSV file to import')
            ->setHelp('This command imports products from a CSV file with columns: name,description,price,type,stock,weight,dimensions,licenseKey,maxDownloads')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = $input->getArgument('file');

        // Check file exists
        if (!file_exists($filePath)) {
            $io->error(sprintf('File not found: %s', $filePath));
            return Command::FAILURE;
        }

        // Open and read CSV
        $file = fopen($filePath, 'r');
        if (!$file) {
            $io->error('Unable to open file');
            return Command::FAILURE;
        }

        $header = fgetcsv($file, 0, ';');
        $expectedHeader = ['name', 'description', 'price', 'type', 'stock', 'weight', 'dimensions', 'licenseKey', 'maxDownloads'];
        if (!$header || $header !== $expectedHeader) {
            $io->error('Invalid CSV format. Expected columns: name,description,price,type,stock,weight,dimensions,licenseKey,maxDownloads');
            fclose($file);
            return Command::FAILURE;
        }

        $count = 0;
        $errors = 0;
        $progressBar = $io->createProgressBar();
        $progressBar->start();

        while (($row = fgetcsv($file, 0, ';')) !== false) {
            try {
                // Skip empty rows
                if (count($row) < 3 || empty($row[0])) {
                    continue;
                }

                [$name, $description, $price, $type, $stock, $weight, $dimensions, $licenseKey, $maxDownloads] = $row + array_fill(0, 9, null);

                $product = new Product();
                $product->setName(trim($name));
                $product->setDescription(trim($description));
                $product->setPrice((float) $price);
                $product->setType(ProductType::tryFrom(trim($type)) ?? ProductType::PHYSICAL);
                
                // Set type-specific fields
                if ($product->getType() === ProductType::PHYSICAL) {
                    if (!empty($stock)) $product->setStock((int) $stock);
                    if (!empty($weight)) $product->setWeight((float) $weight);
                    if (!empty($dimensions)) $product->setDimensions(trim($dimensions));
                } else {
                    if (!empty($licenseKey)) $product->setLicenseKey(trim($licenseKey));
                    if (!empty($maxDownloads)) $product->setMaxDownloads((int) $maxDownloads);
                }
                
                $product->setCreatedAt(new \DateTimeImmutable());
                $product->setUpdatedAt(new \DateTimeImmutable());

                $this->em->persist($product);
                $count++;

                // Flush every 50 products to avoid memory issues
                if ($count % 50 === 0) {
                    $this->em->flush();
                }

                $progressBar->advance();
            } catch (\Exception $e) {
                $errors++;
                $io->writeln(sprintf('Error importing row: %s', implode(',', $row)));
            }
        }

        $this->em->flush();
        $progressBar->finish();

        fclose($file);

        $io->success(sprintf('Imported %d products with %d errors', $count, $errors));
        return Command::SUCCESS;
    }
}
