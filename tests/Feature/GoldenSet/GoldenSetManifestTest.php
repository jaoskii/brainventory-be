<?php

namespace Tests\Feature\GoldenSet;

use Tests\TestCase;

/**
 * Smoke-check the Phase 0 golden-set extract without running posting engines.
 * Called by: php artisan test
 * Reads: database/legacy/golden-set/manifest.json (+ document/mapped JSON files)
 * User instruction: "yeah proceed with it"
 */
class GoldenSetManifestTest extends TestCase
{
    public function test_manifest_exists_and_is_complete(): void
    {
        $path = base_path('database/legacy/golden-set/manifest.json');
        $this->assertFileExists($path);

        $manifest = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $this->assertGreaterThanOrEqual(300, $manifest['totals']['documents']);
        $this->assertSame(count($manifest['documents']), $manifest['totals']['documents']);

        $unbalanced = 0;
        foreach ($manifest['documents'] as $doc) {
            $this->assertFileExists(base_path('database/legacy/golden-set/'.$doc['path']));
            $this->assertFileExists(base_path('database/legacy/golden-set/'.$doc['mapped_path']));

            if (($doc['expectations']['has_gl_lines'] ?? false) === true
                && ($doc['expectations']['gl_balanced'] ?? true) === false) {
                $unbalanced++;
            }
        }

        $this->assertSame(0, $unbalanced, 'Every GL document in the golden set must balance.');
    }
}
