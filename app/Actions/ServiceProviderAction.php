<?php

namespace App\Actions;

use App\Contracts\PlanCatalog\PlanCatalogClient;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Fetches and caches public data bundle catalog from the configured PlanCatalogClient strategy.
 */
class ServiceProviderAction
{
    private const NETWORK_PATH = [
        'mtn' => 'MTN',
        'airtel' => 'AIRTEL',
        'glo' => 'GLO',
        '9mobile' => '9MOBILE',
    ];

    public function __construct(
        private PlanCatalogClient $planCatalogClient
    ) {
    }

    /**
     * Which catalogue tabs / networks are enabled (config: PLAN_CATALOG_NETWORKS).
     *
     * @return array{mtn: bool, airtel: bool, glo: bool, etisalat: bool}
     */
    public function catalogNetworkEnabled(): array
    {
        return [
            'mtn' => $this->networkEnabled('mtn'),
            'airtel' => $this->networkEnabled('airtel'),
            'glo' => $this->networkEnabled('glo'),
            'etisalat' => $this->networkEnabled('9mobile'),
        ];
    }

    public function airtime(): array
    {
        return $this->planCatalogClient->fetchAirtimePlans();
    }

    public function mtnData(): array
    {
        return $this->planCatalogClient->fetchDataPlans(self::NETWORK_PATH['mtn']);
    }

    public function airtelData(): array
    {
        return $this->planCatalogClient->fetchDataPlans(self::NETWORK_PATH['airtel']);
    }

    public function etisalatData(): array
    {
        return $this->planCatalogClient->fetchDataPlans(self::NETWORK_PATH['9mobile']);
    }

    public function gloData(): array
    {
        return $this->planCatalogClient->fetchDataPlans(self::NETWORK_PATH['glo']);
    }

    public function cachedMtn(): array
    {
        return $this->rememberNetworkPlans('mtn');
    }

    public function cachedAirtel(): array
    {
        return $this->rememberNetworkPlans('airtel');
    }

    public function cachedGlo(): array
    {
        return $this->rememberNetworkPlans('glo');
    }

    public function cachedEtisalat(): array
    {
        return $this->rememberNetworkPlans('9mobile');
    }

    /**
     * All cached plans from enabled networks (CSV validation, pricing table merge).
     */
    public function allCachedPlansForValidation(): Collection
    {
        return collect($this->cachedMtn())
            ->concat($this->cachedAirtel())
            ->concat($this->cachedGlo())
            ->concat($this->cachedEtisalat());
    }

    private function rememberNetworkPlans(string $networkKey): array
    {
        if (! $this->networkEnabled($networkKey)) {
            return [];
        }

        $pathSegment = self::NETWORK_PATH[$networkKey] ?? null;
        if ($pathSegment === null) {
            return [];
        }

        $cacheNetworkTag = $networkKey === '9mobile' ? 'etisalat' : $networkKey;

        return Cache::remember(
            $this->cacheKey($cacheNetworkTag),
            $this->cacheTtlSeconds(),
            fn () => $this->planCatalogClient->fetchDataPlans($pathSegment)
        );
    }

    private function networkEnabled(string $networkKey): bool
    {
        /** @var array<int, string> $allowed */
        $allowed = config('plan_catalog.networks', []);

        return in_array(strtolower($networkKey), $allowed, true);
    }

    private function cacheTtlSeconds(): int
    {
        return max(60, (int) config('plan_catalog.cache_ttl_seconds', 3600));
    }

    private function cacheKey(string $networkTag): string
    {
        return $this->cachePrefix().':'.$networkTag;
    }

    private function cachePrefix(): string
    {
        $explicit = config('plan_catalog.cache_prefix');
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        $driver = strtolower(trim((string) config('plan_catalog.driver', 'planetf_http')));

        if (in_array($driver, ['mcd', 'mcd_http'], true)) {
            $base = (string) config('services.mcd.catalog_base_url', '');
            $auth = (string) (config('services.mcd.catalog_authorization') ?? '');

            return substr(hash('sha256', 'mcd|'.$base.'|'.$auth), 0, 16);
        }

        $base = (string) config('plan_catalog.resolved_base_url', '');
        $auth = (string) (config('plan_catalog.resolved_authorization') ?? '');

        return substr(hash('sha256', 'planetf|'.$base.'|'.$auth), 0, 16);
    }
}
