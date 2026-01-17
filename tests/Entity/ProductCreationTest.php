<?php

namespace App\Tests\Entity;

use App\Entity\Product;
use App\Enum\ProductType;
use PHPUnit\Framework\TestCase;

class ProductCreationTest extends TestCase
{
    private Product $product;

    protected function setUp(): void
    {
        $this->product = new Product();
    }

    /**
     * Test la création d'un produit physique basique
     */
    public function testCreatePhysicalProduct(): void
    {
        $this->product->setName('Ballon de Football');
        $this->product->setDescription('Ballon professionnel de football');
        $this->product->setPrice('49.99');
        $this->product->setType(ProductType::PHYSICAL);
        $this->product->setWeight(450.0);
        $this->product->setDimensions('22cm');
        $this->product->setStock(150);
        $this->product->setCreatedAt(new \DateTimeImmutable());

        $this->assertEquals('Ballon de Football', $this->product->getName());
        $this->assertEquals('49.99', $this->product->getPrice());
        $this->assertEquals(ProductType::PHYSICAL, $this->product->getType());
        $this->assertEquals(450.0, $this->product->getWeight());
        $this->assertEquals('22cm', $this->product->getDimensions());
        $this->assertEquals(150, $this->product->getStock());
    }

    /**
     * Test la création d'un produit numérique basique
     */
    public function testCreateDigitalProduct(): void
    {
        $this->product->setName('Logiciel d\'Analyse Vidéo');
        $this->product->setDescription('Analyseur vidéo haute performance pour coaches');
        $this->product->setPrice('149.99');
        $this->product->setType(ProductType::DIGITAL);
        $this->product->setLicenseKey('LICENSE-ABC-123-XYZ');
        $this->product->setMaxDownloads(5);
        $this->product->setCreatedAt(new \DateTimeImmutable());

        $this->assertEquals('Logiciel d\'Analyse Vidéo', $this->product->getName());
        $this->assertEquals('149.99', $this->product->getPrice());
        $this->assertEquals(ProductType::DIGITAL, $this->product->getType());
        $this->assertEquals('LICENSE-ABC-123-XYZ', $this->product->getLicenseKey());
        $this->assertEquals(5, $this->product->getMaxDownloads());
    }

    /**
     * Test que le type de produit peut être défini correctement
     */
    public function testProductTypeCanBeSet(): void
    {
        $this->product->setType(ProductType::PHYSICAL);
        $this->assertEquals(ProductType::PHYSICAL, $this->product->getType());

        $this->product->setType(ProductType::DIGITAL);
        $this->assertEquals(ProductType::DIGITAL, $this->product->getType());
    }

    /**
     * Test que le prix est stocké comme string (décimal)
     */
    public function testProductPriceIsDecimal(): void
    {
        $this->product->setPrice('99.99');
        
        $this->assertIsString($this->product->getPrice());
        $this->assertEquals('99.99', $this->product->getPrice());
    }

    /**
     * Test qu'un produit a les timestamps créé et modifié
     */
    public function testProductHasTimestamps(): void
    {
        $now = new \DateTimeImmutable();
        $this->product->setCreatedAt($now);
        $this->product->setUpdatedAt($now);

        $this->assertInstanceOf(\DateTimeImmutable::class, $this->product->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->product->getUpdatedAt());
    }

    /**
     * Test la confirmation de prix élevé
     */
    public function testProductPriceConfirmation(): void
    {
        $this->product->setPrice('250.00');
        $this->product->setPriceConfirmed(true);

        $this->assertTrue($this->product->isPriceConfirmed());
    }

    /**
     * Test la création d'un produit complet (physique)
     */
    public function testCreateCompletePhysicalProduct(): void
    {
        $now = new \DateTimeImmutable('2026-01-17 10:00:00');

        $this->product->setName('Raquette de Tennis Graphite');
        $this->product->setDescription('Raquette de tennis légère - Pour joueurs intermédiaires');
        $this->product->setPrice('75.50');
        $this->product->setType(ProductType::PHYSICAL);
        $this->product->setWeight(285.5);
        $this->product->setDimensions('68cm x 27cm');
        $this->product->setStock(87);
        $this->product->setCreatedAt($now);
        $this->product->setUpdatedAt($now);

        $this->assertEquals('Raquette de Tennis Graphite', $this->product->getName());
        $this->assertEquals('75.50', $this->product->getPrice());
        $this->assertEquals(ProductType::PHYSICAL, $this->product->getType());
        $this->assertEquals(285.5, $this->product->getWeight());
        $this->assertEquals(87, $this->product->getStock());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->product->getCreatedAt());
    }

    /**
     * Test la création d'un produit complet (numérique)
     */
    public function testCreateCompleteDigitalProduct(): void
    {
        $now = new \DateTimeImmutable('2026-01-17 10:00:00');

        $this->product->setName('Tapis de Yoga Premium');
        $this->product->setDescription('Programme de yoga digital complet - 50 séances HD');
        $this->product->setPrice('39.95');
        $this->product->setType(ProductType::DIGITAL);
        $this->product->setLicenseKey('YOGA-PREMIUM-2026-ABC');
        $this->product->setMaxDownloads(10);
        $this->product->setCreatedAt($now);
        $this->product->setUpdatedAt($now);

        $this->assertEquals('Tapis de Yoga Premium', $this->product->getName());
        $this->assertEquals('39.95', $this->product->getPrice());
        $this->assertEquals(ProductType::DIGITAL, $this->product->getType());
        $this->assertEquals('YOGA-PREMIUM-2026-ABC', $this->product->getLicenseKey());
        $this->assertEquals(10, $this->product->getMaxDownloads());
    }
}
