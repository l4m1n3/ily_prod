<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Feuille Excel générique : en-tête stylé, colonnes auto-dimensionnées,
 * ligne de total optionnelle (mise en gras).
 */
class TableSheet extends DefaultValueBinder implements FromArray, WithCustomValueBinder, WithHeadings, WithTitle, ShouldAutoSize, WithStyles, WithStrictNullComparison
{
    /**
     * @param  list<string>        $headings
     * @param  list<array>         $rows
     * @param  array|null          $totalRow  ligne ajoutée en fin de tableau
     */
    public function __construct(
        private string $title,
        private array $headings,
        private array $rows,
        private ?array $totalRow = null,
    ) {}

    /**
     * Un texte saisi par un utilisateur (motif, nom…) qui commence par « = » reste
     * du texte : sinon Excel l'exécute comme formule, ou l'export échoue.
     */
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value) && str_starts_with($value, '=')) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function title(): string
    {
        // Excel limite les noms d'onglets à 31 caractères
        return mb_substr($this->title, 0, 31);
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function array(): array
    {
        return $this->totalRow ? [...$this->rows, $this->totalRow] : $this->rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $styles = [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '6A0DAD']],
            ],
        ];

        if ($this->totalRow) {
            // ligne 1 = en-tête, puis les données, puis le total
            $styles[count($this->rows) + 2] = [
                'font'    => ['bold' => true],
                'borders' => ['top' => ['borderStyle' => 'thin']],
            ];
        }

        $sheet->freezePane('A2');

        return $styles;
    }
}
