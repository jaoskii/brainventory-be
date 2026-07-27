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