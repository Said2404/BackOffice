<?php

$line = '"E-Book: Nutrition pour Sportifs";"Guide complet de nutrition sportive, 150 pages, conseils d\'experts";29.00;digital;;;EBOOK-NUTRITION-001;1';
$row = str_getcsv($line, ';', '"');

echo "Number of columns: " . count($row) . PHP_EOL;
foreach ($row as $i => $val) {
    echo "[$i] = '" . $val . "'" . PHP_EOL;
}
