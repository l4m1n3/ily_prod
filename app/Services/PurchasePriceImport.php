<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Met à jour les prix d'achat des produits d'une boutique depuis un fichier Excel ou CSV.
 * Colonnes reconnues : « ID » et/ou « Produit », et « Prix achat ».
 * Une ligne sans prix est laissée telle quelle ; une ligne douteuse est ignorée et signalée.
 */
class PurchasePriceImport
{
    private const MAX_ROWS  = 5000;
    private const MAX_PRICE = 99999999.99; // decimal(10, 2)

    private const HEADERS = [
        'id'    => ['id', 'idproduit'],
        'name'  => ['produit', 'produits', 'nom', 'nomproduit', 'nomduproduit', 'article', 'designation', 'libelle'],
        'price' => ['prixachat', 'prixdachat', 'prixachatfcfa', 'prixdachatfcfa', 'nouveauprixachat', 'nouveauprixdachat'],
    ];

    /**
     * @return array{changes: list<array>, unchanged: int, ignored: list<string>}
     *
     * @throws \RuntimeException fichier illisible ou colonnes introuvables
     */
    public function import(UploadedFile $file, int $branchId): array
    {
        $rows = $this->read($file);
        [$headerIndex, $cols] = $this->locateHeader($rows);

        return DB::transaction(function () use ($rows, $headerIndex, $cols, $branchId) {
            $products = Product::where('branch_id', $branchId)->lockForUpdate()->get();
            $byId     = $products->keyBy('id');
            $byName   = $products->groupBy(fn ($p) => $this->key($p->name));

            $prices = $conflicts = $ignored = [];

            foreach (array_slice($rows, $headerIndex + 1, null, true) as $i => $row) {
                $raw = $row[$cols['price']] ?? null;
                if ($raw === null || trim((string) $raw) === '') {
                    continue;
                }

                $id    = isset($cols['id']) ? trim((string) ($row[$cols['id']] ?? '')) : '';
                $name  = isset($cols['name']) ? trim((string) ($row[$cols['name']] ?? '')) : '';
                $label = 'Ligne ' . ($i + 1) . ($name !== '' ? " ({$name})" : '');

                if ($id === '' && $name === '') {
                    $ignored[] = "{$label} : produit non indiqué";
                    continue;
                }

                if ($id !== '') {
                    $product = ctype_digit($id) ? $byId->get((int) $id) : null;
                    // Garde-fou : un tri d'une seule colonne dans Excel décale les prix
                    if ($product && $name !== '' && $this->key($product->name) !== $this->key($name)) {
                        $ignored[] = "{$label} : l'ID {$id} correspond à « {$product->name} »";
                        continue;
                    }
                } else {
                    $matches = $byName->get($this->key($name), collect());
                    if ($matches->count() > 1) {
                        $ignored[] = "{$label} : plusieurs produits portent ce nom, utilisez le modèle avec les ID";
                        continue;
                    }
                    $product = $matches->first();
                }

                if (! $product) {
                    $ignored[] = "{$label} : produit introuvable dans votre boutique";
                    continue;
                }

                $price = $this->parsePrice($raw);
                if ($price === null) {
                    $ignored[] = "{$label} : prix « " . Str::limit((string) $raw, 30) . ' » invalide';
                    continue;
                }

                if (isset($prices[$product->id]) && $prices[$product->id] !== $price) {
                    $conflicts[$product->id] = $product->name;
                }
                $prices[$product->id] = $price;
            }

            foreach ($conflicts as $id => $name) {
                unset($prices[$id]);
                $ignored[] = "{$name} : présent plusieurs fois avec des prix différents";
            }

            $changes   = [];
            $unchanged = 0;

            foreach ($prices as $id => $price) {
                $product = $byId[$id];
                $old     = $product->purchase_price !== null ? (float) $product->purchase_price : null;

                if ($old === $price) {
                    $unchanged++;
                    continue;
                }

                $product->update(['purchase_price' => $price]);
                $changes[] = [
                    'name'  => $product->name,
                    'old'   => $old,
                    'new'   => $price,
                    'alert' => $price <= 0 || $price > (float) $product->price,
                ];
            }

            return compact('changes', 'unchanged', 'ignored');
        });
    }

    /** Lignes du CSV, ou de la première feuille du classeur. */
    private function read(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        try {
            $rows = $extension === 'csv' ? $this->readCsv($file) : $this->readWorkbook($file, ucfirst($extension));
        } catch (\Throwable $e) {
            report($e);
            throw new \RuntimeException('Fichier illisible. Utilisez le modèle Excel proposé.');
        }

        if ($rows === null || count($rows) > self::MAX_ROWS) {
            throw new \RuntimeException('Fichier trop long : ' . self::MAX_ROWS . ' lignes maximum.');
        }

        return $rows;
    }

    /** null si la feuille dépasse la limite de lignes. */
    private function readWorkbook(UploadedFile $file, string $type): ?array
    {
        $path   = $file->getRealPath();
        $reader = IOFactory::createReader($type);
        $reader->setReadDataOnly(true);
        $reader->setLoadSheetsOnly($reader->listWorksheetNames($path)[0]);

        $sheet = $reader->load($path)->getSheet(0);
        $last  = $sheet->getHighestDataRow();

        return $last > self::MAX_ROWS
            ? null
            : $sheet->rangeToArray('A1:' . $sheet->getHighestDataColumn() . $last, null, true, false);
    }

    /** Lecture directe : tout reste en texte (« 1.500 » n'est pas lu 1,5). */
    private function readCsv(UploadedFile $file): array
    {
        $content = $file->get();
        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252'); // CSV d'Excel en français
        }
        $content = preg_replace('/^\x{FEFF}/u', '', $content);

        $head      = implode("\n", array_slice(preg_split('/\R/', $content, 11), 0, 10));
        $delimiter = collect([';', ',', "\t"])->sortByDesc(fn ($d) => substr_count($head, $d))->first();

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $rows = [];
        while (($row = fgetcsv($stream, null, $delimiter, '"', '')) !== false) {
            $rows[] = $row;
        }
        fclose($stream);

        return $rows;
    }

    /** @return array{0: int, 1: array<string, int>} */
    private function locateHeader(array $rows): array
    {
        foreach (array_slice($rows, 0, 10, true) as $i => $row) {
            $cols = [];
            foreach ($row as $c => $value) {
                $header = preg_replace('/[^a-z0-9]/', '', $this->key((string) $value));
                foreach (self::HEADERS as $field => $names) {
                    if (! isset($cols[$field]) && in_array($header, $names, true)) {
                        $cols[$field] = $c;
                    }
                }
            }
            if (isset($cols['price']) && (isset($cols['id']) || isset($cols['name']))) {
                return [$i, $cols];
            }
        }

        throw new \RuntimeException('Colonnes introuvables : le fichier doit contenir « Produit » (ou « ID ») et « Prix achat ».');
    }

    private function key(string $text): string
    {
        return Str::of($text)->ascii()->lower()->squish()->toString();
    }

    /** Accepte 1500, « 1 500 », « 1.500 », « 1500,50 », « 1 500 FCFA ». */
    private function parsePrice(mixed $raw): ?float
    {
        if (is_string($raw)) {
            $raw = preg_replace('/(fcfa|cfa|xof|f)\.?$/iu', '', preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', $raw));

            if (preg_match('/^\d{1,3}([.,]\d{3})+$/', $raw)) {
                $raw = str_replace(['.', ','], '', $raw);       // séparateur de milliers
            } elseif (preg_match('/^\d+([.,]\d{1,2})?$/', $raw)) {
                $raw = str_replace(',', '.', $raw);             // décimales
            } else {
                return null;
            }
        }

        if (! is_numeric($raw)) {
            return null;
        }

        $price = round((float) $raw, 2);

        return $price >= 0 && $price <= self::MAX_PRICE ? $price : null;
    }
}
