<?php

namespace App\Tenancy;

use App\Models\Core\Tenant;
use Illuminate\Http\Request;

class TenantResolver
{
    public function resolve(Request $request): ?Tenant
    {
        $slug = $this->resolveSlug($request);

        if ($slug === null) {
            return null;
        }

        return Tenant::query()->where('slug', $slug)->first();
    }

    protected function resolveSlug(Request $request): ?string
    {
        if ($slug = $request->header('X-Tenant')) {
            return $this->normalizeSlug($slug);
        }

        if ($slug = $this->slugFromToken($request)) {
            return $slug;
        }

        return $this->slugFromSubdomain($request);
    }

    protected function slugFromToken(Request $request): ?string
    {
        $user = $request->user('sanctum') ?? $request->user();

        if ($user === null) {
            return null;
        }

        $token = $user->currentAccessToken();

        if ($token === null) {
            return null;
        }

        foreach ($token->abilities ?? [] as $ability) {
            if (str_starts_with($ability, 'tenant_slug:')) {
                return $this->normalizeSlug(substr($ability, strlen('tenant_slug:')));
            }
        }

        return null;
    }

    protected function slugFromSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $parts = explode('.', $host);

        if (count($parts) < 3) {
            return null;
        }

        $slug = $parts[0];

        if (in_array($slug, ['www', 'api', 'admin'], true)) {
            return null;
        }

        return $this->normalizeSlug($slug);
    }

    protected function normalizeSlug(?string $slug): ?string
    {
        if ($slug === null || $slug === '') {
            return null;
        }

        $slug = strtolower(trim($slug));

        if (! preg_match('/^[a-z0-9](?:[a-z0-9_-]*[a-z0-9])?$/', $slug)) {
            return null;
        }

        return $slug;
    }
}
