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
    name: 'app:import-products-csv',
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

        // Read file content
        $content = file_get_contents($filePath);
        if (!$content) {
            $io->error('Unable to read file');
            return Command::FAILURE;
        }

        // Split by lines
        $lines = array_filter(explode("\n", $content), fn($line) => !empty(trim($line)));
        if (count($lines) < 2) {
            $io->error('CSV file must contain header and at least one data row');
            return Command::FAILURE;
        }

        // Parse header
        $header = str_getcsv(trim(array_shift($lines)), ';');
        $expectedHeader = ['name', 'description', 'price', 'type', 'stock', 'weight', 'dimensions', 'licenseKey', 'maxDownloads'];
        if ($header !== $expectedHeader) {
            $io->error('Invalid CSV format. Expected columns: ' . implode(', ', $expectedHeader));
            return Command::FAILURE;
        }

        $count = 0;
        $errors = 0;
        $progressBar = $io->createProgressBar();
        $progressBar->start();

        foreach ($lines as $lineNum => $line) {
            try {
                // Use str_getcsv for proper quoted field handling
                $row = str_getcsv($line, ';');
                
                // Ensure exactly 9 columns
                while (count($row) < 9) {
                    $row[] = '';
                }
                // Trim excess columns if more than 9
                if (count($row) > 9) {
                    $row = array_slice($row, 0, 9);
                }
                
                // Skip empty rows
                if (count($row) < 3 || empty($row[0])) {
                    continue;
                }

                // Map columns explicitly by index
                $name = isset($row[0]) ? trim($row[0]) : null;
                $description = isset($row[1]) ? trim($row[1]) : null;
                $price = isset($row[2]) ? trim($row[2]) : null;
                $type = isset($row[3]) ? trim($row[3]) : null;
                $stock = isset($row[4]) ? trim($row[4]) : null;
                $weight = isset($row[5]) ? trim($row[5]) : null;
                $dimensions = isset($row[6]) ? trim($row[6]) : null;
                $licenseKey = isset($row[7]) ? trim($row[7]) : null;
                $maxDownloads = isset($row[8]) ? trim($row[8]) : null;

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
                } else if ($product->getType() === ProductType::DIGITAL) {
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
                $io->writeln(sprintf('Error importing row: %s', implode(',', $row ?? [])));
            }
        }

        $this->em->flush();
        $progressBar->finish();

        $io->success(sprintf('Imported %d products with %d errors', $count, $errors));
        return Command::SUCCESS;
    }
}
