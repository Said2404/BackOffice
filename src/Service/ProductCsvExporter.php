<?php

namespace App\Service;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductCsvExporter
{
    /**
     * Crée une réponse téléchargeable avec les produits au format CSV
     *
     * @param Product[] $products
     * @return StreamedResponse
     */
    public function exportProducts(array $products): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($products) {
            $handle = fopen('php://output', 'w+');

            fputs($handle, "\xEF\xBB\xBF");

            // En-têtes des colonnes (point-virgule pour Excel France, en anglais pour cohérence avec import)
            fputcsv($handle, [
                'name',
                'description',
                'price',
                'type',
                'stock',
                'weight',
                'dimensions',
                'licenseKey',
                'maxDownloads'
            ], ';');

            // Ajout des données produits
            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->getName(),
                    $product->getDescription(),
                    $product->getPrice(),
                    $product->getType()?->value ?? '',
                    $product->getStock() ?? '',
                    $product->getWeight() ?? '',
                    $product->getDimensions() ?? '',
                    $product->getLicenseKey() ?? '',
                    $product->getMaxDownloads() ?? ''
                ], ';');
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="produits.csv"');

        return $response;
    }
}
