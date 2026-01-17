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

            // Ajoute le BOM UTF-8 pour qu'Excel affiche correctement les accents
            fputs($handle, "\xEF\xBB\xBF");

            // En-têtes des colonnes (point-virgule pour Excel France)
            fputcsv($handle, [
                'Nom',
                'Description',
                'Prix',
                'Type',
                'Poids (g)',
                'Dimensions',
                'Stock',
                'Clé Licence',
                'Téléchargements Max',
                'Date Création'
            ], ';');

            // Ajout des données produits
            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->getName(),
                    $product->getDescription(),
                    $product->getPrice(),
                    $product->getType()?->label() ?? '',
                    $product->getWeight() ?? '',
                    $product->getDimensions() ?? '',
                    $product->getStock() ?? '',
                    $product->getLicenseKey() ?? '',
                    $product->getMaxDownloads() ?? '',
                    $product->getCreatedAt()?->format('d/m/Y H:i') ?? ''
                ], ';');
            }

            fclose($handle);
        });

        // Configure le téléchargement du fichier
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="produits.csv"');

        return $response;
    }
}
