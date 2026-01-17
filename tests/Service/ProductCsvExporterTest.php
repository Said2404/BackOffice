<?php

namespace App\Tests\Service;

use App\Entity\Product;
use App\Enum\ProductType;
use App\Service\ProductCsvExporter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductCsvExporterTest extends TestCase
{
    private ProductCsvExporter $exporter;

    protected function setUp(): void
    {
        $this->exporter = new ProductCsvExporter();
    }

    /**
     * Test que l'export retourne une StreamedResponse
     */
    public function testExportProductsReturnsStreamedResponse(): void
    {
        $products = [
            $this->createProduct('Produit 1', 'Description 1', '50.00', ProductType::PHYSICAL),
            $this->createProduct('Produit 2', 'Description 2', '100.00', ProductType::DIGITAL),
        ];

        $response = $this->exporter->exportProducts($products);

        $this->assertInstanceOf(StreamedResponse::class, $response);
    }

    /**
     * Test que l'export a les bons headers
     */
    public function testExportProductsHasCorrectHeaders(): void
    {
        $products = [];

        $response = $this->exporter->exportProducts($products);

        $this->assertEquals('text/csv; charset=utf-8', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
    }

    /**
     * Test que l'export gère les produits physiques
     */
    public function testExportProductsWithPhysicalProduct(): void
    {
        $product = $this->createProduct('Ballon Football', 'Un ballon pro', '49.99', ProductType::PHYSICAL);
        $product->setWeight(450.5);
        $product->setDimensions('22cm');
        $product->setStock(100);

        $response = $this->exporter->exportProducts([$product]);

        $this->assertInstanceOf(StreamedResponse::class, $response);
    }

    /**
     * Test que l'export gère les produits numériques
     */
    public function testExportProductsWithDigitalProduct(): void
    {
        $product = $this->createProduct('Logiciel Video', 'Logiciel d\'analyse', '149.99', ProductType::DIGITAL);
        $product->setLicenseKey('LICENSE-ABC-123');
        $product->setMaxDownloads(5);

        $response = $this->exporter->exportProducts([$product]);

        $this->assertInstanceOf(StreamedResponse::class, $response);
    }

    /**
     * Test avec un tableau vide
     */
    public function testExportProductsWithEmptyArray(): void
    {
        $response = $this->exporter->exportProducts([]);

        $this->assertInstanceOf(StreamedResponse::class, $response);
    }

    /**
     * Méthode helper pour créer un produit
     */
    private function createProduct(string $name, string $description, string $price, ProductType $type): Product
    {
        $product = new Product();
        $product->setName($name);
        $product->setDescription($description);
        $product->setPrice($price);
        $product->setType($type);
        $product->setCreatedAt(new \DateTimeImmutable());
        $product->setUpdatedAt(new \DateTimeImmutable());

        return $product;
    }
}
