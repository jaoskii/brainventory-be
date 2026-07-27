<?php

namespace Tests\Feature\Tenancy;

use App\Exceptions\TenantNotBound;
use App\Models\Concerns\UsesTenantConnection;
use App\Models\Core\Tenant;
use App\Models\User;
use App\Tenancy\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use SplFileInfo;
use Tests\TestCase;

class NoLeakTest extends TestCase
{
    public function test_all_domain_models_resolve_to_tenant_connection(): void
    {
        $tenant = $this->makeTenant();
        TenantContext::bind($tenant);

        foreach ($this->discoverTenantModels() as $class) {
            /** @var Model $model */
            $model = new $class;

            $this->assertSame(
                'tenant',
                $model->getConnectionName(),
                "{$class} must resolve to the tenant connection."
            );
        }

        $this->assertNotEmpty($this->discoverTenantModels(), 'Expected at least one tenant domain model.');
    }

    public function test_unbound_tenant_model_throws(): void
    {
        TenantContext::clear();

        $this->expectException(TenantNotBound::class);

        $class = $this->discoverTenantModels()[0];
        new $class;
    }

    public function test_core_models_are_not_tenant_scoped(): void
    {
        $this->assertSame('core', (new Tenant)->getConnectionName());
        $this->assertSame('core', (new User)->getConnectionName());
    }

    /**
     * @return list<class-string<Model>>
     */
    protected function discoverTenantModels(): array
    {
        $models = [];
        $modelsPath = app_path('Models');

        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($modelsPath)) as $file) {
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $relative = Str::after($file->getPathname(), $modelsPath.DIRECTORY_SEPARATOR);
            $relative = str_replace(['/', '\\'], '\\', $relative);

            if (str_starts_with($relative, 'Core\\')) {
                continue;
            }

            if ($relative === 'User.php') {
                continue;
            }

            if (str_starts_with($relative, 'Concerns\\')) {
                continue;
            }

            $class = 'App\\Models\\'.str_replace('.php', '', str_replace('\\', '\\', $relative));

            if (! class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);

            if (! $reflection->isSubclassOf(Model::class) || $reflection->isAbstract()) {
                continue;
            }

            if (in_array(UsesTenantConnection::class, class_uses_recursive($class), true)) {
                $models[] = $class;
            }
        }

        sort($models);

        return $models;
    }
}
