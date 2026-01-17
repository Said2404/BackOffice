<?php

namespace App\Tests\Entity;

use App\Entity\Product;
use App\Enum\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ProductCreationWithMockTest extends TestCase
{
    /** @var MockObject&EntityManagerInterface */
    private $entityManager;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
    }

    /**
     * Test la création d'un produit physique avec mock de l'EntityManager
     */
    public function testCreatePhysicalProductWithMockedEntityManager(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer le produit
        $product = new Product();
        $product->setName('Ballon de Football Pro');
        $product->setDescription('Ballon de football professionnel taille 5');
        $product->setPrice('49.99');
        $product->setType(ProductType::PHYSICAL);
        $product->setWeight(450.0);
        $product->setDimensions('22cm');
        $product->setStock(150);
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        // Persister
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        // Vérifications
        $this->assertEquals('Ballon de Football Pro', $product->getName());
        $this->assertEquals(ProductType::PHYSICAL, $product->getType());
    }

    /**
     * Test la création d'un produit numérique avec mock de l'EntityManager
     */
    public function testCreateDigitalProductWithMockedEntityManager(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer le produit
        $product = new Product();
        $product->setName('Logiciel d\'Analyse Vidéo');
        $product->setDescription('Analyseur vidéo haute performance pour coaches');
        $product->setPrice('149.99');
        $product->setType(ProductType::DIGITAL);
        $product->setLicenseKey('LICENSE-ABC-123-XYZ');
        $product->setMaxDownloads(5);
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        // Persister
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        // Vérifications
        $this->assertEquals('Logiciel d\'Analyse Vidéo', $product->getName());
        $this->assertEquals(ProductType::DIGITAL, $product->getType());
    }

    /**
     * Test la création de plusieurs produits avec le mock
     */
    public function testCreateMultipleProductsWithMockedEntityManager(): void
    {
        $this->entityManager
            ->expects($this->exactly(2))
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer 2 produits
        $products = [
            $this->createTestProduct('Raquette Tennis', '75.50', ProductType::PHYSICAL),
            $this->createTestProduct('Programme Yoga', '39.95', ProductType::DIGITAL),
        ];

        // Persister les 2 produits
        foreach ($products as $product) {
            $this->entityManager->persist($product);
        }
        $this->entityManager->flush();

        $this->assertCount(2, $products);
        $this->assertEquals(ProductType::PHYSICAL, $products[0]->getType());
        $this->assertEquals(ProductType::DIGITAL, $products[1]->getType());
    }

    /**
     * Test la création d'un produit avec prix élevé (> 100€) nécessitant confirmation
     */
    public function testCreateHighPriceProductWithConfirmation(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        // Créer un produit cher
        $product = new Product();
        $product->setName('Équipement Premium');
        $product->setDescription('Équipement de haute gamme');
        $product->setPrice('250.00');
        $product->setType(ProductType::PHYSICAL);
        $product->setStock(10);
        $product->setPriceConfirmed(true); // Confirmation requise
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        // Persister
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        // Vérifications
        $this->assertTrue($product->isPriceConfirmed());
        $this->assertEquals('250.00', $product->getPrice());
    }

    /**
     * Test le complete product creation flow
     */
    public function testCompleteProductCreationFlow(): void
    {
        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Product::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $now = new \DateTimeImmutable('2026-01-17 10:00:00');

        // Créer un produit complet
        $product = new Product();
        $product->setName('Raquette de Tennis Graphite');
        $product->setDescription('Raquette légère pour joueurs intermédiaires');
        $product->setPrice('75.50');
        $product->setType(ProductType::PHYSICAL);
        $product->setWeight(285.5);
        $product->setDimensions('68cm x 27cm');
        $product->setStock(87);
        $product->setCreatedAt($now);
        $product->setUpdatedAt($now);

        // Persister
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        // Vérifications finales
        $this->assertEquals('Raquette de Tennis Graphite', $product->getName());
        $this->assertEquals('75.50', $product->getPrice());
        $this->assertEquals(ProductType::PHYSICAL, $product->getType());
        $this->assertEquals(285.5, $product->getWeight());
        $this->assertEquals(87, $product->getStock());
    }

    /**
     * Helper pour créer un produit de test
     */
    private function createTestProduct(string $name, string $price, ProductType $type): Product
    {
        $product = new Product();
        $product->setName($name);
        $product->setDescription('Description test');
        $product->setPrice($price);
        $product->setType($type);
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        return $product;
    }
}
