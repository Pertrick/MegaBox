<?php

namespace App\Services\PlanCatalog;

use App\Contracts\PlanCatalog\PlanCatalogClient;
use Illuminate\Support\Facades\Http;

/**
 * Planet-F-compatible read-only catalog: GET airtime, GET data/{NETWORK}.
 */
class PlanetFStyleHttpPlanCatalogClient implements PlanCatalogClient
{
    public function fetchAirtimePlans(): array
    {
        $response = $this->request(null, 'airtime', 'GET');

        return is_array($response) ? ($response['data'] ?? []) : [];
    }

    public function fetchDataPlans(string $networkPathSegment): array
    {
        $response = $this->request(null, 'data/'.$networkPathSegment, 'GET');

        if (! is_array($response)) {
            return [];
        }

        return $response['data'] ?? [];
    }

    private function request(?array $payload, ?string $url, string $method = 'POST'): mixed
    {
        $auth = (string) (config('plan_catalog.resolved_authorization') ?? '');
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
        if ($auth !== '') {
            $headers['Authorization'] = $auth;
        }

        $base = (string) config('plan_catalog.resolved_base_url', '');
        $fullUrl = $base.ltrim((string) $url, '/');

        if ($payload !== null) {
            return Http::withHeaders($headers)->$method($fullUrl, $payload)->json();
        }

        return Http::withHeaders($headers)->$method($fullUrl)->json();
    }
}
