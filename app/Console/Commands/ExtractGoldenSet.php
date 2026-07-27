<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * Phase 0 correctness deliverable: pull a golden set of legacy documents
 * (plus GL / stock / costing rows) into JSON fixtures for future engine tests.
 *
 * Called by: `php artisan golden:extract`
 * Writes: database/legacy/golden-set/{manifest,documents,mapped}
 * User instruction: "yeah proceed with it"
 */
class ExtractGoldenSet extends Command
{
    protected $signature = 'golden:extract
        {--path=database/legacy/golden-set : Output directory under base_path()}
        {--limit=0 : Override per-type sample size (0 = use built-in quotas)}';

    protected $description = 'Extract golden-set fixtures from legacy web_universe';

    /** @var array<string, int> */
    private array $quotas = [
        'SJ' => 40,
        'CR' => 30,
        'RR' => 30,
        'CV' => 25,
        'TS' => 25,
        'AJ' => 20,
        'CM' => 20,
        'DM' => 20,
        'MI' => 15,
        'SO' => 40,
        'SP' => 15,
        'KR' => 15,
        'TR' => 15,
        'PO' => 8,
    ];

    public function handle(): int
    {
        $relative = trim((string) $this->option('path'), '/');
        $base = base_path($relative);

        try {
            DB::connection('legacy')->getPdo();
        } catch (Throwable $e) {
            $this->error('Cannot connect to legacy DB: '.$e->getMessage());
            $this->line('Set LEGACY_DB_HOST/DATABASE/USERNAME/PASSWORD in .env');

            return self::FAILURE;
        }

        File::ensureDirectoryExists($base.'/documents');
        File::ensureDirectoryExists($base.'/mapped');

        $override = (int) $this->option('limit');
        $manifest = [
            'extracted_at' => now()->toIso8601String(),
            'source' => config('database.connections.legacy.database'),
            'purpose' => 'Phase 0 golden set — legacy truth for posting/FIFO parity tests',
            'documents' => [],
            'totals' => ['documents' => 0, 'stock_lines' => 0, 'gl_lines' => 0, 'costing_rows' => 0, 'rrstatus_rows' => 0],
        ];

        foreach ($this->quotas as $doc => $quota) {
            $n = $override > 0 ? $override : $quota;
            $this->info("Sampling {$doc} (n={$n})...");

            if (in_array($doc, ['SO', 'SP', 'KR', 'TR', 'PO'], true)) {
                $trnos = $this->sampleTransnum($doc, $n);
                foreach ($trnos as $trno) {
                    $this->writeFixture($base, $this->extractTransnumDoc($doc, (int) $trno), $manifest);
                }
            } else {
                $trnos = $this->sampleCntnum($doc, $n);
                foreach ($trnos as $trno) {
                    $this->writeFixture($base, $this->extractCntnumDoc($doc, (int) $trno), $manifest);
                }
            }
        }

        File::put($base.'/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n");
        File::put($base.'/README.md', $this->readme());

        $this->newLine();
        $this->info("Wrote {$manifest['totals']['documents']} documents to {$relative}");
        $this->line('  stock_lines: '.$manifest['totals']['stock_lines']);
        $this->line('  gl_lines: '.$manifest['totals']['gl_lines']);
        $this->line('  costing_rows: '.$manifest['totals']['costing_rows']);
        $this->line('  rrstatus_rows: '.$manifest['totals']['rrstatus_rows']);

        return self::SUCCESS;
    }

    /** @return list<int|string> */
    private function sampleCntnum(string $doc, int $n): array
    {
        $rows = DB::connection('legacy')->select(
            'SELECT c.trno
             FROM cntnum c
             INNER JOIN glhead h ON h.trno = c.trno AND h.doc = c.doc
             WHERE c.doc = ?
               AND c.postdate IS NOT NULL
             ORDER BY c.postdate DESC
             LIMIT ?',
            [$doc, $n]
        );

        return array_map(fn ($r) => $r->trno, $rows);
    }

    /** @return list<int|string> */
    private function sampleTransnum(string $doc, int $n): array
    {
        $table = match ($doc) {
            'SO' => 'hsohead',
            'SP' => 'hspchead',
            'KR' => 'hkrhead',
            'TR' => 'htrhead',
            'PO' => 'hpohead',
            default => throw new \InvalidArgumentException("Unknown transnum doc {$doc}"),
        };

        $rows = DB::connection('legacy')->select(
            "SELECT h.trno
             FROM {$table} h
             INNER JOIN transnum t ON t.trno = h.trno AND t.doc = ?
             WHERE t.postdate IS NOT NULL
             ORDER BY t.postdate DESC
             LIMIT ?",
            [$doc, $n]
        );

        return array_map(fn ($r) => $r->trno, $rows);
    }

    /** @return array<string, mixed> */
    private function extractCntnumDoc(string $doc, int $trno): array
    {
        $legacy = DB::connection('legacy');

        $head = (array) $legacy->table('glhead')->where('trno', $trno)->first();
        $stock = $legacy->table('glstock')->where('trno', $trno)->orderBy('line')->get()->map(fn ($r) => (array) $r)->all();
        $gl = $legacy->table('gldetail')->where('trno', $trno)->orderBy('line')->get()->map(fn ($r) => (array) $r)->all();
        $costing = $legacy->table('costing')->where('trno', $trno)->orderBy('line')->get()->map(fn ($r) => (array) $r)->all();
        $rrstatus = $legacy->table('rrstatus')->where('Trno', $trno)->orderBy('Line')->get()->map(fn ($r) => (array) $r)->all();

        $consumedLayers = [];
        foreach ($costing as $row) {
            $refx = (int) ($row['refx'] ?? 0);
            $linex = (int) ($row['linex'] ?? 0);
            if ($refx <= 0) {
                continue;
            }
            $layer = $legacy->table('rrstatus')->where('Trno', $refx)->where('Line', $linex)->first();
            if ($layer) {
                $consumedLayers[] = (array) $layer;
            }
        }

        $cnt = (array) $legacy->table('cntnum')->where('trno', $trno)->first();

        return [
            'id' => "{$doc}-{$trno}",
            'registry' => 'cntnum',
            'doc' => $doc,
            'trno' => $trno,
            'legacy' => [
                'cntnum' => $cnt,
                'glhead' => $head,
                'glstock' => $stock,
                'gldetail' => $gl,
                'costing' => $costing,
                'rrstatus_created' => $rrstatus,
                'rrstatus_consumed' => $consumedLayers,
            ],
            'mapped' => $this->mapCntnumToTarget($doc, $head, $stock, $gl, $costing, $rrstatus, $consumedLayers),
            'expectations' => $this->expectations($stock, $gl, $costing),
        ];
    }

    /** @return array<string, mixed> */
    private function extractTransnumDoc(string $doc, int $trno): array
    {
        $legacy = DB::connection('legacy');

        $headTable = match ($doc) {
            'SO' => 'hsohead',
            'SP' => 'hspchead',
            'KR' => 'hkrhead',
            'TR' => 'htrhead',
            'PO' => 'hpohead',
        };
        $stockTable = match ($doc) {
            'SO' => 'hsostock',
            'SP' => 'hspcstock',
            'KR' => null,
            'TR' => 'htrstock',
            'PO' => 'hpostock',
        };

        $head = (array) $legacy->table($headTable)->where('trno', $trno)->first();
        $stock = $stockTable
            ? $legacy->table($stockTable)->where('trno', $trno)->orderBy('line')->get()->map(fn ($r) => (array) $r)->all()
            : [];
        $trans = (array) $legacy->table('transnum')->where('trno', $trno)->where('doc', $doc)->first();

        return [
            'id' => "{$doc}-{$trno}",
            'registry' => 'transnum',
            'doc' => $doc,
            'trno' => $trno,
            'legacy' => [
                'transnum' => $trans,
                'head' => $head,
                'stock' => $stock,
            ],
            'mapped' => $this->mapTransnumToTarget($doc, $head, $stock),
            'expectations' => [
                'has_gl_lines' => false,
                'has_stock_moves' => false,
                'line_count' => count($stock),
                'gl_balanced' => true,
                'stock_qty_sum' => round(array_sum(array_map(fn ($r) => (float) ($r['qty'] ?? $r['Qty'] ?? 0), $stock)), 10),
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $stock
     * @param  list<array<string, mixed>>  $gl
     * @param  list<array<string, mixed>>  $costing
     * @param  list<array<string, mixed>>  $rrstatus
     * @param  list<array<string, mixed>>  $consumedLayers
     * @return array<string, mixed>
     */
    private function mapCntnumToTarget(
        string $doc,
        array $head,
        array $stock,
        array $gl,
        array $costing,
        array $rrstatus,
        array $consumedLayers,
    ): array {
        $document = [
            'document_type_code' => $doc,
            'number' => $head['docno'] ?? null,
            'doc_date' => $this->dateOnly($head['dateid'] ?? null),
            'due_date' => $this->dateOnly($head['due'] ?? null),
            'status' => 'posted',
            'party_legacy_id' => $head['clientid'] ?? null,
            'party_snapshot' => [
                'name' => $head['clientname'] ?? null,
                'address' => $head['address'] ?? null,
                'shipto' => $head['shipto'] ?? null,
            ],
            'warehouse_legacy_id' => $head['whid'] ?? null,
            'currency_code' => (($head['cur'] ?? null) === 'P' || ($head['cur'] ?? '') === '') ? 'PHP' : ($head['cur'] ?? 'PHP'),
            'fx_rate' => (float) ($head['forex'] ?? 1),
            'vat_type' => $head['VatType'] ?? null,
            'remarks' => $head['rem'] ?? null,
            'refs' => [
                'ourref' => $head['ourref'] ?? null,
                'yourref' => $head['yourref'] ?? null,
                'waybill' => $head['waybill'] ?? null,
            ],
            'legacy_trno' => $head['trno'] ?? null,
        ];

        $lines = [];
        foreach ($stock as $row) {
            $lines[] = [
                'line_no' => (int) ($row['line'] ?? 0),
                'item_legacy_id' => $row['itemid'] ?? null,
                'description' => $row['itemname'] ?? null,
                'uom_code' => $row['uom'] ?? null,
                'qty' => (float) ($row['qty'] ?? 0),
                'unit_price' => (float) ($row['cost'] ?? 0),
                'net_amount' => (float) ($row['amt'] ?? 0),
                'warehouse_legacy_id' => $row['whid'] ?? null,
                'location_code' => $row['loc'] ?? null,
                'expiry_date' => $this->dateOnly($row['expiry'] ?? null),
                'source_legacy' => [
                    'refx' => $row['refx'] ?? null,
                    'linex' => $row['linex'] ?? null,
                ],
            ];
        }

        $journalLines = [];
        foreach ($gl as $row) {
            $journalLines[] = [
                'line_no' => (int) ($row['line'] ?? 0),
                'account_legacy_id' => $row['acnoid'] ?? null,
                'account_name' => $row['acnoname'] ?? null,
                'party_legacy_id' => $row['clientid'] ?? null,
                'debit' => (float) ($row['db'] ?? 0),
                'credit' => (float) ($row['cr'] ?? 0),
                'base_debit' => (float) ($row['fdb'] ?? 0),
                'base_credit' => (float) ($row['fcr'] ?? 0),
                'fx_rate' => (float) ($row['forex'] ?? 1),
                'memo' => $row['rem'] ?? null,
            ];
        }

        $direction = $this->stockDirection($doc);
        $stockMoves = [];
        foreach ($stock as $row) {
            $qty = (float) ($row['qty'] ?? 0);
            $stockMoves[] = [
                'line_no' => (int) ($row['line'] ?? 0),
                'item_legacy_id' => $row['itemid'] ?? null,
                'warehouse_legacy_id' => $row['whid'] ?? null,
                'location_code' => $row['loc'] ?? null,
                'qty_in' => $direction === 'in' ? abs($qty) : 0.0,
                'qty_out' => $direction === 'out' ? abs($qty) : 0.0,
                'unit_cost' => (float) ($row['rrcost'] ?? $row['cost'] ?? 0),
                'expiry_date' => $this->dateOnly($row['expiry'] ?? null),
                'transfer_incomplete' => $direction === 'transfer',
            ];
        }

        $layers = [];
        foreach ($rrstatus as $row) {
            $layers[] = [
                'legacy_trno' => $row['Trno'] ?? null,
                'legacy_line' => $row['Line'] ?? null,
                'item_legacy_id' => $row['ItemID'] ?? null,
                'warehouse_legacy_id' => $row['WHID'] ?? null,
                'location_code' => $row['Loc'] ?? null,
                'expiry_date' => $this->dateOnly($row['expiry'] ?? null),
                'uom_code' => $row['Uom'] ?? null,
                'qty_original' => (float) ($row['Qty'] ?? 0),
                'qty_remaining' => (float) ($row['Bal'] ?? 0),
                'unit_cost' => (float) ($row['Cost'] ?? 0),
                'acquired_at' => $row['DateID'] ?? null,
            ];
        }

        $consumptions = [];
        foreach ($costing as $row) {
            $consumptions[] = [
                'outbound_legacy_trno' => $row['trno'] ?? null,
                'outbound_line' => $row['line'] ?? null,
                'layer_legacy_trno' => $row['refx'] ?? null,
                'layer_legacy_line' => $row['linex'] ?? null,
                'qty' => (float) ($row['served'] ?? 0),
                'item_legacy_id' => $row['itemid'] ?? null,
                'warehouse_legacy_id' => $row['whid'] ?? null,
            ];
        }

        return [
            'document' => $document,
            'document_lines' => $lines,
            'journal_lines' => $journalLines,
            'stock_moves' => $stockMoves,
            'cost_layers' => $layers,
            'cost_consumptions' => $consumptions,
            'consumed_layers_snapshot' => array_map(fn ($row) => [
                'legacy_trno' => $row['Trno'] ?? null,
                'legacy_line' => $row['Line'] ?? null,
                'qty_remaining_at_extract' => (float) ($row['Bal'] ?? 0),
                'unit_cost' => (float) ($row['Cost'] ?? 0),
            ], $consumedLayers),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $stock
     * @return array<string, mixed>
     */
    private function mapTransnumToTarget(string $doc, array $head, array $stock): array
    {
        $lines = [];
        foreach ($stock as $row) {
            $lines[] = [
                'line_no' => (int) ($row['line'] ?? 0),
                'item_legacy_id' => $row['itemid'] ?? $row['ItemID'] ?? null,
                'description' => $row['itemname'] ?? $row['ItemName'] ?? null,
                'uom_code' => $row['uom'] ?? $row['Uom'] ?? null,
                'qty' => (float) ($row['qty'] ?? $row['Qty'] ?? 0),
                'unit_price' => (float) ($row['price'] ?? $row['cost'] ?? $row['Cost'] ?? 0),
                'net_amount' => (float) ($row['amt'] ?? $row['Amt'] ?? 0),
            ];
        }

        return [
            'document' => [
                'document_type_code' => $doc,
                'number' => $head['docno'] ?? null,
                'doc_date' => $this->dateOnly($head['dateid'] ?? null),
                'due_date' => $this->dateOnly($head['due'] ?? null),
                'status' => 'posted',
                'party_snapshot' => [
                    'name' => $head['clientname'] ?? null,
                    'address' => $head['address'] ?? null,
                    'shipto' => $head['shipto'] ?? null,
                ],
                'remarks' => $head['rem'] ?? null,
                'legacy_trno' => $head['trno'] ?? null,
                'has_gl_lines' => false,
                'stock_direction' => 'none',
            ],
            'document_lines' => $lines,
            'journal_lines' => [],
            'stock_moves' => [],
            'cost_layers' => [],
            'cost_consumptions' => [],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $stock
     * @param  list<array<string, mixed>>  $gl
     * @param  list<array<string, mixed>>  $costing
     * @return array<string, mixed>
     */
    private function expectations(array $stock, array $gl, array $costing): array
    {
        $debit = array_sum(array_map(fn ($r) => (float) ($r['db'] ?? 0), $gl));
        $credit = array_sum(array_map(fn ($r) => (float) ($r['cr'] ?? 0), $gl));

        return [
            'has_gl_lines' => count($gl) > 0,
            'has_stock_moves' => count($stock) > 0,
            'line_count' => count($stock),
            'gl_line_count' => count($gl),
            'costing_row_count' => count($costing),
            'gl_debit_sum' => round($debit, 6),
            'gl_credit_sum' => round($credit, 6),
            'gl_balanced' => abs($debit - $credit) < 0.000001,
            'stock_qty_sum' => round(array_sum(array_map(fn ($r) => (float) ($r['qty'] ?? 0), $stock)), 10),
            'costing_qty_sum' => round(array_sum(array_map(fn ($r) => (float) ($r['served'] ?? 0), $costing)), 10),
        ];
    }

    /**
     * @param  array<string, mixed>  $fixture
     * @param  array<string, mixed>  $manifest
     */
    private function writeFixture(string $base, array $fixture, array &$manifest): void
    {
        $doc = $fixture['doc'];
        $dir = $base.'/documents/'.$doc;
        File::ensureDirectoryExists($dir);
        File::put($dir.'/'.$fixture['trno'].'.json', json_encode($fixture, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n");

        $mappedDir = $base.'/mapped/'.$doc;
        File::ensureDirectoryExists($mappedDir);
        File::put(
            $mappedDir.'/'.$fixture['trno'].'.json',
            json_encode([
                'id' => $fixture['id'],
                'doc' => $doc,
                'trno' => $fixture['trno'],
                'mapped' => $fixture['mapped'],
                'expectations' => $fixture['expectations'],
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n"
        );

        $manifest['documents'][] = [
            'id' => $fixture['id'],
            'doc' => $doc,
            'trno' => $fixture['trno'],
            'registry' => $fixture['registry'],
            'path' => "documents/{$doc}/{$fixture['trno']}.json",
            'mapped_path' => "mapped/{$doc}/{$fixture['trno']}.json",
            'expectations' => $fixture['expectations'],
        ];

        $manifest['totals']['documents']++;
        $manifest['totals']['stock_lines'] += count($fixture['legacy']['glstock'] ?? $fixture['legacy']['stock'] ?? []);
        $manifest['totals']['gl_lines'] += count($fixture['legacy']['gldetail'] ?? []);
        $manifest['totals']['costing_rows'] += count($fixture['legacy']['costing'] ?? []);
        $manifest['totals']['rrstatus_rows'] += count($fixture['legacy']['rrstatus_created'] ?? []);
    }

    private function stockDirection(string $doc): string
    {
        return match ($doc) {
            'RR', 'AJ', 'CM', 'IS' => 'in',
            'SJ', 'DM', 'MI' => 'out',
            'TS' => 'transfer',
            default => 'none',
        };
    }

    private function dateOnly(mixed $value): ?string
    {
        if ($value === null || $value === '' || $value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
            return null;
        }

        return substr((string) $value, 0, 10);
    }

    private function readme(): string
    {
        return <<<'MD'
# Golden set — legacy → brainventory fixtures

Phase 0 correctness deliverable (see MIGRATION-PLAN §8).

## What this is

A sampled set of **posted** legacy documents from `web_universe`, plus the GL /
stock / costing rows that posting produced. Each fixture is mapped once into the
new schema shape under `mapped/`.

These are **test fixtures**, not a migration path. Do not load them into a
tenant database as opening balances.

## Layout

```
manifest.json                 index + expectations summary
documents/{DOC}/{trno}.json   full legacy dump + mapped projection
mapped/{DOC}/{trno}.json      mapped projection + expectations only
```

## Regenerating

```bash
# .env must have LEGACY_DB_* pointing at web_universe
php artisan golden:extract
```

## How Phase 2 tests should use this

1. Load `mapped/{DOC}/*.json`.
2. Feed `mapped.document` + `document_lines` into DocumentService / posting engines.
3. Assert outcomes against `expectations` (gl_balanced, debit/credit sums, stock qty, costing qty).
4. For FIFO, compare `mapped.cost_consumptions` layer refs and qtys to engine output.

TS (stock transfer) mappings flag `transfer_incomplete` — the engine must emit
paired in/out moves; legacy stores both legs differently.

## Quotas

See `ExtractGoldenSet::$quotas` — ~300 docs across SJ/SO/CR/RR/CV/TS/AJ/CM/DM/MI/SP/KR/TR/PO.
MD;
    }
}
