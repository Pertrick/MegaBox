<?php

/**
 * Read-only bundle catalogue (PlanCatalogClient drivers). Planet F keys used as fallback when PLAN_CATALOG_* is unset.
 */
$networks = (static function (): array {
    $parsed = array_values(array_unique(array_filter(array_map(
        static fn ($segment) => strtolower(trim((string) $segment)),
        explode(',', (string) env('PLAN_CATALOG_NETWORKS', 'mtn,airtel,glo,9mobile'))
    ))));

    return $parsed === [] ? ['mtn', 'airtel', 'glo', '9mobile'] : $parsed;
})();

$resolvedBaseUrl = (static function (): string {
    $override = env('PLAN_CATALOG_BASE_URL');
    if ($override !== null && $override !== '') {
        return rtrim($override, '/').'/';
    }

    return rtrim(env('PLANET_F_PLAN_CATALOG_BASE_URL', 'https://planetf.com.ng/api/v2'), '/').'/';
})();

$resolvedAuthorization = (static function (): mixed {
    $override = env('PLAN_CATALOG_AUTH');
    if ($override !== null && $override !== '') {
        return $override;
    }

    return env('PLANET_F_PLAN_CATALOG_AUTH', env('PLANET_F_API_KEY'));
})();

return [
    /** Planet F: planetf_http / planetf. MCD: MCD / mcd / mcd_http (case-insensitive). */
    'driver' => env('PLAN_CATALOG_DRIVER', 'planetf_http'),
    'base_url' => env('PLAN_CATALOG_BASE_URL'),
    'authorization' => env('PLAN_CATALOG_AUTH'),
    'resolved_base_url' => $resolvedBaseUrl,
    'resolved_authorization' => $resolvedAuthorization,
    'networks' => $networks,
    'cache_ttl_seconds' => (int) env('PLAN_CATALOG_CACHE_TTL', 3600),
    'cache_prefix' => env('PLAN_CATALOG_CACHE_PREFIX'),
];
