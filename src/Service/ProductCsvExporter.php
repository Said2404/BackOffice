<?php

namespace App\Service;

use App\Entity\Product;

class ProductCsvExporter
{
    /**
     * Export products to CSV format with UTF-8 BOM for Excel
     *
     * @param Product[] $products
     * @return string CSV content
     */
    public function exportToCsv(array $products): string
    {
        // UTF-8 BOM pour Excel (pour que le français s'affiche bien)
        $csv = "\xEF\xBB\xBF";
        // Utiliser point-virgule (;) comme séparateur pour Excel France
        $csv .= "name;description;price\n";

        foreach ($products as $product) {
            $csv .= sprintf(
                "%s;%s;%s\n",
                $this->escapeField($product->getName()),
                $this->escapeField($product->getDescription() ?? ''),
                $product->getPrice()
            );
        }

        return $csv;
    }

    /**
     * Escape CSV field (handle commas, quotes, newlines)
     */
    private function escapeField(string $field): string
    {
        // If field contains comma, quote, or newline, wrap in quotes and escape inner quotes
        if (str_contains($field, ',') || str_contains($field, '"') || str_contains($field, "\n")) {
            return '"' . str_replace('"', '""', $field) . '"';
        }

        return $field;
    }
}
