<?php

namespace App\Helpers;

use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelHelper
{
    public static function detectHeaderRow(string $filePath, array $expectedHeaders = ['Centro de Costo', 'Equipo']): ?int
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        
        foreach ($worksheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }
            // Convertir valores a minúsculas para comparar sin distinción de mayúsculas/minúsculas
            $lowerRowData = array_map('strtolower', $rowData);
            $found = true;
            foreach ($expectedHeaders as $header) {
                if (!in_array(strtolower($header), $lowerRowData)) {
                    $found = false;
                    break;
                }
            }
            if ($found) {
                return $row->getRowIndex();
            }
        }
        return null;
    }
}
